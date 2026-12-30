<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    private string $serverKey;
    private bool $isProduction;
    private int $expiryMinutes;

    public function __construct()
    {
        $this->serverKey = (string) config('midtrans.server_key', '');
        $this->isProduction = (bool) config('midtrans.is_production', false);
        $this->expiryMinutes = max(1, (int) config('midtrans.expiry_minutes', 15));
    }

    public function snapUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function coreApiBaseUrl(): string
    {
        return $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Buat transaksi Snap Sandbox untuk QRIS dan kembalikan token + redirect_url.
     *
     * @return array{token: string, redirect_url: string|null, expired_at: \Illuminate\Support\Carbon, raw: array}
     */
    public function createSnapTransaction(Order $order): array
    {
        $this->ensureServerKeyConfigured();

        $order->loadMissing(['user', 'items']);

        $grossAmount = (int) round((float) $order->total_amount);

        if ($grossAmount < 1) {
            throw new RuntimeException('Total tagihan Midtrans minimal Rp1.');
        }

        $now = now();
        $expiredAt = $now->copy()->addMinutes($this->expiryMinutes);

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $this->buildItemDetails($order, $grossAmount),
            'customer_details' => [
                'first_name' => Str::limit($order->user?->name ?? 'Pembeli', 50, ''),
                'email' => $order->user?->email ?? 'pembeli@example.com',
            ],
            // Fokus ke QRIS di Midtrans Sandbox (gopay disertakan karena simulator QRIS Snap Sandbox sering memakai jalur QRIS/GoPay)
            'enabled_payments' => ['other_qris', 'gopay'],
            'expiry' => [
                'start_time' => $now->format('Y-m-d H:i:s O'),
                'unit' => 'minutes',
                'duration' => $this->expiryMinutes,
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->post($this->snapUrl(), $payload);

        if ($response->failed()) {
            $body = $response->json();
            $errorMsg = is_array($body) && isset($body['error_messages'])
                ? implode('; ', (array) $body['error_messages'])
                : $response->body();

            throw new RuntimeException("Midtrans Snap error ({$response->status()}): {$errorMsg}");
        }

        $data = $response->json();

        if (empty($data['token'])) {
            throw new RuntimeException('Midtrans tidak mengembalikan snap_token.');
        }

        return [
            'token' => (string) $data['token'],
            'redirect_url' => isset($data['redirect_url']) ? (string) $data['redirect_url'] : null,
            'expired_at' => $expiredAt,
            'raw' => is_array($data) ? $data : [],
        ];
    }

    /**
     * Cek status transaksi langsung ke Core API Midtrans (berguna saat testing lokal tanpa ngrok).
     */
    public function getTransactionStatus(string $orderNumber): array
    {
        $this->ensureServerKeyConfigured();

        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->get("{$this->coreApiBaseUrl()}/{$orderNumber}/status");

        if ($response->failed()) {
            $body = $response->json();
            $errorMsg = is_array($body) && isset($body['status_message'])
                ? (string) $body['status_message']
                : $response->body();

            throw new RuntimeException("Midtrans status error ({$response->status()}): {$errorMsg}");
        }

        $data = $response->json();

        return is_array($data) ? $data : [];
    }

    /**
     * Verifikasi signature SHA-512 dari webhook Midtrans.
     */
    public function verifySignature(array $payload): bool
    {
        if ($this->serverKey === '') {
            return false;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        return hash_equals($expected, $signatureKey);
    }

    private function buildItemDetails(Order $order, int $grossAmount): array
    {
        $items = [];
        $sum = 0;

        foreach ($order->items as $item) {
            $price = (int) round((float) $item->product_price);
            $qty = (int) $item->quantity;

            $items[] = [
                'id' => 'PROD-'.$item->product_id,
                'price' => $price,
                'quantity' => $qty,
                'name' => Str::limit($item->product_name, 50, ''),
            ];

            $sum += $price * $qty;
        }

        $discount = (int) round((float) $order->discount_amount);

        if ($discount > 0) {
            $items[] = [
                'id' => 'DISCOUNT',
                'price' => -$discount,
                'quantity' => 1,
                'name' => 'Diskon Promo',
            ];

            $sum -= $discount;
        }

        // Pastikan total item_details 100% sama dengan gross_amount (syarat ketat Midtrans)
        if ($sum !== $grossAmount || empty($items)) {
            return [[
                'id' => $order->order_number,
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => Str::limit("Pesanan {$order->order_number}", 50, ''),
            ]];
        }

        return $items;
    }

    private function ensureServerKeyConfigured(): void
    {
        if (blank($this->serverKey)) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi di .env.');
        }
    }
}