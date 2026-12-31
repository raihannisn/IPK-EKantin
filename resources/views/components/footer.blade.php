@props([
    'menu'   => [
        ['Beranda',         '/'],
        ['Kantin',          '/kantin'],
        ['Pesanan',         '/pesanan'],
        ['Riwayat Pesanan', '/riwayat'],
    ],
    'bantuan' => [
        ['Cara Memesan',         '#'],
        ['Syarat dan Ketentuan', '#'],
        ['Hubungi Kami',         '#'],
    ],
])

<footer {{ $attributes->class(['footer-ipk']) }}>
    <div class="footer-ipk__inner">
        <div class="footer-ipk__brand">
            <img src="{{ asset('assets/logos/logo-ipk.png') }}" alt="IPK">
            <p>Info Perut Kenyang Kamu! Pesan makanan kantin kampus dengan mudah.</p>
        </div>

        <div>
            <h6 class="footer-ipk__title">Menu</h6>
            <ul class="footer-ipk__list">
                @foreach ($menu as [$label, $url])
                    <li><a href="{{ url($url) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h6 class="footer-ipk__title">Bantuan</h6>
            <ul class="footer-ipk__list">
                @foreach ($bantuan as [$label, $url])
                    <li><a href="{{ $url === '#' ? '#' : url($url) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="footer-ipk__bottom">
        <span>&copy; {{ date('Y') }} IPK &middot; Info Perut Kenyang</span>
        <span>E-Kantin Kampus</span>
    </div>
</footer>