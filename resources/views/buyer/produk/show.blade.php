@extends('layouts.buyer')

@section('title', 'Detail Menu')
@section('nav_active', 'kantin')
@section('nav_cart', '1')

@push('scripts')
<script>
    // Jumlah di stepper (- 1 +) disalin ke kolom tersembunyi "jumlah" supaya ikut terkirim saat form disubmit.
    document.addEventListener('qty:change', (e) => {
        const form = e.target.closest('[data-product-form]');
        if (!form) return;
        form.querySelector('[name="jumlah"]').value = e.detail.value;
    });
</script>
@endpush

@section('buyer')
@php
    // ===== DATA CONTOH. Otomatis diabaikan kalau BE mengirim $produk =====
    $produk = $produk ?? [
        'id'        => 1,
        'nama'      => 'Nasi Goreng Ayam',
        'harga'     => 18000,
        'deskripsi' => 'Nasi goreng dengan potongan ayam, telur, dan sayuran segar. Disajikan hangat dengan kerupuk dan acar.',
        'gambar'    => null,
        'kategori'  => 'Makanan',
        'kantin_id' => 1,
        'kantin'    => 'Kedai Bu Inah',
        'rating'    => 4.8,
        'tersedia'  => true,
    ];
@endphp

{{-- ===== JEJAK HALAMAN ===== --}}
<nav class="crumb-ipk" aria-label="Jejak halaman">
    <a href="{{ url('/kantin') }}">Kantin</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ url('/kantin/' . $produk['kantin_id']) }}">{{ $produk['kantin'] }}</a>
    <i class="bi bi-chevron-right"></i>
    <span>{{ $produk['nama'] }}</span>
</nav>

<article class="detail-produk">
    <div class="detail-produk__media">
        @if ($produk['gambar'])
            <img src="{{ asset($produk['gambar']) }}" alt="{{ $produk['nama'] }}">
        @endif
    </div>

    <div>
        <h1 class="detail-produk__name">{{ $produk['nama'] }}</h1>
        <a class="link-ipk detail-produk__kantin" href="{{ url('/kantin/' . $produk['kantin_id']) }}">
            <i class="bi bi-shop me-1"></i>{{ $produk['kantin'] }}
        </a>

        <div class="detail-produk__meta">
            <x-badge variant="neutral">{{ $produk['kategori'] }}</x-badge>
            @if ($produk['tersedia'])
                <x-badge variant="success">Tersedia</x-badge>
            @else
                <x-badge variant="danger">Habis</x-badge>
            @endif
            @if (isset($produk['rating']))
                <span class="detail-produk__rating"><i class="bi bi-star-fill"></i> {{ number_format($produk['rating'], 1) }}</span>
            @endif
        </div>

        <div class="detail-produk__price">Rp{{ number_format($produk['harga'], 0, ',', '.') }}</div>

        <p class="detail-produk__desc">{{ $produk['deskripsi'] ?: 'Belum ada deskripsi untuk menu ini.' }}</p>

        <div class="detail-produk__buy">
            @if ($produk['tersedia'])
                <form method="POST" action="{{ url('/keranjang') }}" data-product-form data-loading>
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $produk['id'] }}">
                    <input type="hidden" name="jumlah" value="1">

                    <x-qty-stepper :value="1" />
                    <button type="submit" class="btn-ipk btn-ipk--gradient">
                        <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                    </button>
                </form>
                @error('jumlah')<div class="text-danger small w-100">{{ $message }}</div>@enderror
            @else
                <button type="button" class="btn-ipk btn-ipk--outline" disabled>Menu sedang tidak tersedia</button>
            @endif

            <x-button variant="outline" :href="url('/kantin/' . $produk['kantin_id'])">Kembali ke menu</x-button>
        </div>
    </div>
</article>
@endsection