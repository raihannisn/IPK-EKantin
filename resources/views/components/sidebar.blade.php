@props([
    'menu'   => [],          // daftar menu, lihat contoh di bawah
    'active' => null,        // key menu yang sedang aktif
    'title'  => 'Dashboard', // nama role: Kasir / Dapur / Admin
    'id'     => 'sidebar',   // id panel (dipakai tombol pembuka)
])

<aside {{ $attributes->class(['sidebar-ipk', 'offcanvas-lg', 'offcanvas-start']) }} tabindex="-1" id="{{ $id }}">
    <div class="sidebar-ipk__head">
        <a href="{{ url('/') }}" class="sidebar-ipk__brand">
            <img src="{{ asset('assets/logos/logo-ipk.png') }}" alt="IPK">
            <span>{{ $title }}</span>
        </a>
        <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas"
                data-bs-target="#{{ $id }}" aria-label="Tutup"></button>
    </div>

    <nav class="sidebar-ipk__nav">
        @foreach ($menu as $item)
            @if (isset($item['heading']))
                <p class="sidebar-ipk__label">{{ $item['heading'] }}</p>
            @else
                <a href="{{ url($item['url'] ?? '#') }}"
                   class="sidebar-ipk__link {{ $active !== null && $active === ($item['key'] ?? null) ? 'is-active' : '' }}">
                    <i class="bi {{ $item['icon'] ?? 'bi-circle' }}"></i>
                    <span>{{ $item['label'] }}</span>
                    @if (! empty($item['badge']))
                        <span class="sidebar-ipk__badge">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endif
        @endforeach
    </nav>

    <div class="sidebar-ipk__foot">
        <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button type="submit" class="sidebar-ipk__logout">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
</aside>