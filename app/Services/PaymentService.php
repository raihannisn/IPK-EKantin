<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class PaymentService
{
    public function __construct(
        private readonly MidtransService $midtransService,
        private readonly OrderNotificationService $notificationService = new OrderNotificationService()
    ) {}

    /**
     * Buat atau ambil kembali snap_token QRIS Sandbox untuk pesanan milik pembeli.
     */
    public function initiateQrisPayment(Order $order): array
    {
        $payment = $order->payments()->latest('id')->first();

        if (! $payment) {
            throw ValidationException::withMessages([
                'payment' => 'Data pembayaran untuk pesanan ini tidak ditemukan.',
            ]);
        }

        if ($order->order_status !== 'waiting_payment') {
            throw ValidationException::withMessages([
                'order' => 'Pesanan tidak lagi dalam status menunggu pembayaran.',
            ]);
        }

        if ($payment->payment_method !== 'qris') {
            throw ValidationException::withMessages([
                'payment' => 'Metode pembayaran pesanan ini bukan QRIS.',
            ]);
        }

        if ($payment->payment_status !== 'pending') {
            throw ValidationException::withMessages([
                'payment' => "Status pembayaran sudah {$payment->payment_status}.",
            ]);
        }

        // Pakai ulang snap_token jika sudah pernah dibuat dan belum kedaluwarsa
        if ($payment->snap_token && $payment->expired_at && $payment->expired_at->isFuture()) {
            return [
                'payment' => $payment,
                'snap_token' => $payment->snap_token,
                'redirect_url' => $payment->gateway_payload['redirect_url'] ?? null,
                'client_key' => config('midtrans.client_key'),
                'is_production' => (bool) config('midtrans.is_production', false),
            ];
        }

        // Panggil API Midtrans DI LUAR DB::transaction agar koneksi DB tidak terkunci saat menunggu jaringan
        $snap = $this->midtransService->createSnapTransaction($order);

        $payment = DB::transaction(function () use ($payment, $snap) {
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->payment_status === 'pending') {
                $lockedPayment->update([
                    'snap_token' => $snap['token'],
                    'expired_at' => $snap['expired_at'],
                    'gateway_payload' => $snap['raw'],
                ]);
            }

            return $lockedPayment->fresh();
        }, 3);

        return [
            'payment' => $payment,
            'snap_token' => $payment->snap_token,
            'redirect_url' => $snap['redirect_url'],
            'client_key' => config('midtrans.client_key'),
            'is_production' => (bool) config('midtrans.is_production', false),
        ];
    }

    /**
     * Proses payload notifikasi Midtrans (baik dari webhook maupun sinkronisasi status).
     */
    public function handleMidtransNotification(array $payload, bool $verifySignature = true): Payment
    {
        if ($verifySignature && ! $this->midtransService->verifySignature($payload)) {
            throw new AccessDeniedHttpException('Signature Midtrans tidak valid.');
        }

        $orderNumber = (string) ($payload['order_id'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $transactionId = isset($payload['transaction_id']) ? (string) $payload['transaction_id'] : null;

        if ($orderNumber === '' || $transactionStatus === '') {
            throw ValidationException::withMessages([
                'payload' => 'Payload notifikasi Midtrans tidak lengkap.',
            ]);
        }

        return DB::transaction(function () use (
            $payload,
            $orderNumber,
            $transactionStatus,
            $fraudStatus,
            $transactionId
        ) {
            $order = Order::where('order_number', $orderNumber)
                ->lockForUpdate()
                ->first();

            if (! $order) {
                throw (new ModelNotFoundException)->setModel(Order::class, [$orderNumber]);
            }

            $payment = $order->payments()
                ->where('payment_method', 'qris')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                throw (new ModelNotFoundException)->setModel(Payment::class);
            }

            if (isset($payload['gross_amount'])) {
                $incomingAmount = (int) round((float) $payload['gross_amount']);
                $expectedAmount = (int) round((float) $payment->amount);

                if ($incomingAmount !== $expectedAmount) {
                    throw ValidationException::withMessages([
                        'gross_amount' => 'Nominal pembayaran Midtrans tidak cocok dengan tagihan pesanan.',
                    ]);
                }
            }

            $updateBase = [
                'transaction_id' => $transactionId ?: $payment->transaction_id,
                'gateway_payload' => $payload,
            ];

            // Idempoten: jika sudah lunas, jangan pernah diturunkan statusnya maupun kirim ulang email
            if ($payment->payment_status === 'paid') {
                $payment->update($updateBase);

                return $payment->fresh('order');
            }

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus !== 'challenge');

            if ($isPaid) {
                $payment->update([
                    ...$updateBase,
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                ]);

                if ($order->order_status === 'waiting_payment') {
                    $previousStatus = $order->order_status;
                    $order->update(['order_status' => 'confirmed']);

                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'user_id' => null,
                        'previous_status' => $previousStatus,
                        'new_status' => 'confirmed',
                        'notes' => 'Pembayaran QRIS terverifikasi otomatis oleh Midtrans.',
                        'changed_at' => now(),
                    ]);
                }

                $freshPayment = $payment->fresh('order');
                $this->notificationService->sendPaymentConfirmed($freshPayment->order, $freshPayment);

                return $freshPayment;
            }

            if ($transactionStatus === 'expire') {
                $payment->update([
                    ...$updateBase,
                    'payment_status' => 'expired',
                ]);

                $note = 'Pesanan dibatalkan otomatis karena pembayaran QRIS kedaluwarsa.';
                $cancelled = $this->cancelOrderAndRestoreStock($order, null, $note);

                if ($cancelled) {
                    $this->notificationService->sendOrderStatusUpdated(
                        $order->fresh('user'),
                        'waiting_payment',
                        'cancelled',
                        $note
                    );
                }

                return $payment->fresh('order');
            }

            if (in_array($transactionStatus, ['cancel', 'deny'], true)) {
                $payment->update([
                    ...$updateBase,
                    'payment_status' => 'failed',
                ]);

                $note = "Pesanan dibatalkan otomatis karena pembayaran QRIS berstatus {$transactionStatus}.";
                $cancelled = $this->cancelOrderAndRestoreStock($order, null, $note);

                if ($cancelled) {
                    $this->notificationService->sendOrderStatusUpdated(
                        $order->fresh('user'),
                        'waiting_payment',
                        'cancelled',
                        $note
                    );
                }

                return $payment->fresh('order');
            }

            // Status pending atau challenge -> simpan payload terbaru tanpa ubah status final
            $payment->update($updateBase);

            return $payment->fresh('order');
        }, 3);
    }

    /**
     * Tarik status terbaru langsung dari Midtrans Core API Sandbox.
     */
    public function syncMidtransStatus(Order $order): Payment
    {
        $payment = $order->payments()->latest('id')->first();

        if (! $payment || $payment->payment_method !== 'qris') {
            throw ValidationException::withMessages([
                'payment' => 'Pesanan ini tidak menggunakan pembayaran QRIS.',
            ]);
        }

        $statusPayload = $this->midtransService->getTransactionStatus($order->order_number);

        return $this->handleMidtransNotification($statusPayload, verifySignature: false);
    }

    /**
     * Konfirmasi pembayaran tunai oleh Kasir atau Admin.
     */
    public function confirmCashPayment(Order $order, User $cashier, ?string $notes = null): Payment
    {
        return DB::transaction(function () use ($order, $cashier, $notes) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->order_status !== 'waiting_payment') {
                throw ValidationException::withMessages([
                    'order' => 'Hanya pesanan berstatus menunggu pembayaran yang dapat dikonfirmasi.',
                ]);
            }

            $payment = $lockedOrder->payments()
                ->where('payment_method', 'cash')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan ini tidak menggunakan metode pembayaran tunai.',
                ]);
            }

            if ($payment->payment_status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => "Pembayaran tunai sudah berstatus {$payment->payment_status}.",
                ]);
            }

            $payment->update([
                'payment_status' => 'paid',
                'confirmed_by' => $cashier->id,
                'paid_at' => now(),
            ]);

            $previousStatus = $lockedOrder->order_status;
            $lockedOrder->update([
                'order_status' => 'confirmed',
            ]);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'user_id' => $cashier->id,
                'previous_status' => $previousStatus,
                'new_status' => 'confirmed',
                'notes' => filled($notes)
                    ? $notes
                    : "Pembayaran tunai dikonfirmasi oleh {$cashier->name}.",
                'changed_at' => now(),
            ]);

            $freshPayment = $payment->fresh('order');
            $this->notificationService->sendPaymentConfirmed($freshPayment->order, $freshPayment);

            return $freshPayment;
        }, 3);
    }

    /**
     * Batalkan order waiting_payment dan kembalikan stok produk secara atomik.
     */
    private function cancelOrderAndRestoreStock(Order $order, ?int $actorUserId, string $note): bool
    {
        if ($order->order_status !== 'waiting_payment') {
            return false;
        }

        $items = $order->items()->orderBy('product_id')->get();
        $productIds = $items->pluck('product_id')->unique()->sort()->values();

        if ($productIds->isNotEmpty()) {
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $product = $products->get($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }
        }

        $previousStatus = $order->order_status;
        $order->update(['order_status' => 'cancelled']);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'user_id' => $actorUserId,
            'previous_status' => $previousStatus,
            'new_status' => 'cancelled',
            'notes' => $note,
            'changed_at' => now(),
        ]);

        return true;
    }
}