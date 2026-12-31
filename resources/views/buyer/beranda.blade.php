@extends('layouts.buyer')

@section('title', 'Beranda')
@section('nav_active', request()->routeIs('catalog.products.index') ? 'kantin' : 'beranda')

@section('buyer')
@php
    $banner      = $banner ?? null;
    $activeCatId = request()->filled('category_id') ? (int) request('category_id') : null;
    $urutan      = [
        'terbaru'  => 'Terbaru',
        'termurah' => 'Harga termurah',
        'termahal' => 'Harga termahal',
        'nama'     => 'Nama A-Z',
    ];
    $user        = auth()->user();
    $isBuyer     = ! $user || $user->role?->slug === 'pembeli';
    $checkoutUrl = $user ? route('cart.index') : route('login');
@endphp

<div class="row g-4"
     data-cart-add-url="{{ route('cart.items.store') }}"
     data-login-url="{{ route('login') }}">

    {{-- ===== KOLOM KIRI: pencarian, banner, daftar menu ===== --}}
    <div class="col-lg-8">
        <x-search-bar name="q" :action="url()->current()" />

        <div class="hero-ipk mt-3" @if ($banner) style="background-image: url('{{ asset($banner) }}')" @endif>
            <div class="chip-list">
                <x-chip :active="$activeCatId === null"
                        :href="request()->fullUrlWithQuery(['category_id' => null, 'page' => null])">
                    Semua
                </x-chip>
                @foreach ($categories as $cat)
                    <x-chip :active="$activeCatId === $cat->id"
                            :href="request()->fullUrlWithQuery(['category_id' => $cat->id, 'page' => null])">
                        {{ $cat->name }}
                    </x-chip>
                @endforeach
            </div>
        </div>

        {{-- ===== JUDUL: REKOMENDASI MENU ===== --}}
        <div class="section-head">
            <h2 class="section-head__title">Menu Populer!</h2>
            <a href="{{ route('catalog.products.index') }}" class="link-ipk">Lihat semua...</a>
        </div>

        {{-- ===== URUTKAN ===== --}}
        <div class="toolbar-ipk mb-3">
            <form method="GET" action="{{ url()->current() }}" class="toolbar-ipk__sort">
                @foreach (['q', 'search', 'category_id'] as $kunci)
                    @if (request()->filled($kunci))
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
                    <x-product-card :name="$p['nama']"
                                    :price="$p['harga']"
                                    :meta="$p['meta']"
                                    :image="$p['gambar']"
                                    :product-id="$p['id']"
                                    :available="$p['tersedia']" />
                </div>
            @empty
                <div class="col-12">
                    <x-empty-state icon="bi-search" title="Menu tidak ditemukan"
                                   text="Coba kata kunci atau kategori lain." />
                </div>
            @endforelse
        </div>

        {{-- ===== NOMOR HALAMAN ===== --}}
        @if ($produk instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $produk->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                <x-pagination :paginator="$produk" />
            </div>
        @endif
    </div>

    {{-- ===== KOLOM KANAN: keranjang & kategori ===== --}}
    <div class="col-lg-4">
        @if ($isBuyer)
            <x-cart-panel :items="$keranjang" :checkout-url="$checkoutUrl" />
        @else
            <section class="card-ipk">
                <h2 class="card-ipk__title mb-2"><i class="bi bi-speedometer2"></i> Mode {{ $user->role?->name }}</h2>
                <p class="text-muted small mb-3">Keranjang belanja hanya tersedia untuk akun Pembeli.</p>
                <x-button variant="gradient" :href="route($user->dashboardRoute())" block>Buka Dashboard</x-button>
            </section>
        @endif

        <x-side-card title="Kategori Menu" icon="bi-grid" :more="route('catalog.products.index')" class="mt-3">
            @forelse ($categories as $cat)
                <a href="{{ route('catalog.products.index', ['category_id' => $cat->id]) }}" class="text-decoration-none text-reset d-block">
                    <x-mini-item :name="$cat->name"
                                 :sub="($cat->products_count ?? 0) . ' menu tersedia'"
                                 :image="$cat->image ? (\Illuminate\Support\Str::startsWith($cat->image, ['http://', 'https://', 'assets/', 'storage/']) ? $cat->image : 'storage/' . ltrim($cat->image, '/')) : null" />
                </a>
            @empty
                <p class="text-muted small mb-0">Belum ada kategori aktif.</p>
            @endforelse
        </x-side-card>
    </div>

</div>
@endsection