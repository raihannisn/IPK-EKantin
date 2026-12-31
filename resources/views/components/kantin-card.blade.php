@props(['name', 'meta' => [], 'image' => null, 'href' => '#'])

<article class="kantin-card">
    <div class="kantin-card__media">
        @if ($image)<img src="{{ asset($image) }}" alt="{{ $name }}" loading="lazy">@endif
    </div>

    <div class="kantin-card__body">
        <h3 class="kantin-card__name">{{ $name }}</h3>

        @if (count($meta))
            <div class="kantin-card__meta">
                @foreach ($meta as $m)<x-badge>{{ $m }}</x-badge>@endforeach
            </div>
        @endif

        <x-button :href="$href" size="sm" class="kantin-card__action">Lihat menu</x-button>
    </div>
</article>