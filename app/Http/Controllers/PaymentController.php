<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

    /**
     * Pembeli meminta snap_token QRIS Sandbox untuk pesanannya.
     */
    public function payQris(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        abort_if(
            $order->user_id !== $request->user()->id,
            403,
            'Anda tidak berhak membayar pesanan ini.'
        );

        try {
            $result = $this->paymentService->initiateQrisPayment($order);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Midtrans QRIS Init Error', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'message' => $e->getMessage(),
            ]);

            $message = 'Gagal membuat transaksi QRIS Sandbox. Silakan coba lagi.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 502)
                : back()->withErrors(['payment' => $message]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Transaksi QRIS Sandbox berhasil dibuat.',
                ...$result,
            ]);
        }

        return back()
            ->with('success', 'Transaksi QRIS Sandbox siap dibayar.')
            ->with('snap_token', $result['snap_token'])
            ->with('redirect_url', $result['redirect_url']);
    }

    /**
     * Sinkronkan status transaksi QRIS langsung ke Midtrans Sandbox Core API.
     */
    public function syncStatus(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $roleSlug = $user->role?->slug;

        abort_if(
            $roleSlug === 'pembeli' && $order->user_id !== $user->id,
            403,
            'Anda tidak berhak mengecek status pesanan ini.'
        );

        try {
            $payment = $this->paymentService->syncMidtransStatus($order);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Midtrans Status Sync Error', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'message' => $e->getMessage(),
            ]);

            $message = 'Gagal mengecek status pembayaran ke Midtrans.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 502)
                : back()->withErrors(['payment' => $message]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status pembayaran berhasil disinkronkan.',
                'payment' => $payment,
            ]);
        }

        return back()->with('success', "Status pembayaran saat ini: {$payment->payment_status}.");
    }

    /**
     * Kasir atau Admin mengonfirmasi pembayaran tunai (cash).
     */
    public function confirmCash(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $payment = $this->paymentService->confirmCashPayment(
                order: $order,
                cashier: $request->user(),
                notes: $validated['notes'] ?? null,
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Cash Payment Confirm Error', [
                'order_id' => $order->id,
                'cashier_id' => $request->user()->id,
                'message' => $e->getMessage(),
            ]);

            $message = 'Terjadi kesalahan saat mengonfirmasi pembayaran tunai.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 500)
                : back()->withErrors(['payment' => $message]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pembayaran tunai berhasil dikonfirmasi.',
                'payment' => $payment,
            ]);
        }

        return back()->with('success', "Pembayaran tunai pesanan {$order->order_number} berhasil dikonfirmasi.");
    }
}