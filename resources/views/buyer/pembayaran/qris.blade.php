@extends('layouts.buyer')

@section('title', 'Pembayaran QRIS')
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/checkout.css') }}" rel="stylesheet">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/checkout.js') }}"></script>
@endpush

@section('buyer')
@php
    // ===== DATA CONTOH =====
    $pesanan = $pesanan ?? [
        'kode'         => 'IPK-20261227-001',
        'total'        => 29000,
        'biaya'        => 1000,
        'qr'           => null,
        'status_bayar' => 'menunggu',                           // menunggu | lunas | kedaluwarsa | gagal (dari BE)
        'kedaluwarsa'  => now()->addMinutes(15)->toIso8601String(),
        'items'        => [
            ['nama' => 'Nasi Goreng Ayam', 'harga' => 18000, 'qty' => 1],
            ['nama' => 'Es Teh Manis',     'harga' => 5000,  'qty' => 2],
        ],
    ];

    $labelBayar  = ['menunggu' => 'Menunggu pembayaran', 'lunas' => 'Pembayaran diterima', 'kedaluwarsa' => 'Waktu habis', 'gagal' => 'Pembayaran gagal'][$pesanan['status_bayar']] ?? 'Status tidak diketahui';
    $varianBayar = ['menunggu' => 'pending', 'lunas' => 'success', 'kedaluwarsa' => 'danger', 'gagal' => 'danger'][$pesanan['status_bayar']] ?? 'neutral';
@endphp

<div class="pay-card">
    <h1 class="pay-card__title">Scan QRIS untuk membayar</h1>
    <p class="pay-card__sub">Gunakan e-wallet atau m-banking apa saja yang mendukung QRIS.</p>

    <div class="pay-amount">
        <small>Total pembayaran</small>
        <strong>Rp{{ number_format($pesanan['total'], 0, ',', '.') }}</strong>
    </div>

    <div class="qr-box">
        @if ($pesanan['qr'])
            <img src="{{ $pesanan['qr'] }}" alt="Kode QRIS pesanan {{ $pesanan['kode'] }}">
        @else
            <i class="bi bi-qr-code" style="font-size:5rem;color:#999"></i>
        @endif
    </div>

    <div class="pay-status"><x-badge :variant="$varianBayar">{{ $labelBayar }}</x-badge></div>

    <div class="pay-timer" data-countdown="{{ $pesanan['kedaluwarsa'] }}">
        Selesaikan pembayaran dalam
        <strong data-countdown-text>15:00</strong>
    </div>

    <section class="pay-steps">
        <h2>Cara membayar</h2>
        <ol>
            <li>Buka aplikasi e-wallet atau m-banking di ponselmu.</li>
            <li>Pilih menu <strong>Scan</strong> atau <strong>QRIS</strong>.</li>
            <li>Arahkan kamera ke kode QR di atas.</li>
            <li>Pastikan nominal sesuai total pembayaran, lalu konfirmasi.</li>
            <li>Setelah selesai, tekan <strong>Cek Status Pembayaran</strong>.</li>
        </ol>
    </section>

    <x-order-detail :code="$pesanan['kode']" :items="$pesanan['items']"
                    :fee="$pesanan['biaya']" :total="$pesanan['total']" />

    <div class="d-grid gap-2 mt-4">
        <x-button variant="gradient" :href="url()->current()">
            <i class="bi bi-arrow-clockwise me-1"></i> Cek Status Pembayaran
        </x-button>
        <x-button variant="outline" :href="url('/pesanan')">Lihat Status Pesanan</x-button>
        <x-button variant="outline" :href="url('/')">Kembali ke Beranda</x-button>
    </div>
</div>
@endsection