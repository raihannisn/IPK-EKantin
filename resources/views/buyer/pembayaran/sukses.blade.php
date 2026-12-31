@extends('layouts.buyer')

@section('title', 'Pembayaran Berhasil')
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/status.css') }}" rel="stylesheet">
@endpush

@section('buyer')
@php
    // ===== DATA CONTOH =====
    $pesanan = $pesanan ?? ['kode' => 'IPK-20261227-001', 'total' => 29000];
@endphp

<x-result-card variant="success"
               title="Pembayaran berhasil!"
               text="Pesanan sedang diproses"
               :meta="'Kode ' . $pesanan['kode'] . ' • Total Rp' . number_format($pesanan['total'], 0, ',', '.')">
    <x-button variant="outline" :href="url('/')">Kembali</x-button>
    <x-button variant="gradient" :href="url('/pesanan')">Cek Status Pesanan</x-button>
</x-result-card>
@endsection