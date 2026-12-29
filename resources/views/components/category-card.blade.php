@props([
    'name',
    'icon'   => 'bi-grid',
    'count'  => null,
    'href'   => '#',
    'image'  => null,
    'active' => false,
])

<a href="{{ $href }}" {{ $attributes->class(['category-ipk', 'is-active' => $active]) }}>
    <span class="category-ipk__media">
        @if ($image)
            <img src="{{ asset($image) }}" alt="" loading="lazy">
        @else
            <i class="bi {{ $icon }}"></i>
        @endif
    </span>
    <span class="category-ipk__name">{{ $name }}</span>
    @if (! is_null($count))
        <small class="category-ipk__count">{{ $count }} menu</small>
    @endif
</a>