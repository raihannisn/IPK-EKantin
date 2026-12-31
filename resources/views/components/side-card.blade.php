@props(['title', 'icon' => null, 'more' => null])

<section {{ $attributes->class('card-ipk') }}>
    <header class="card-ipk__head">
        <h2 class="card-ipk__title">
            @if ($icon)<i class="bi {{ $icon }}"></i>@endif
            {{ $title }}
        </h2>
        @if ($more)
            <a href="{{ $more }}" class="card-ipk__more">Lihat semua...</a>
        @endif
    </header>

    {{ $slot }}
</section>