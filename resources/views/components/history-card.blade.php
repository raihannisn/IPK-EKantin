@props(['order'])

@php
    $labelMap = [
        'waiting_payment' => 'Menunggu Bayar',
        'confirmed'       => 'Dikonfirmasi',
        'processing'      => 'Sedang Dimasak',
        'ready'           => 'Siap Diambil',
        'completed'       => 'Selesai',
        'cancelled'       => 'Dibatalkan',
    ];
    $varianMap = [
        'waiting_payment' => 'pending',
        'confirmed'       => 'process',
        'processing'      => 'process',
        'ready'           => 'success',
        'completed'       => 'success',
        'cancelled'       => 'danger',
    ];

    $status  = $order['status'] ?? '';
    $label   = $labelMap[$status] ?? '-';
    $varian  = $varianMap[$status] ?? 'neutral';
    $ringkas = collect($order['items'] ?? [])->map(fn ($i) => $i['qty'] . 'x ' . $i['nama'])->implode(', ');
    $perluBayar = $status === 'waiting_payment' && ($order['payment_status'] ?? 'pending') === 'pending';
    $imgUrl = ! empty($order['gambar'])
        ? (\Illuminate\Support\Str::startsWith($order['gambar'], ['http://', 'https://']) ? $order['gambar'] : asset($order['gambar']))
        : null;
@endphp

<article class="history-card">
    <div class="thumb-ipk history-card__thumb">
        @if ($imgUrl)<img src="{{ $imgUrl }}" alt="{{ $order['kode'] }}" loading="lazy">@endif
    </div>

    <div class="history-card__body">
        <div class="history-card__top">
            <h3 class="history-card__name">{{ $order['kode'] }}</h3>
            <x-badge :variant="$varian">{{ $label }}</x-badge>
        </div>
        <p class="history-card__meta">
            {{ $order['tanggal'] }}
            @if (! empty($order['payment_method']))
                &bull; {{ strtoupper($order['payment_method'] === 'cash' ? 'Tunai' : $order['payment_method']) }}
            @endif
        </p>
        <p class="history-card__items">{{ $ringkas }}</p>
        <strong class="history-card__total">Rp{{ number_format($order['total'], 0, ',', '.') }}</strong>
    </div>

    <div class="history-card__actions">
        @if ($perluBayar)
            <x-button variant="gradient" size="sm" :href="$order['detail_url']">Bayar Sekarang</x-button>
            <x-button variant="outline" size="sm" :href="$order['status_url'] ?? $order['detail_url']">Status Pesanan</x-button>
        @else
            <x-button variant="outline" size="sm" :href="$order['status_url'] ?? $order['detail_url']">Lihat Detail</x-button>
        @endif

        @if (! empty($order['struk_url']))
            <a href="{{ $order['struk_url'] }}" class="link-ipk text-center">Lihat struk</a>
        @endif
    </div>
</article>