<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification
{
    use Queueable;

    private const STATUS_LABELS = [
        'waiting_payment' => 'Menunggu Pembayaran',
        'confirmed' => 'Dikonfirmasi',
        'processing' => 'Sedang Diproses Dapur',
        'ready' => 'Siap Diambil',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public function __construct(
        public readonly Order $order,
        public readonly ?string $previousStatus,
        public readonly string $newStatus,
        public readonly ?string $notes = null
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
        $newLabel = self::STATUS_LABELS[$this->newStatus] ?? $this->newStatus;
        $previousLabel = $this->previousStatus
            ? (self::STATUS_LABELS[$this->previousStatus] ?? $this->previousStatus)
            : null;

        $mail = (new MailMessage)
            ->subject("Update Pesanan #{$order->order_number}: {$newLabel} - Info Perut Kenyang")
            ->greeting("Halo {$notifiable->name},")
            ->line("Status pesanan Anda #{$order->order_number} telah diperbarui.");

        if ($previousLabel !== null) {
            $mail->line("Perubahan Status: {$previousLabel} → {$newLabel}");
        } else {
            $mail->line("Status Terbaru: {$newLabel}");
        }

        $guidance = match ($this->newStatus) {
            'processing' => 'Pesanan Anda sedang disiapkan oleh petugas dapur.',
            'ready' => 'Pesanan Anda sudah siap! Silakan ambil pesanan di konter Info Perut Kenyang.',
            'completed' => 'Pesanan Anda telah selesai. Selamat menikmati hidangan Anda!',
            'cancelled' => 'Pesanan Anda telah dibatalkan.',
            default => null,
        };

        if ($guidance !== null) {
            $mail->line($guidance);
        }

        if (filled($this->notes)) {
            $mail->line("Catatan: {$this->notes}");
        }

        return $mail
            ->action('Lihat Detail Pesanan', route('orders.show', $order))
            ->salutation('Terima kasih, Tim Info Perut Kenyang');
    }
}