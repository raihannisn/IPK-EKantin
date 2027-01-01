@props(['code' => null, 'items' => [], 'total' => 0, 'fee' => 0, 'discount' => 0])

<section {{ $attributes->class('detail-ipk') }}>
    <h2 class="detail-ipk__title">Detail pesanan</h2>

    @if ($code)
        <div class="detail-ipk__row"><span>Kode pesanan</span><span>{{ $code }}</span></div>
    @endif

    @foreach ($items as $i)
        <div class="detail-ipk__row">
            <span>{{ $i['qty'] }}x {{ $i['nama'] }}</span>
            <span>Rp{{ number_format($i['harga'] * $i['qty'], 0, ',', '.') }}</span>
        </div>
    @endforeach

    @if ($discount > 0)
        <div class="detail-ipk__row">
            <span>Diskon promo</span>
            <span class="text-success">-Rp{{ number_format($discount, 0, ',', '.') }}</span>
        </div>
    @endif

    @if ($fee > 0)
        <div class="detail-ipk__row"><span>Biaya layanan</span><span>Rp{{ number_format($fee, 0, ',', '.') }}</span></div>
    @endif

    <div class="detail-ipk__row detail-ipk__row--total">
        <span>Total</span><span>Rp{{ number_format($total, 0, ',', '.') }}</span>
    </div>
</section>