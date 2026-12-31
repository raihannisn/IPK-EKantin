<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutController extends Controller
{
    public function store(
        CheckoutRequest $request,
        CheckoutService $checkoutService
    ): JsonResponse|RedirectResponse {
        $validated = $request->validated();

        try {
            $order = $checkoutService->checkout(
                user: $request->user(),
                paymentMethod: $validated['payment_method'],
                notes: $validated['notes'] ?? null,
                promoCode: $validated['promo_code'] ?? null,
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Checkout Error', [
                'user_id' => $request->user()->id,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            $message = 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 500);
            }

            return back()->withErrors(['checkout' => $message]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesanan berhasil dibuat.',
                'order' => $order,
            ], 201);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat.")
            ->with('order_number', $order->order_number);
    }
}