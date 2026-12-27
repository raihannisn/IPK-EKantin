@props(['name', 'sub' => null, 'rating' => null, 'image' => null, 'href' => '#'])

<a href="{{ $href }}" class="mini-item">
    <div class="thumb-ipk">
        @if ($image)<img src="{{ asset($image) }}" alt="{{ $name }}" loading="lazy">@endif
    </div>
    <div class="mini-item__body">
        <strong>{{ $name }}</strong>
        @if ($sub)<small>{{ $sub }}</small>@endif
    </div>
    @if ($rating !== null)
        <span class="mini-item__rating"><i class="bi bi-star-fill"></i> {{ number_format($rating, 1) }}</span>
    @endif
</a>