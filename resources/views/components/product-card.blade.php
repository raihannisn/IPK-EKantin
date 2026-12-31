@props([
    'name',
    'price',
    'image'     => null,    {{-- path dari folder public, contoh: assets/images/nasi.jpg --}}
    'meta'      => [],      {{-- contoh: ['Makanan', 'Kedai Bu Inah'] --}}
    'productId' => null,
    'available' => true,
    'href'      => null,    {{-- tautan ke detail menu; kalau kosong dibuat otomatis dari productId --}}
])

@php
    $tautan = $href ?? ($productId ? route('catalog.products.show', $productId) : null);
    $imageUrl = $image
        ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : asset($image))
        : null;
@endphp

<article class="product-ipk {{ $available ? '' : 'is-sold-out' }}">
    <div class="product-ipk__media">
        @if ($image)
            <img src="{{ $imageUrl }}" alt="{{ $name }}" loading="lazy">
        @endif
    </div>

    <div class="product-ipk__body">
        <div>
            <h3 class="product-ipk__name">
                @if ($tautan)
                    <a href="{{ $tautan }}" class="product-ipk__link">{{ $name }}</a>
                @else
                    {{ $name }}
                @endif
            </h3>
            @if (count($meta))
                <p class="product-ipk__meta">
                    @foreach ($meta as $m)<span>{{ $m }}</span>@endforeach
                </p>
            @endif
        </div>

        <div class="product-ipk__buy">
            <button type="button" class="product-ipk__add"
                    data-add-to-cart="{{ $productId }}"
                    aria-label="Tambah {{ $name }} ke keranjang"
                    @disabled(! $available)>
                <i class="bi bi-plus-circle"></i>
            </button>
            <span class="product-ipk__price">Rp{{ number_format($price, 0, ',', '.') }}</span>
        </div>
    </div>
</article>