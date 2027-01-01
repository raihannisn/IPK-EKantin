<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Notifications\OrderCreatedNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Notifications\PaymentConfirmedNotification;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class OrderNotificationService
{
    public function sendOrderCreated(Order $order): void
    {
        $order->loadMissing(['user', 'items', 'payments']);

        $this->dispatchAfterCommit(
            order: $order,
            notification: new OrderCreatedNotification($order),
            eventName: 'order_created'
        );
    }

    public function sendPaymentConfirmed(Order $order, Payment $payment): void
    {
        $order->loadMissing(['user', 'items']);

        $this->dispatchAfterCommit(
            order: $order,
            notification: new PaymentConfirmedNotification($order, $payment),
            eventName: 'payment_confirmed'
        );
    }

    public function sendOrderStatusUpdated(
        Order $order,
        ?string $previousStatus,
        string $newStatus,
        ?string $notes = null
    ): void {
        $order->loadMissing(['user']);

        $this->dispatchAfterCommit(
            order: $order,
            notification: new OrderStatusUpdatedNotification($order, $previousStatus, $newStatus, $notes),
            eventName: "order_status_{$newStatus}"
        );
    }

    private function dispatchAfterCommit(Order $order, Notification $notification, string $eventName): void
    {
        DB::afterCommit(function () use ($order, $notification, $eventName) {
            $user = $order->user;

            if (! $user || blank($user->email)) {
                return;
            }

            try {
                $user->notify($notification);
            } catch (Throwable $e) {
                Log::warning('Gagal mengirim notifikasi email pesanan.', [
                    'event' => $eventName,
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });
    }
}