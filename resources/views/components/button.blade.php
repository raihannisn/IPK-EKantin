@props([
    'variant' => 'primary',   {{-- primary | gradient | outline | danger | danger-dark | whatsapp --}}
    'size'    => null,        {{-- sm | lg --}}
    'href'    => null,        {{-- kalau diisi, jadi tautan <a> --}}
    'type'    => 'button',
    'block'   => false,       {{-- true = selebar kontainer --}}
])

@php
    $class = 'btn-ipk btn-ipk--' . $variant
           . ($size ? ' btn-ipk--' . $size : '')
           . ($block ? ' w-100' : '');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</button>
@endif