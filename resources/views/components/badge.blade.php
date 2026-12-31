@props(['variant' => 'neutral'])   {{-- neutral | pending | process | success | danger --}}

<span {{ $attributes->class(['badge-ipk', 'badge-ipk--' . $variant]) }}>{{ $slot }}</span>