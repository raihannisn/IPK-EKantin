@extends('layouts.buyer')

@section('title', ($activeTab ?? 'pesanan') === 'riwayat' ? 'Riwayat Pesanan' : 'Pesanan Saya')
@section('nav_active', ($activeTab ?? 'pesanan') === 'riwayat' ? 'riwayat' : 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/riwayat.css') }}" rel="stylesheet">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/riwayat.js') }}"></script>
@endpush

@section('buyer')
@php
    $statusList = [
        'waiting_payment' => 'Menunggu Pembayaran',
        'confirmed'       => 'Dikonfirmasi',
        'processing'      => 'Sedang Dimasak',
        'ready'           => 'Siap Diambil',
        'completed'       => 'Selesai',
        'cancelled'       => 'Dibatalkan',
    ];
    $selectedStatus = request('order_status', request('status'));
    $dari = request('date_from', request('dari'));
    $sampai = request('date_to', request('sampai'));
@endphp

<h1 class="page-title">{{ ($activeTab ?? 'pesanan') === 'riwayat' ? 'Riwayat Pesanan' : 'Pesanan Saya' }}</h1>
<p class="page-subtitle">Pantau seluruh status transaksi dan pembayaranmu di sini.</p>

<form method="GET" action="{{ route('orders.index') }}" class="filter-bar">
    @if (request()->filled('tab'))
        <input type="hidden" name="tab" value="{{ request('tab') }}">
    @endif

    <div>
        <label for="search">Cari kode</label>
        <input type="search" id="search" name="search" value="{{ request('search') }}"
               placeholder="ORD-..." class="form-control form-control-sm">
    </div>
    <div>
        <label for="dari">Dari tanggal</label>
        <input type="date" id="dari" name="date_from" value="{{ $dari }}" class="form-control form-control-sm">
    </div>
    <div>
        <label for="sampai">Sampai tanggal</label>
        <input type="date" id="sampai" name="date_to" value="{{ $sampai }}" min="{{ $dari }}" class="form-control form-control-sm">
    </div>
    <div>
        <label for="filterStatus">Status</label>
        <select id="filterStatus" name="order_status" class="form-select form-select-sm">
            <option value="">Semua status</option>
            @foreach ($statusList as $nilai => $nama)
                <option value="{{ $nilai }}" @selected($selectedStatus === $nilai)>{{ $nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="filter-bar__actions">
        <button type="submit" class="btn-ipk btn-ipk--gradient btn-ipk--sm">Terapkan</button>
        <a href="{{ route('orders.index', request()->filled('tab') ? ['tab' => request('tab')] : []) }}"
           class="btn-ipk btn-ipk--outline btn-ipk--sm">Reset</a>
    </div>
</form>

@forelse ($riwayat as $order)
    <x-history-card :order="$order" />
@empty
    @if (request()->hasAny(['search', 'date_from', 'date_to', 'order_status', 'dari', 'sampai', 'status']))
        <x-empty-state icon="bi-search" title="Pesanan tidak ditemukan"
                       text="Coba ubah filter pencarian, tanggal, atau status." />
    @else
        <x-empty-state icon="bi-clock-history" title="Belum ada pesanan"
                       text="Pesanan yang kamu buat akan muncul di sini." />
    @endif
@endforelse

@if ($riwayat instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $riwayat->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        <x-pagination :paginator="$riwayat" />
    </div>
@endif
@endsection