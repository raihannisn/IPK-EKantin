@props(['title', 'text' => null, 'icon' => 'bi-inbox'])

<div {{ $attributes->class('empty-ipk') }}>
    <i class="bi {{ $icon }} empty-ipk__icon"></i>
    <h3 class="empty-ipk__title">{{ $title }}</h3>
    @if ($text)
        <p class="empty-ipk__text">{{ $text }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-3">{{ $slot }}</div>
    @endif
</div>