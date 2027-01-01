<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(Request $request): JsonResponse|View
    {
        $filters = $request->only([
            'search',
            'order_status',
            'payment_status',
            'payment_method',
            'date_from',
            'date_to',
            'per_page',
        ]);

        // Dukung alias filter dari form FE (dari, sampai, status)
        if (empty($filters['date_from']) && $request->filled('dari')) {
            $filters['date_from'] = $request->input('dari');
        }
        if (empty($filters['date_to']) && $request->filled('sampai')) {
            $filters['date_to'] = $request->input('sampai');
        }
        if (empty($filters['order_status']) && $request->filled('status')) {
            $filters['order_status'] = $request->input('status');
        }

        $orders = $this->orderService->listOrders($request->user(), $filters);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Daftar pesanan berhasil diambil.',
                'orders' => $orders,
            ]);
        }

        $orders->loadMissing(['items.product', 'payments']);

        $riwayat = $orders->through(fn (Order $order): array => $this->mapOrderForHistory($order));

        return view('buyer.riwayat', [
            'riwayat' => $riwayat,
            'activeTab' => $request->input('tab', 'pesanan'),
        ]);
    }

    public function kitchenQueue(Request $request): JsonResponse
    {
        $orders = $this->orderService->listKitchenQueue(
            $request->only(['search', 'order_status', 'per_page'])
        );

        return response()->json([
            'message' => 'Antrean pesanan dapur berhasil diambil.',
            'orders' => $orders,
        ]);
    }

    public function pendingCashPayments(Request $request): JsonResponse
    {
        $orders = $this->orderService->listPendingCashPayments(
            $request->only(['search', 'per_page'])
        );

        return response()->json([
            'message' => 'Daftar pembayaran tunai menunggu konfirmasi berhasil diambil.',
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): JsonResponse|View
    {
        $detail = $this->orderService->getOrderDetail($request->user(), $order);
        $allowedNext = $this->orderService->allowedNextStatusesFor($request->user(), $detail);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Detail pesanan berhasil diambil.',
                'order' => $detail,
                'allowed_next_statuses' => $allowedNext,
            ]);
        }

        $detail->loadMissing(['items.product']);

        $payment = $detail->payments->first();
        $pesanan = $this->mapOrderForDetail($detail);
        $viewMode = $request->query('view');

        if ($viewMode === 'struk') {
            return view('buyer.pesanan.struk', [
                'orderModel' => $detail,
                'pesanan' => $pesanan,
            ]);
        }

        $isAwaitingPayment = $detail->order_status === 'waiting_payment'
            && $payment
            && $payment->payment_status === 'pending';

        if ($viewMode !== 'status' && ($viewMode === 'bayar' || $isAwaitingPayment)) {
            if ($payment?->payment_method === 'qris') {
                return view('buyer.pembayaran.qris', [
                    'orderModel' => $detail,
                    'payment' => $payment,
                    'pesanan' => $pesanan,
                    'canCancel' => in_array('cancelled', $allowedNext, true),
                    'midtransClientKey' => config('midtrans.client_key'),
                    'midtransIsProduction' => (bool) config('midtrans.is_production', false),
                ]);
            }

            if ($payment?->payment_method === 'cash') {
                return view('buyer.pembayaran.tunai', [
                    'orderModel' => $detail,
                    'payment' => $payment,
                    'pesanan' => $pesanan,
                    'canCancel' => in_array('cancelled', $allowedNext, true),
                ]);
            }
        }

        return view('buyer.pesanan.status', [
            'orderModel' => $detail,
            'payment' => $payment,
            'pesanan' => $pesanan,
            'allowedNextStatuses' => $allowedNext,
            'canCancel' => in_array('cancelled', $allowedNext, true),
            'isAwaitingPayment' => $isAwaitingPayment,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): JsonResponse|RedirectResponse
    {
        $updated = $this->orderService->updateStatus(
            actor: $request->user(),
            order: $order,
            targetStatus: $request->validated('status'),
            notes: $request->validated('notes'),
        );

        $allowedNext = $this->orderService->allowedNextStatusesFor($request->user(), $updated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status pesanan berhasil diperbarui.',
                'order' => $updated,
                'allowed_next_statuses' => $allowedNext,
            ]);
        }

        return back()->with('success', "Status pesanan {$updated->order_number} berhasil diperbarui.");
    }

    public function cancel(CancelOrderRequest $request, Order $order): JsonResponse|RedirectResponse
    {
        $cancelled = $this->orderService->cancelOrder(
            actor: $request->user(),
            order: $order,
            notes: $request->validated('notes'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesanan berhasil dibatalkan.',
                'order' => $cancelled,
            ]);
        }

        if ($request->user()->role?->slug !== 'pembeli') {
            return back()->with('success', "Pesanan {$cancelled->order_number} berhasil dibatalkan.");
        }

        return redirect()
            ->route('orders.show', ['order' => $cancelled, 'view' => 'status'])
            ->with('success', "Pesanan {$cancelled->order_number} berhasil dibatalkan.");
    }

    private function mapOrderForHistory(Order $order): array
    {
        $payment = $order->payments->first();
        $isPaid = $payment?->payment_status === 'paid';
        $firstItem = $order->items->first();

        return [
            'id' => $order->id,
            'kode' => $order->order_number,
            'kantin' => 'Kantin Info Perut Kenyang',
            'tanggal' => $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H.i') ?? '-',
            'status' => $order->order_status,
            'payment_method' => $payment?->payment_method,
            'payment_status' => $payment?->payment_status,
            'total' => (float) $order->total_amount,
            'gambar' => $this->formatImagePath($firstItem?->product?->image),
            'detail_url' => route('orders.show', $order),
            'status_url' => route('orders.show', ['order' => $order, 'view' => 'status']),
            'struk_url' => $isPaid ? route('orders.show', ['order' => $order, 'view' => 'struk']) : null,
            'items' => $order->items->map(fn ($item): array => [
                'nama' => $item->product_name ?? $item->product?->name ?? 'Menu',
                'qty' => (int) $item->quantity,
            ])->values()->all(),
        ];
    }

    private function mapOrderForDetail(Order $order): array
    {
        $payment = $order->payments->first();
        $isPaid = $payment?->payment_status === 'paid';
        $cancelHistory = $order->statusHistories
            ->where('new_status', 'cancelled')
            ->last();

        $paymentStatusMap = [
            'pending' => 'menunggu',
            'paid' => 'lunas',
            'expired' => 'kedaluwarsa',
            'failed' => 'gagal',
        ];

        $itemBadge = match ($order->order_status) {
            'waiting_payment' => 'Menunggu Bayar',
            'confirmed' => 'Antre Dapur',
            'processing' => 'Dimasak',
            'ready' => 'Siap Diambil',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => '-',
        };

        $riwayat = $order->statusHistories
            ->sortByDesc('id')
            ->map(function ($history): array {
                $time = $history->changed_at ?? $history->created_at;

                return [
                    'waktu' => $time ? \Illuminate\Support\Carbon::parse($time)->timezone('Asia/Jakarta')->format('d M Y, H.i') : '-',
                    'teks' => $history->notes ?: $this->statusLabel($history->new_status),
                ];
            })
            ->values()
            ->all();

        if (empty($riwayat)) {
            $riwayat[] = [
                'waktu' => $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H.i') ?? '-',
                'teks' => 'Pesanan dibuat',
            ];
        }

        return [
            'id' => $order->id,
            'kode' => $order->order_number,
            'kode_ambil' => Str::afterLast($order->order_number, '-') ?: $order->order_number,
            'kantin' => 'Kantin Info Perut Kenyang',
            'tanggal' => $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H.i') ?? '-',
            'status' => $order->order_status,
            'status_label' => $this->statusLabel($order->order_status),
            'metode' => $payment?->payment_method === 'qris' ? 'QRIS' : ($payment?->payment_method === 'cash' ? 'Tunai' : '-'),
            'metode_raw' => $payment?->payment_method,
            'status_bayar' => $paymentStatusMap[$payment?->payment_status ?? ''] ?? 'menunggu',
            'status_bayar_raw' => $payment?->payment_status ?? 'pending',
            'snap_token' => session('snap_token') ?: $payment?->snap_token,
            'redirect_url' => session('redirect_url') ?: ($payment?->gateway_payload['redirect_url'] ?? null),
            'kedaluwarsa' => ($payment?->expired_at ?? $order->created_at?->copy()->addMinutes((int) config('midtrans.expiry_minutes', 15)))?->toIso8601String(),
            'alasan' => $cancelHistory?->notes ?? 'Pesanan dibatalkan.',
            'catatan' => $order->notes,
            'subtotal' => (float) $order->subtotal,
            'diskon' => (float) $order->discount_amount,
            'biaya' => 0,
            'total' => (float) $order->total_amount,
            'struk_url' => $isPaid ? route('orders.show', ['order' => $order, 'view' => 'struk']) : null,
            'items' => $order->items->map(fn ($item): array => [
                'nama' => $item->product_name ?? $item->product?->name ?? 'Menu',
                'harga' => (float) ($item->unit_price ?? $item->price ?? 0),
                'qty' => (int) $item->quantity,
                'status' => $itemBadge,
                'gambar' => $this->formatImagePath($item->product?->image),
            ])->values()->all(),
            'riwayat' => $riwayat,
        ];
    }

    private function statusLabel(?string $status): string
    {
        return match ($status) {
            'waiting_payment' => 'Menunggu Pembayaran',
            'confirmed' => 'Dikonfirmasi',
            'processing' => 'Sedang Dimasak',
            'ready' => 'Siap Diambil',
            'completed' => 'Pesanan Selesai',
            'cancelled' => 'Dibatalkan',
            default => '-',
        };
    }

    private function formatImagePath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', 'assets/', 'storage/'])) {
            return $path;
        }

        return 'storage/' . ltrim($path, '/');
    }
}