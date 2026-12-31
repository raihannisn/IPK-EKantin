@extends('layouts.buyer')

@section('title', $produk['nama'] ?? 'Detail Menu')
@section('nav_active', 'kantin')
@section('nav_cart', '1')

@push('scripts')
<script>
    document.addEventListener('qty:change', (e) => {
        const form = e.target.closest('[data-product-form]');
        if (!form) return;
        const qtyInput = form.querySelector('[name="quantity"]');
        if (qtyInput) qtyInput.value = e.detail.value;
    });
</script>
@endpush

@section('buyer')
@php
    $user = auth()->user();
    $isBuyer = $user && $user->role?->slug === 'pembeli';
    $imageUrl = ! empty($produk['gambar'])
        ? (\Illuminate\Support\Str::startsWith($produk['gambar'], ['http://', 'https://']) ? $produk['gambar'] : asset($produk['gambar']))
        : null;
@endphp

{{-- ===== JEJAK HALAMAN ===== --}}
<nav class="crumb-ipk" aria-label="Jejak halaman">
    <a href="{{ route('home') }}">Beranda</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('catalog.products.index', ['category_id' => $produk['category_id'] ?? null]) }}">{{ $produk['kategori'] }}</a>
    <i class="bi bi-chevron-right"></i>
    <span>{{ $produk['nama'] }}</span>
</nav>

<article class="detail-produk">
    <div class="detail-produk__media">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $produk['nama'] }}">
        @endif
    </div>

    <div>
        <h1 class="detail-produk__name">{{ $produk['nama'] }}</h1>
        <a class="link-ipk detail-produk__kantin" href="{{ route('catalog.products.index', ['category_id' => $produk['category_id'] ?? null]) }}">
            <i class="bi bi-tag me-1"></i>{{ $produk['kategori'] }}
        </a>

        <div class="detail-produk__meta">
            <x-badge variant="neutral">{{ $produk['kategori'] }}</x-badge>
            @if ($produk['tersedia'])
                <x-badge variant="success">Tersedia (Stok {{ $produk['stok'] }})</x-badge>
            @else
                <x-badge variant="danger">Habis</x-badge>
            @endif
        </div>

        <div class="detail-produk__price">Rp{{ number_format($produk['harga'], 0, ',', '.') }}</div>

        <p class="detail-produk__desc">{{ $produk['deskripsi'] ?: 'Belum ada deskripsi untuk menu ini.' }}</p>

        <div class="detail-produk__buy">
            @if (! $produk['tersedia'])
                <button type="button" class="btn-ipk btn-ipk--outline" disabled>Menu sedang tidak tersedia</button>
            @elseif (! $user)
                <x-button variant="gradient" :href="route('login')">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Memesan
                </x-button>
            @elseif (! $isBuyer)
                <button type="button" class="btn-ipk btn-ipk--outline" disabled>Khusus akun Pembeli</button>
            @else
                <form method="POST" action="{{ route('cart.items.store') }}" data-product-form data-loading>
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $produk['id'] }}">
                    <input type="hidden" name="quantity" value="1">

                    <x-qty-stepper :value="1" />
                    <button type="submit" class="btn-ipk btn-ipk--gradient">
                        <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                    </button>
                </form>
                @error('quantity')<div class="text-danger small w-100">{{ $message }}</div>@enderror
                @error('cart')<div class="text-danger small w-100">{{ $message }}</div>@enderror
            @endif

            <x-button variant="outline" :href="route('catalog.products.index')">Kembali ke menu</x-button>
        </div>
    </div>
</article>
@endsection