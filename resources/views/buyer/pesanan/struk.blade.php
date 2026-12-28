@extends('layouts.buyer')

@section('title', 'Struk Pembayaran')
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/riwayat.css') }}" rel="stylesheet">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/riwayat.js') }}"></script>
@endpush

@section('buyer')
@php
    // ===== DATA CONTOH. Ganti varian lewat alamat: /struk?metode=Tunai&status=lunas|menunggu|gagal =====
    $statusDemo = request()->query('status') ?: 'lunas';
    $metodeDemo = request()->query('metode') ?: 'QRIS';

    $pesanan = $pesanan ?? [
        'kode'      => 'IPK-20261227-001',
        'tanggal'   => '27 Des 2026, 17.10',
        'kantin'    => 'Kedai Bu Inah',
        'metode'    => $metodeDemo,
        'status'    => $statusDemo,
        'biaya'     => 1000,
        'total'     => 29000,
        'struk_url' => null,
        'items'     => [
            ['nama' => 'Nasi Goreng Ayam', 'harga' => 18000, 'qty' => 1],
            ['nama' => 'Es Teh Manis',     'harga' => 5000,  'qty' => 2],
        ],
    ];
@endphp

<x-receipt :order="$pesanan" />

<div class="d-flex flex-wrap justify-content-center gap-2 mt-4 no-print">
    <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm" data-print>
        <i class="bi bi-printer me-1"></i> Cetak
    </button>

    @if ($pesanan['struk_url'])
        <x-button variant="gradient" size="sm" :href="$pesanan['struk_url']">
            <i class="bi bi-download me-1"></i> Unduh struk
        </x-button>
    @endif

    <x-button variant="outline" size="sm" :href="url('/pesanan')">Kembali ke Status</x-button>
</div>
@endsection