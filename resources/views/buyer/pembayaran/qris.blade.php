@extends('layouts.buyer')

@section('title', 'Pembayaran QRIS')
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/checkout.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    @if (! empty($midtransClientKey))
        <script src="{{ ! empty($midtransIsProduction) ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                data-client-key="{{ $midtransClientKey }}"></script>
    @endif
    <script src="{{ asset('assets/js/checkout.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const payBtn = document.querySelector('[data-midtrans-pay]');
            if (!payBtn) return;

            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const payUrl = payBtn.dataset.payUrl;
            const syncUrl = payBtn.dataset.syncUrl;

            const syncAndReload = async () => {
                try {
                    await fetch(syncUrl, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    });
                } finally {
                    window.location.reload();
                }
            };

            const openSnap = (snapToken, redirectUrl) => {
                if (snapToken && window.snap && typeof window.snap.pay === 'function') {
                    window.snap.pay(snapToken, {
                        onSuccess: () => syncAndReload(),
                        onPending: () => syncAndReload(),
                        onError: () => {
                            window.ipkToast?.('Pembayaran gagal', 'Silakan coba kembali atau cek status pembayaran.', 'danger');
                            syncAndReload();
                        },
                        onClose: () => {
                            window.ipkToast?.('Jendela ditutup', 'Tekan "Cek Status Pembayaran" jika sudah membayar.', 'info');
                        },
                    });
                    return;
                }

                if (redirectUrl) {
                    window.location.href = redirectUrl;
                    return;
                }

                window.ipkToast?.('Snap belum siap', 'Konfigurasi Midtrans belum lengkap. Cek status pembayaran secara manual.', 'danger');
            };

            payBtn.addEventListener('click', async () => {
                payBtn.disabled = true;
                const oldText = payBtn.innerHTML;
                payBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menghubungkan Midtrans...';

                try {
                    const res = await fetch(payUrl, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    });
                    const data = await res.json().catch(() => ({}));

                    if (!res.ok) {
                        window.ipkToast?.('Gagal memuat QRIS', data.message || 'Terjadi kesalahan saat membuat transaksi.', 'danger');
                        return;
                    }

                    openSnap(data.snap_token, data.redirect_url);
                } catch {
                    window.ipkToast?.('Koneksi bermasalah', 'Gagal menghubungi server pembayaran.', 'danger');
                } finally {
                    payBtn.disabled = false;
                    payBtn.innerHTML = oldText;
                }
            });
        });
    </script>
@endpush

@section('buyer')
@php
    $labelBayar  = [
        'menunggu'    => 'Menunggu pembayaran',
        'lunas'       => 'Pembayaran diterima',
        'kedaluwarsa' => 'Waktu habis',
        'gagal'       => 'Pembayaran gagal',
    ][$pesanan['status_bayar']] ?? 'Menunggu pembayaran';

    $varianBayar = [
        'menunggu'    => 'pending',
        'lunas'       => 'success',
        'kedaluwarsa' => 'danger',
        'gagal'       => 'danger',
    ][$pesanan['status_bayar']] ?? 'neutral';
@endphp

<div class="pay-card">
    <h1 class="pay-card__title">Pembayaran QRIS</h1>
    <p class="pay-card__sub">Gunakan e-wallet atau m-banking apa saja yang mendukung QRIS melalui Midtrans.</p>

    @if ($errors->has('payment') || $errors->has('order'))
        <div class="alert alert-danger py-2 px-3 small text-start mb-3">
            {{ $errors->first('payment') ?: $errors->first('order') }}
        </div>
    @endif

    <div class="pay-amount">
        <small>Total pembayaran</small>
        <strong>Rp{{ number_format($pesanan['total'], 0, ',', '.') }}</strong>
    </div>

    <div class="qr-box">
        <i class="bi bi-qr-code" style="font-size:5rem;color:#999"></i>
    </div>

    <div class="pay-status"><x-badge :variant="$varianBayar">{{ $labelBayar }}</x-badge></div>

    @if ($pesanan['status_bayar'] === 'menunggu' && ! empty($pesanan['kedaluwarsa']))
        <div class="pay-timer" data-countdown="{{ $pesanan['kedaluwarsa'] }}">
            Selesaikan pembayaran dalam
            <strong data-countdown-text>15:00</strong>
        </div>
    @endif

    <div class="d-grid gap-2 mt-3">
        @if ($pesanan['status_bayar'] === 'menunggu')
            <button type="button"
                    class="btn-ipk btn-ipk--gradient"
                    data-midtrans-pay
                    data-pay-url="{{ route('orders.pay.qris', $orderModel) }}"
                    data-sync-url="{{ route('orders.payment.sync', $orderModel) }}">
                <i class="bi bi-qr-code-scan me-1"></i> Tampilkan Kode QRIS & Bayar
            </button>

            @if (! empty($pesanan['redirect_url']))
                <a href="{{ $pesanan['redirect_url'] }}" target="_blank" rel="noopener"
                   class="btn-ipk btn-ipk--outline">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Halaman Midtrans
                </a>
            @endif
        @endif
    </div>

    <section class="pay-steps">
        <h2>Cara membayar</h2>
        <ol>
            <li>Tekan tombol <strong>Tampilkan Kode QRIS &amp; Bayar</strong> di atas.</li>
            <li>Scan kode QR menggunakan e-wallet atau m-banking kamu.</li>
            <li>Pastikan nominal sesuai total pembayaran, lalu konfirmasi.</li>
            <li>Setelah selesai, tekan <strong>Cek Status Pembayaran</strong> di bawah.</li>
        </ol>
    </section>

    <x-order-detail :code="$pesanan['kode']"
                    :items="$pesanan['items']"
                    :discount="$pesanan['diskon']"
                    :fee="$pesanan['biaya']"
                    :total="$pesanan['total']" />

    <div class="d-grid gap-2 mt-4">
        <form method="POST" action="{{ route('orders.payment.sync', $orderModel) }}" class="d-grid" data-loading>
            @csrf
            <button type="submit" class="btn-ipk btn-ipk--outline">
                <i class="bi bi-arrow-clockwise me-1"></i> Cek Status Pembayaran
            </button>
        </form>

        <x-button variant="outline" :href="route('orders.show', ['order' => $orderModel, 'view' => 'status'])">
            Lihat Status Pesanan
        </x-button>

        @if (! empty($canCancel))
            <button type="button" class="btn-ipk btn-ipk--danger"
                    data-bs-toggle="modal" data-bs-target="#modalBatalkanQris">
                Batalkan Pesanan
            </button>
        @endif

        <x-button variant="outline" :href="route('home')">Kembali ke Beranda</x-button>
    </div>
</div>

@if (! empty($canCancel))
    <x-modal id="modalBatalkanQris" title="Batalkan pesanan ini?">
        <form id="formBatalkanQris" method="POST" action="{{ route('orders.cancel', $orderModel) }}">
            @csrf
            <p class="mb-2">Pesanan <strong>{{ $pesanan['kode'] }}</strong> akan dibatalkan dan stok produk dikembalikan.</p>
            <textarea name="notes" rows="2" maxlength="500" class="form-control"
                      placeholder="Alasan pembatalan (opsional)"></textarea>
        </form>
        <x-slot:footer>
            <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" form="formBatalkanQris" class="btn-ipk btn-ipk--danger btn-ipk--sm">Ya, Batalkan</button>
        </x-slot:footer>
    </x-modal>
@endif
@endsection