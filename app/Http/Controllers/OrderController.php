<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderService->listOrders(
            $request->user(),
            $request->only([
                'search',
                'order_status',
                'payment_status',
                'payment_method',
                'date_from',
                'date_to',
                'per_page',
            ])
        );

        return response()->json([
            'message' => 'Daftar pesanan berhasil diambil.',
            'orders' => $orders,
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

    public function show(Request $request, Order $order): JsonResponse
    {
        $detail = $this->orderService->getOrderDetail($request->user(), $order);

        return response()->json([
            'message' => 'Detail pesanan berhasil diambil.',
            'order' => $detail,
            'allowed_next_statuses' => $this->orderService->allowedNextStatusesFor($request->user(), $detail),
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): JsonResponse
    {
        $updated = $this->orderService->updateStatus(
            actor: $request->user(),
            order: $order,
            targetStatus: $request->validated('status'),
            notes: $request->validated('notes'),
        );

        return response()->json([
            'message' => 'Status pesanan berhasil diperbarui.',
            'order' => $updated,
            'allowed_next_statuses' => $this->orderService->allowedNextStatusesFor($request->user(), $updated),
        ]);
    }

    public function cancel(CancelOrderRequest $request, Order $order): JsonResponse
    {
        $cancelled = $this->orderService->cancelOrder(
            actor: $request->user(),
            order: $order,
            notes: $request->validated('notes'),
        );

        return response()->json([
            'message' => 'Pesanan berhasil dibatalkan.',
            'order' => $cancelled,
        ]);
    }
}