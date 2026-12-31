@props(['active' => false, 'href' => '#'])

<a href="{{ $href }}" {{ $attributes->class(['chip-ipk', 'is-active' => $active]) }}>{{ $slot }}</a>