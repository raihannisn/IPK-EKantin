@extends('layouts.buyer')

@section('title', 'Beranda')
@section('nav_active', 'beranda')

@section('buyer')
@php
    // ===== DATA CONTOH. Kalau BE sudah mengirim variabelnya dari Controller, bagian ini otomatis diabaikan =====
    $kategori = $kategori ?? ['Semua', 'Makanan', 'Minuman', 'Camilan', 'Lainnya'];

    $produk = $produk ?? [
        ['id' => 1, 'nama' => 'Nasi Goreng Ayam', 'harga' => 18000, 'meta' => ['Makanan', 'Kedai Bu Inah'],   'gambar' => null, 'tersedia' => true],
        ['id' => 2, 'nama' => 'Es Teh Manis',     'harga' => 5000,  'meta' => ['Minuman', 'Kedai Bu Inah'],   'gambar' => null, 'tersedia' => true],
        ['id' => 3, 'nama' => 'Mie Ayam Bakso',   'harga' => 15000, 'meta' => ['Makanan', 'Kantin Pak Budi'], 'gambar' => null, 'tersedia' => true],
        ['id' => 4, 'nama' => 'Pisang Goreng',    'harga' => 8000,  'meta' => ['Camilan', 'Kantin Pak Budi'], 'gambar' => null, 'tersedia' => false],
    ];

    $keranjang = $keranjang ?? [
        ['nama' => 'Nasi Goreng Ayam', 'kantin' => 'Kedai Bu Inah', 'harga' => 18000, 'qty' => 1, 'gambar' => null],
        ['nama' => 'Es Teh Manis',     'kantin' => 'Kedai Bu Inah', 'harga' => 5000,  'qty' => 2, 'gambar' => null],
    ];

    $kantinFavorit = $kantinFavorit ?? [
        ['nama' => 'Kedai Bu Inah',    'sub' => 'Kantin A • Buka', 'rating' => 4.8, 'gambar' => null],
        ['nama' => 'Kantin Pak Budi',  'sub' => 'Kantin B • Buka', 'rating' => 4.5, 'gambar' => null],
    ];
@endphp

<div class="row g-4">

    {{-- ===== KOLOM KIRI: pencarian, banner, daftar menu ===== --}}
    <div class="col-lg-8">
        <x-search-bar />

        <div class="hero-ipk mt-3">
            <div class="chip-list">
                @foreach ($kategori as $k)
                    <x-chip :active="request('kategori', 'Semua') === $k"
                            :href="'?kategori=' . urlencode($k)">{{ $k }}</x-chip>
                @endforeach
            </div>
        </div>

        <div class="text-end my-3">
            <a href="{{ url('/kantin') }}" class="link-ipk">Lihat semua...</a>
        </div>

        <div class="row g-4">
            @forelse ($produk as $p)
                <div class="col-12 col-md-6">
                    <x-product-card :name="$p['nama']" :price="$p['harga']" :meta="$p['meta']"
                                    :image="$p['gambar']" :product-id="$p['id']"
                                    :available="$p['tersedia']" />
                </div>
            @empty
                <div class="col-12">
                    <x-empty-state icon="bi-search" title="Menu tidak ditemukan"
                                   text="Coba kata kunci atau kategori lain." />
                </div>
            @endforelse
        </div>
    </div>

    {{-- ===== KOLOM KANAN: keranjang, kupon, kantin favorit ===== --}}
    <div class="col-lg-4">
        <x-cart-panel :items="$keranjang" :checkout-url="url('/checkout')" />

        <x-side-card title="Kupon Spesial!" icon="bi-gift" more="#" class="mt-3">
            <div class="coupon-ipk"></div>
        </x-side-card>

        <x-side-card title="Kantin Favorit!" icon="bi-star-fill" :more="url('/kantin')" class="mt-3">
            @foreach ($kantinFavorit as $k)
                <x-mini-item :name="$k['nama']" :sub="$k['sub']" :rating="$k['rating']" :image="$k['gambar']" />
            @endforeach
        </x-side-card>
    </div>

</div>
@endsection