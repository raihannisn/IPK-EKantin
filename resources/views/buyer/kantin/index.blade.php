@extends('layouts.buyer')

@section('title', 'Daftar Kantin')
@section('nav_active', 'kantin')
@section('nav_cart', '1')

@section('buyer')
@php
    // ===== DATA CONTOH =====
    $kantin = $kantin ?? [
        ['id' => 1, 'nama' => 'Kedai Bu Inah',   'meta' => ['Kantin A', 'Buka 07.00 - 16.00'], 'gambar' => null],
        ['id' => 2, 'nama' => 'Kantin Pak Budi', 'meta' => ['Kantin B', 'Buka 08.00 - 15.00'], 'gambar' => null],
        ['id' => 3, 'nama' => 'Warung Mbak Sri', 'meta' => ['Kantin C', 'Buka 07.00 - 14.00'], 'gambar' => null],
    ];

    $makananFavorit = $makananFavorit ?? [
        ['nama' => 'Nasi Goreng Ayam', 'sub' => 'Kedai Bu Inah',   'rating' => 4.9, 'gambar' => null],
        ['nama' => 'Mie Ayam Bakso',   'sub' => 'Kantin Pak Budi', 'rating' => 4.7, 'gambar' => null],
    ];
@endphp

<h1 class="page-title">Daftar Kantin</h1>
<p class="page-subtitle">Pilih kantin favorit kamu!</p>

<div class="row g-4">
    <div class="col-lg-8">
        @forelse ($kantin as $k)
            <x-kantin-card :name="$k['nama']" :meta="$k['meta']" :image="$k['gambar']"
                           :href="url('/kantin/' . $k['id'])" />
        @empty
            <x-empty-state icon="bi-shop" title="Belum ada kantin" text="Kantin akan muncul di sini." />
        @endforelse
    </div>

    <div class="col-lg-4">
        <x-side-card title="Kupon Spesial!" icon="bi-gift">
            <div class="coupon-ipk coupon-ipk--tall"></div>
        </x-side-card>

        <x-side-card title="Makanan Favorit" icon="bi-star-fill" more="#" class="mt-3">
            <p class="card-ipk__note">Data berubah berdasarkan makanan yang sering dipesan.</p>
            @foreach ($makananFavorit as $m)
                <x-mini-item :name="$m['nama']" :sub="$m['sub']" :rating="$m['rating']" :image="$m['gambar']" />
            @endforeach
        </x-side-card>
    </div>
</div>
@endsection