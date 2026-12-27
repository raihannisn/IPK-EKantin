@extends('layouts.buyer')

@section('title', 'Pembayaran Tunai')
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/checkout.css') }}" rel="stylesheet">
@endpush

@section('buyer')
@php
    // ===== DATA CONTOH =====
    $pesanan = $pesanan ?? [
        'kode'     => 'IPK-20261227-002',
        'total'    => 28000,
        'biaya'    => 1000,
        'barcode'  => null,                      // URL gambar barcode dari BE
        'status_bayar'   => 'Menunggu pembayaran',
        'status_pesanan' => 'Menunggu konfirmasi',
        'items'    => [
            ['nama' => 'Nasi Goreng Ayam', 'harga' => 18000, 'qty' => 1],
            ['nama' => 'Es Teh Manis',     'harga' => 5000,  'qty' => 2],
        ],
    ];
@endphp

<div class="pay-card">
    <h1 class="pay-card__title">Bayar ke kasir</h1>
    <p class="pay-card__sub">Tunjukkan kode ini kepada kasir untuk membayar pesananmu.</p>

    <div class="qr-box qr-box--barcode">
        @if ($pesanan['barcode'])
            <img src="{{ $pesanan['barcode'] }}" alt="Barcode pesanan {{ $pesanan['kode'] }}">
        @else
            <i class="bi bi-upc" style="font-size:4rem;color:#999"></i>
        @endif
    </div>
    <div class="pay-code">{{ $pesanan['kode'] }}</div>

    <div class="detail-ipk mt-0 pt-0 border-0">
        <div class="detail-ipk__row">
            <span>Status pembayaran</span>
            <x-badge variant="pending">{{ $pesanan['status_bayar'] }}</x-badge>
        </div>
        <div class="detail-ipk__row">
            <span>Status pesanan</span>
            <x-badge variant="neutral">{{ $pesanan['status_pesanan'] }}</x-badge>
        </div>
    </div>

    <x-order-detail :items="$pesanan['items']" :fee="$pesanan['biaya']" :total="$pesanan['total']" />

    <div class="d-grid gap-2 mt-4">
        <x-button variant="gradient" :href="url('/pesanan')">Cek Status Pesanan</x-button>
        <x-button variant="outline" :href="url('/')">Kembali ke Beranda</x-button>
    </div>
</div>
@endsection