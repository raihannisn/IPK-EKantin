@props(['variant' => 'success', 'title', 'text' => null, 'meta' => null])

<section {{ $attributes->class(['result-card', 'result-card--' . $variant]) }}>
    <div class="result-card__icon">
        <i class="bi {{ $variant === 'success' ? 'bi-check-lg' : 'bi-x-lg' }}"></i>
    </div>

    <h1 class="result-card__title">{{ $title }}</h1>
    @if ($text)<p class="result-card__text">{{ $text }}</p>@endif
    @if ($meta)<p class="result-card__meta">{{ $meta }}</p>@endif

    <div class="result-card__actions">{{ $slot }}</div>
</section>