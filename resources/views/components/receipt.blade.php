@props(['order'])

@php
    $kunci   = strtolower(trim((string) ($order['status'] ?? '')));
    $stempel = [
        'lunas'    => ['LUNAS', 'success'],
        'menunggu' => ['BELUM DIBAYAR', 'pending'],
        'gagal'    => ['GAGAL', 'danger'],
    ][$kunci] ?? null;
    $uang = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
@endphp

<article {{ $attributes->class('receipt-ipk') }}>
    <header class="receipt-ipk__head">
        <p class="receipt-ipk__brand">IPK &bull; Info Perut Kenyang</p>
        <h1 class="receipt-ipk__title">Struk Pembayaran</h1>
        <p class="receipt-ipk__kantin">{{ $order['kantin'] }}</p>
    </header>

    <section class="receipt-ipk__section">
        <div class="receipt-ipk__row"><span>Kode pesanan</span><span>{{ $order['kode'] }}</span></div>
        <div class="receipt-ipk__row"><span>Tanggal</span><span>{{ $order['tanggal'] }}</span></div>
        <div class="receipt-ipk__row"><span>Metode</span><span>{{ $order['metode'] }}</span></div>
    </section>

    <section class="receipt-ipk__section">
        @foreach ($order['items'] as $i)
            <div class="receipt-ipk__row">
                <span>{{ $i['qty'] }}x {{ $i['nama'] }}</span>
                <span>{{ $uang($i['harga'] * $i['qty']) }}</span>
            </div>
        @endforeach
    </section>

    <section class="receipt-ipk__section">
        <div class="receipt-ipk__row"><span>Biaya layanan</span><span>{{ $uang($order['biaya']) }}</span></div>
        <div class="receipt-ipk__row receipt-ipk__row--total"><span>Total</span><span>{{ $uang($order['total']) }}</span></div>

        {{-- Khusus tunai: uang diterima dan kembalian (diisi BE, opsional) --}}
        @isset($order['bayar'])
            <div class="receipt-ipk__row"><span>Dibayar</span><span>{{ $uang($order['bayar']) }}</span></div>
            <div class="receipt-ipk__row"><span>Kembalian</span><span>{{ $uang($order['bayar'] - $order['total']) }}</span></div>
        @endisset
    </section>

    {{-- Cap status: hanya tampil kalau statusnya dikenal --}}
    @if ($stempel)
        <span class="receipt-ipk__stamp receipt-ipk__stamp--{{ $stempel[1] }}">{{ $stempel[0] }}</span>
    @endif

    <p class="receipt-ipk__foot">Terima kasih sudah memesan di IPK!</p>
</article>