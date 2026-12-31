@extends('layouts.buyer')

@section('title', 'Pembayaran Gagal')
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/status.css') }}" rel="stylesheet">
@endpush

@section('buyer')
@php
    // ===== DATA CONTOH =====
    $pesanan = $pesanan ?? ['kode' => 'IPK-20261227-001', 'alasan' => 'Waktu pembayaran habis.'];
@endphp

<x-result-card variant="danger"
               title="Pembayaran gagal"
               text="Pesanan tidak diproses"
               :meta="$pesanan['alasan'] ?? null">
    <x-button variant="outline" :href="url('/')">Kembali</x-button>
    <x-button variant="gradient" :href="url('/checkout')">Coba Lagi</x-button>
</x-result-card>
@endsection