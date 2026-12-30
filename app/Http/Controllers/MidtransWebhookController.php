<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Throwable;

class MidtransWebhookController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

    public function handle(Request $request): JsonResponse
    {
        try {
            $payment = $this->paymentService->handleMidtransNotification(
                payload: $request->all(),
                verifySignature: true,
            );

            return response()->json([
                'message' => 'Notifikasi Midtrans berhasil diproses.',
                'order_status' => $payment->order?->order_status,
                'payment_status' => $payment->payment_status,
            ]);
        } catch (AccessDeniedHttpException $e) {
            Log::warning('Midtrans Webhook Invalid Signature', [
                'order_id' => $request->input('order_id'),
                'ip' => $request->ip(),
            ]);

            return response()->json(['message' => $e->getMessage()], 403);
        } catch (ModelNotFoundException) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Payload tidak valid.',
                'errors' => $e->errors(),
            ], 422);
        } catch (Throwable $e) {
            Log::error('Midtrans Webhook Error', [
                'order_id' => $request->input('order_id'),
                'message' => $e->getMessage(),
            ]);

            return response()->json(['message' => 'Gagal memproses notifikasi Midtrans.'], 500);
        }
    }
}