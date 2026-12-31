@extends('layouts.buyer')

@section('title', 'Beranda')
@section('nav_active', 'beranda')

@section('buyer')
@php
    // ===== DATA CONTOH. Kalau BE sudah mengirim variabelnya dari Controller, bagian ini otomatis diabaikan =====
    $banner   = $banner ?? null;     // path gambar banner promo, contoh: assets/images/banner.jpg
    $kategori = $kategori ?? ['Semua', 'Makanan', 'Minuman', 'Camilan', 'Lainnya'];

    $produk = $produk ?? (new \Illuminate\Pagination\LengthAwarePaginator(
        [
            ['id' => 1, 'nama' => 'Nasi Goreng Ayam', 'harga' => 18000, 'meta' => ['Makanan', 'Kedai Bu Inah'],   'gambar' => null, 'tersedia' => true],
            ['id' => 2, 'nama' => 'Es Teh Manis',     'harga' => 5000,  'meta' => ['Minuman', 'Kedai Bu Inah'],   'gambar' => null, 'tersedia' => true],
            ['id' => 3, 'nama' => 'Mie Ayam Bakso',   'harga' => 15000, 'meta' => ['Makanan', 'Kantin Pak Budi'], 'gambar' => null, 'tersedia' => true],
            ['id' => 4, 'nama' => 'Pisang Goreng',    'harga' => 8000,  'meta' => ['Camilan', 'Kantin Pak Budi'], 'gambar' => null, 'tersedia' => false],
        ],
        12, 4, 1, ['path' => url()->current()]
    ))->appends(request()->query());

    $keranjang = $keranjang ?? [
        ['id' => 1, 'nama' => 'Nasi Goreng Ayam', 'kantin' => 'Kedai Bu Inah', 'harga' => 18000, 'qty' => 1, 'gambar' => null],
        ['id' => 2, 'nama' => 'Es Teh Manis',     'kantin' => 'Kedai Bu Inah', 'harga' => 5000,  'qty' => 2, 'gambar' => null],
    ];

    $kantinFavorit = $kantinFavorit ?? [
        ['nama' => 'Kedai Bu Inah',    'sub' => 'Kantin A • Buka', 'rating' => 4.8, 'gambar' => null],
        ['nama' => 'Kantin Pak Budi',  'sub' => 'Kantin B • Buka', 'rating' => 4.5, 'gambar' => null],
    ];

    $urutan = ['terbaru' => 'Terbaru', 'termurah' => 'Harga termurah', 'termahal' => 'Harga termahal', 'nama' => 'Nama A-Z'];
@endphp

<div class="row g-4">

    {{-- ===== KOLOM KIRI: pencarian, banner, daftar menu ===== --}}
    <div class="col-lg-8">
        <x-search-bar />

        <div class="hero-ipk mt-3" @if ($banner) style="background-image: url('{{ asset($banner) }}')" @endif>
            <div class="chip-list">
                @foreach ($kategori as $k)
                    <x-chip :active="request('kategori', 'Semua') === $k"
                            :href="request()->fullUrlWithQuery(['kategori' => $k, 'page' => null])">{{ $k }}</x-chip>
                @endforeach
            </div>
        </div>

        {{-- ===== JUDUL: REKOMENDASI MENU ===== --}}
        <div class="section-head">
            <h2 class="section-head__title">Menu Populer!</h2>
            <a href="{{ url('/kantin') }}" class="link-ipk">Lihat semua...</a>
        </div>

        {{-- ===== URUTKAN ===== --}}
        <div class="toolbar-ipk mb-3">
            <form method="GET" action="{{ url('/') }}" class="toolbar-ipk__sort">
                {{-- bawa pencarian dan kategori yang sedang aktif --}}
                @foreach (['q', 'kategori'] as $kunci)
                    @if (request($kunci))
                        <input type="hidden" name="{{ $kunci }}" value="{{ request($kunci) }}">
                    @endif
                @endforeach

                <label for="urutan">Urutkan</label>
                <select id="urutan" name="urutan" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach ($urutan as $nilai => $nama)
                        <option value="{{ $nilai }}" @selected(request('urutan', 'terbaru') === $nilai)>{{ $nama }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="btn-ipk btn-ipk--outline btn-ipk--sm">Terapkan</button></noscript>
            </form>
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

        {{-- ===== NOMOR HALAMAN (hanya kalau datanya berhalaman) ===== --}}
        @if ($produk instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $produk->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                <x-pagination :paginator="$produk" />
            </div>
        @endif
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