<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentConfirmedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Order $order,
        public readonly Payment $payment
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order;
        $payment = $this->payment;
        $method = $payment->payment_method === 'qris' ? 'QRIS (Midtrans)' : 'Tunai di Kasir';
        $paidAt = $payment->paid_at
            ? $payment->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
            : now('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';

        return (new MailMessage)
            ->subject("Pembayaran Lunas #{$order->order_number} - Info Perut Kenyang")
            ->greeting("Halo {$notifiable->name},")
            ->line("Pembayaran untuk pesanan #{$order->order_number} telah berhasil dikonfirmasi.")
            ->line("Metode Pembayaran: {$method}")
            ->line('Nominal Dibayar: Rp' . number_format((float) $payment->amount, 0, ',', '.'))
            ->line("Waktu Pembayaran: {$paidAt}")
            ->line('Status pesanan Anda sekarang Dikonfirmasi dan segera masuk antrean dapur.')
            ->action('Pantau Status Pesanan', route('orders.show', $order))
            ->salutation('Terima kasih, Tim Info Perut Kenyang');
    }
}