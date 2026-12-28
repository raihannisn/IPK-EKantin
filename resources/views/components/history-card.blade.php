@props(['order'])

@php
    $label  = ['menunggu' => 'Menunggu Konfirmasi', 'proses' => 'Dalam Proses', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'][$order['status']] ?? '-';
    $varian = ['menunggu' => 'pending', 'proses' => 'process', 'selesai' => 'success', 'dibatalkan' => 'danger'][$order['status']] ?? 'neutral';
    $ringkas = collect($order['items'])->map(fn ($i) => $i['qty'] . 'x ' . $i['nama'])->implode(', ');
    $selesai = $order['status'] === 'selesai';
    $bisaUlang = in_array($order['status'], ['selesai', 'dibatalkan'], true);
@endphp

<article class="history-card">
    <div class="thumb-ipk history-card__thumb">
        @if (! empty($order['gambar']))<img src="{{ asset($order['gambar']) }}" alt="{{ $order['kantin'] }}" loading="lazy">@endif
    </div>

    <div class="history-card__body">
        <div class="history-card__top">
            <h3 class="history-card__name">{{ $order['kantin'] }}</h3>
            <x-badge :variant="$varian">{{ $label }}</x-badge>
        </div>
        <p class="history-card__meta">{{ $order['kode'] }} &bull; {{ $order['tanggal'] }}</p>
        <p class="history-card__items">{{ $ringkas }}</p>
        <strong class="history-card__total">Rp{{ number_format($order['total'], 0, ',', '.') }}</strong>
    </div>

    <div class="history-card__actions">
        <x-button variant="outline" size="sm" :href="url('/kantin/' . $order['kantin_id'])">Cek Kantin</x-button>

        @if ($bisaUlang)
            <form method="POST" action="{{ url('/pesanan/' . $order['id'] . '/beli-lagi') }}">
                @csrf
                <button type="submit" class="btn-ipk btn-ipk--gradient btn-ipk--sm">Beli Lagi</button>
            </form>
        @endif

        @if ($selesai && empty($order['sudah_dinilai']))
            <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm"
                    data-bs-toggle="modal" data-bs-target="#modalNilai"
                    data-rate-url="{{ url('/pesanan/' . $order['id'] . '/nilai') }}"
                    data-rate-name="{{ $order['kantin'] }}">
                <i class="bi bi-star me-1"></i> Berikan Penilaian
            </button>
        @endif

        {{-- Struk hanya tampil kalau BE menyediakan alamatnya (setelah pembayaran lunas) --}}
        @if (! empty($order['struk_url']))
            <a href="{{ $order['struk_url'] }}" class="link-ipk text-center">Lihat struk</a>
        @endif
    </div>
</article>