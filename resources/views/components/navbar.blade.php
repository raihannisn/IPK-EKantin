@props(['active' => null, 'minimal' => false, 'cart' => false])

@php
    $menu = [
        'beranda' => ['Beranda', '/'],
        'kantin'  => ['Kantin', '/kantin'],
        'pesanan' => ['Pesanan', '/pesanan'],
        'riwayat' => ['Riwayat Pesanan', '/riwayat'],
    ];
@endphp

<nav class="navbar-ipk">
    <div class="navbar-ipk__inner">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="navbar-ipk__brand">
            <img src="{{ asset('assets/logos/logo-ipk.png') }}" alt="IPK" class="navbar-ipk__logo">
            <span class="navbar-ipk__tagline">Info Perut<br>Kenyang Kamu!</span>
        </a>

        {{-- Menu tengah (disembunyikan di versi minimal dan di layar kecil) --}}
        @unless ($minimal)
            <ul class="navbar-ipk__menu d-none d-lg-flex">
                @foreach ($menu as $key => [$label, $url])
                    <li>
                        <a href="{{ url($url) }}" class="{{ $active === $key ? 'is-active' : '' }}">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endunless

        {{-- Kanan: keranjang, hamburger, login --}}
        <div class="navbar-ipk__actions">
            @if ($cart && ! $minimal)
                <a href="{{ url('/keranjang') }}" class="navbar-ipk__icon" aria-label="Keranjang">
                    <i class="bi bi-cart2"></i>
                </a>
            @endif

            <button type="button" class="navbar-ipk__icon"
                    data-bs-toggle="offcanvas" data-bs-target="#menuSamping" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>

            @unless ($minimal)
                <a href="{{ url('/login') }}" class="btn-ipk btn-ipk--gradient btn-ipk--sm d-none d-sm-inline-flex">
                    LOGIN
                </a>
            @endunless
        </div>
    </div>
</nav>

{{-- Panel samping yang terbuka saat hamburger diklik --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="menuSamping">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title fw-bold">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-3">
        @foreach ($menu as $key => [$label, $url])
            <a href="{{ url($url) }}"
               class="text-decoration-none {{ $active === $key ? 'fw-bold text-dark' : 'text-secondary' }}">
                {{ $label }}
            </a>
        @endforeach
        <a href="{{ url('/login') }}" class="btn-ipk btn-ipk--gradient mt-2">LOGIN</a>
    </div>
</div>