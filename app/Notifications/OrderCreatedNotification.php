<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Order $order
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
        $payment = $order->payments->first();
        $method = $payment?->payment_method === 'qris' ? 'QRIS (Midtrans)' : 'Tunai di Kasir';

        $mail = (new MailMessage)
            ->subject("Pesanan Baru #{$order->order_number} - Info Perut Kenyang")
            ->greeting("Halo {$notifiable->name},")
            ->line("Pesanan Anda dengan nomor #{$order->order_number} telah berhasil dibuat.")
            ->line("Metode Pembayaran: {$method}");

        foreach ($order->items as $item) {
            $itemTotal = $this->formatRupiah((float) $item->subtotal);
            $mail->line("- {$item->product_name} x{$item->quantity} ({$itemTotal})");
        }

        if ((float) $order->discount_amount > 0) {
            $mail->line('Diskon: -' . $this->formatRupiah((float) $order->discount_amount));
        }

        $mail->line('Total Tagihan: ' . $this->formatRupiah((float) $order->total_amount));

        if ($payment?->payment_method === 'qris') {
            $mail->line('Silakan selesaikan pembayaran QRIS sebelum batas waktu berakhir agar pesanan langsung diproses dapur.');
        } else {
            $mail->line('Silakan lakukan pembayaran tunai di kasir dengan menyebutkan nomor pesanan Anda.');
        }

        return $mail
            ->action('Lihat Detail Pesanan', route('orders.show', $order))
            ->salutation('Terima kasih, Tim Info Perut Kenyang');
    }

    private function formatRupiah(float $amount): string
    {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }
}