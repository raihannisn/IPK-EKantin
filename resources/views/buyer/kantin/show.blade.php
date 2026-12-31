@extends('layouts.buyer')

@section('title', 'Menu Kantin')
@section('nav_active', 'kantin')
@section('nav_cart', '1')

@section('buyer')
@php
    // ===== DATA CONTOH. Otomatis diabaikan kalau BE mengirim variabelnya =====
    $kantin = $kantin ?? [
        'id' => 1, 'nama' => 'Kedai Bu Inah', 'rating' => 4.8, 'gambar' => null,
        'jam' => 'Buka 07.00 - 16.00', 'whatsapp' => '6281234567890',
    ];

    $menu = $menu ?? new \Illuminate\Pagination\LengthAwarePaginator(
        [
            ['id' => 1, 'nama' => 'Nasi Goreng Ayam', 'harga' => 18000, 'meta' => ['Makanan'], 'gambar' => null, 'tersedia' => true],
            ['id' => 2, 'nama' => 'Es Teh Manis',     'harga' => 5000,  'meta' => ['Minuman'], 'gambar' => null, 'tersedia' => true],
            ['id' => 3, 'nama' => 'Ayam Geprek',      'harga' => 16000, 'meta' => ['Makanan'], 'gambar' => null, 'tersedia' => true],
            ['id' => 4, 'nama' => 'Mie Goreng',       'harga' => 14000, 'meta' => ['Makanan'], 'gambar' => null, 'tersedia' => true],
            ['id' => 5, 'nama' => 'Jus Alpukat',      'harga' => 12000, 'meta' => ['Minuman'], 'gambar' => null, 'tersedia' => true],
            ['id' => 6, 'nama' => 'Pisang Goreng',    'harga' => 8000,  'meta' => ['Camilan'], 'gambar' => null, 'tersedia' => false],
        ],
        18, 6, 1, ['path' => url()->current()]
    );

    $keranjang = $keranjang ?? [
        ['nama' => 'Nasi Goreng Ayam', 'kantin' => 'Kedai Bu Inah', 'harga' => 18000, 'qty' => 1, 'gambar' => null],
        ['nama' => 'Es Teh Manis',     'kantin' => 'Kedai Bu Inah', 'harga' => 5000,  'qty' => 2, 'gambar' => null],
    ];
@endphp

{{-- ===== HEADER KANTIN ===== --}}
<section class="kantin-head">
    <div class="kantin-head__media">
        @if ($kantin['gambar'])<img src="{{ asset($kantin['gambar']) }}" alt="{{ $kantin['nama'] }}">@endif
    </div>

    <div class="kantin-head__body">
        <h1 class="kantin-head__name">{{ $kantin['nama'] }}</h1>
        <div class="kantin-head__rating">
            <i class="bi bi-star-fill"></i> {{ number_format($kantin['rating'], 1) }}
            <x-badge class="ms-2">{{ $kantin['jam'] }}</x-badge>
        </div>

        <div class="kantin-head__actions">
            <x-button variant="outline" size="sm" href="#">
                <i class="bi bi-star me-1"></i> Berikan Penilaian
            </x-button>
            <x-button variant="whatsapp" size="sm"
                      :href="'https://wa.me/' . $kantin['whatsapp']" target="_blank" rel="noopener">
                <i class="bi bi-whatsapp me-1"></i> Hubungi Toko
            </x-button>
        </div>
    </div>
</section>

{{-- ===== DAFTAR MENU (3 kolom) ===== --}}
<div class="row g-4">
    @forelse ($menu as $p)
        <div class="col-12 col-md-6 col-xl-4">
            <x-product-card :name="$p['nama']" :price="$p['harga']" :meta="$p['meta']"
                            :image="$p['gambar']" :product-id="$p['id']"
                            :available="$p['tersedia']" />
        </div>
    @empty
        <div class="col-12">
            <x-empty-state icon="bi-egg-fried" title="Menu belum tersedia"
                           text="Kantin ini belum menambahkan menu." />
        </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center">
    <x-pagination :paginator="$menu" />
</div>

{{-- ===== TOMBOL KERANJANG MELAYANG + POPUP ===== --}}
<button type="button" class="cart-fab" data-bs-toggle="modal" data-bs-target="#modalKeranjang"
        aria-label="Buka keranjang">
    <i class="bi bi-cart2"></i>
    <span class="cart-fab__badge" data-cart-badge>{{ collect($keranjang)->sum('qty') }}</span>
</button>

<x-modal id="modalKeranjang" title="Pesanan Kamu">
    <x-cart-panel :items="$keranjang" :checkout-url="url('/checkout')" bare />
</x-modal>
@endsection