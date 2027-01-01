@extends('layouts.buyer')

@section('title', 'Dashboard Pembeli')
@section('nav_active', 'beranda')

@section('buyer')
@php
    $summary = $dashboardData['summary'] ?? [];
    $activeOrders = collect($dashboardData['active_orders'] ?? []);
    $statusLabel = [
        'waiting_payment' => ['Menunggu Bayar', 'pending'],
        'confirmed'       => ['Dikonfirmasi', 'process'],
        'processing'      => ['Sedang Dimasak', 'process'],
        'ready'           => ['Siap Diambil', 'success'],
        'completed'       => ['Selesai', 'success'],
        'cancelled'       => ['Dibatalkan', 'danger'],
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1">Halo, {{ auth()->user()->name }}</h1>
        <p class="page-subtitle mb-0">Ringkasan pesanan dan aktivitas belanjamu di IPK.</p>
    </div>
    <div class="d-flex gap-2">
        <x-button variant="gradient" size="sm" :href="route('home')">Pesan Menu</x-button>
        <x-button variant="outline" size="sm" :href="route('cart.index')">Keranjang</x-button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-ipk h-100">
            <small class="text-muted d-block">Total Pesanan</small>
            <strong class="fs-3">{{ $summary['total_orders_count'] ?? 0 }}</strong>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-ipk h-100">
            <small class="text-muted d-block">Pesanan Aktif</small>
            <strong class="fs-3">{{ $summary['active_orders_count'] ?? 0 }}</strong>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-ipk h-100">
            <small class="text-muted d-block">Selesai</small>
            <strong class="fs-3">{{ $summary['completed_orders_count'] ?? 0 }}</strong>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-ipk h-100">
            <small class="text-muted d-block">Total Belanja</small>
            <strong class="fs-5">Rp{{ number_format((float) ($summary['total_spent'] ?? 0), 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

<x-side-card title="Pesanan Aktif" icon="bi-bag-check">
    @forelse ($activeOrders as $order)
        @php
            [$label, $variant] = $statusLabel[$order->order_status] ?? ['-', 'neutral'];
        @endphp
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 py-2 border-bottom">
            <div>
                <strong class="d-block">{{ $order->order_number }}</strong>
                <small class="text-muted">
                    {{ $order->items->map(fn ($i) => $i->quantity . 'x ' . $i->product_name)->implode(', ') }}
                </small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <x-badge :variant="$variant">{{ $label }}</x-badge>
                <strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                <x-button variant="outline" size="sm" :href="route('orders.show', $order)">Lihat</x-button>
            </div>
        </div>
    @empty
        <x-empty-state icon="bi-bag" title="Tidak ada pesanan aktif"
                       text="Yuk pilih makanan favoritmu di beranda!" />
    @endforelse
</x-side-card>
@endsection