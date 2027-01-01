@extends('layouts.buyer')

@section('title', 'Struk Pembayaran ' . ($pesanan['kode'] ?? ''))
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/riwayat.css') }}" rel="stylesheet">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/riwayat.js') }}"></script>
@endpush

@section('buyer')
<x-receipt :order="$pesanan" />

<div class="d-flex flex-wrap justify-content-center gap-2 mt-4 no-print">
    <button type="button" class="btn-ipk btn-ipk--gradient btn-ipk--sm" data-print>
        <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
    </button>

    <x-button variant="outline" size="sm" :href="route('orders.show', ['order' => $orderModel, 'view' => 'status'])">
        Kembali ke Status
    </x-button>

    <x-button variant="outline" size="sm" :href="route('orders.index', ['tab' => 'riwayat'])">
        Riwayat Pesanan
    </x-button>
</div>
@endsection