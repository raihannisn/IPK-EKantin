@props(['active' => null, 'minimal' => false, 'cart' => false, 'user' => null])

@php
    $menu = [
        'beranda' => ['Beranda', '/'],
        'kantin'  => ['Kantin', '/kantin'],
        'pesanan' => ['Pesanan', '/pesanan'],
        'riwayat' => ['Riwayat Pesanan', '/riwayat'],
    ];

    // Data akun: dari variabel $user (jika BE mengirimnya) atau dari sesi login Laravel (hanya dibaca).
    // Untuk preview lokal, tambahkan ?demo=login di alamat halaman untuk melihat tampilan setelah login.
    $akun = $user;
    if (! $akun && auth()->check()) {
        $pengguna = auth()->user();
        $akun = [
            'nama'   => $pengguna->name ?? 'Pengguna',
            'peran'  => is_string($pengguna->role ?? null) ? ucfirst($pengguna->role) : null,
            'kantin' => null,
            'foto'   => null,
        ];
    }
    if (! $akun && app()->environment('local') && request('demo') === 'login') {
        $akun = ['nama' => 'Nama 1', 'peran' => 'Pembeli', 'kantin' => 'Kantin 1', 'foto' => null, 'keranjang' => 2, 'kupon' => 2];
    }
    $inisial = $akun ? mb_strtoupper(mb_substr($akun['nama'], 0, 1)) : null;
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

        {{-- Kanan: keranjang, hamburger, login / akun --}}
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
                @if ($akun)
                    <button type="button" class="navbar-user"
                            data-bs-toggle="offcanvas" data-bs-target="#menuSamping"
                            aria-label="Akun {{ $akun['nama'] }}">
                        <span class="navbar-user__text">
                            <span class="navbar-user__name">{{ $akun['nama'] }}</span>
                            @if (! empty($akun['peran']))<span class="navbar-user__sub">{{ $akun['peran'] }}</span>@endif
                        </span>
                        <span class="avatar-ipk">
                            @if (! empty($akun['foto']))
                                <img src="{{ asset($akun['foto']) }}" alt="">
                            @else
                                {{ $inisial }}
                            @endif
                        </span>
                    </button>
                @else
                    <a href="{{ url('/login') }}" class="btn-ipk btn-ipk--gradient btn-ipk--sm d-none d-sm-inline-flex">
                        LOGIN
                    </a>
                @endif
            @endunless
        </div>
    </div>
</nav>

{{-- Panel samping yang terbuka saat hamburger diklik --}}
@if ($akun && ! $minimal)
    {{-- ===== SETELAH LOGIN ===== --}}
    <div class="offcanvas offcanvas-end drawer-ipk" tabindex="-1" id="menuSamping">
        <button type="button" class="btn-close drawer-ipk__close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>

        <div class="drawer-ipk__profile">
            <span class="avatar-ipk avatar-ipk--lg">
                @if (! empty($akun['foto']))
                    <img src="{{ asset($akun['foto']) }}" alt="">
                @else
                    {{ $inisial }}
                @endif
            </span>
            <h5 class="drawer-ipk__name">{{ $akun['nama'] }}</h5>
            @if (! empty($akun['peran']))<span class="drawer-ipk__sub">{{ $akun['peran'] }}</span>@endif
            @if (! empty($akun['kantin']))<span class="drawer-ipk__pill">{{ $akun['kantin'] }}</span>@endif
        </div>

        <nav class="drawer-ipk__nav">
            <a href="{{ url('/') }}" class="drawer-ipk__link {{ $active === 'beranda' ? 'is-active' : '' }}">
                Beranda <i class="bi bi-chevron-right"></i>
            </a>
            <a href="{{ url('/keranjang') }}" class="drawer-ipk__link {{ $active === 'keranjang' ? 'is-active' : '' }}">
                Keranjang
                @if (! empty($akun['keranjang']))<span class="drawer-ipk__badge">{{ $akun['keranjang'] }}</span>@endif
            </a>
            <a href="{{ url('/profil') }}" class="drawer-ipk__link {{ $active === 'profil' ? 'is-active' : '' }}">
                Profil Saya <i class="bi bi-chevron-right"></i>
            </a>

            <p class="drawer-ipk__label">Pesanan</p>
            <a href="{{ url('/pesanan') }}" class="drawer-ipk__link {{ $active === 'pesanan' ? 'is-active' : '' }}">
                Pesanan Saya <i class="bi bi-chevron-right"></i>
            </a>
            <a href="{{ url('/riwayat') }}" class="drawer-ipk__link {{ $active === 'riwayat' ? 'is-active' : '' }}">
                Riwayat Pesanan <i class="bi bi-chevron-right"></i>
            </a>
            <a href="{{ url('/kupon') }}" class="drawer-ipk__link {{ $active === 'kupon' ? 'is-active' : '' }}">
                Kupon Saya
                @if (! empty($akun['kupon']))<span class="drawer-ipk__badge">{{ $akun['kupon'] }}</span>@endif
            </a>
        </nav>

        <div class="drawer-ipk__foot">
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="drawer-ipk__logout">Keluar</button>
            </form>
            <span class="drawer-ipk__copy">IPK &middot; Info Perut Kenyang &middot; v1.0</span>
        </div>
    </div>
@else
    {{-- ===== BELUM LOGIN ===== --}}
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
@endif