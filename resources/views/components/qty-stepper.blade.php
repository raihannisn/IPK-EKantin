@props(['value' => 1])

<div {{ $attributes->class('qty-ipk') }}>
    <button type="button" class="qty-ipk__btn" data-qty-minus aria-label="Kurangi">&minus;</button>
    <span class="qty-ipk__value" data-qty-value>{{ $value }}</span>
    <button type="button" class="qty-ipk__btn" data-qty-plus aria-label="Tambah">+</button>
</div>