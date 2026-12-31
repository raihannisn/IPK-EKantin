@props([
    'name',
    'type'        => 'text',
    'icon'        => null,    {{-- nama ikon Bootstrap Icons, contoh: bi-person --}}
    'placeholder' => '',
    'help'        => null,    {{-- teks bantuan di bawah input --}}
    'value'       => null,
])

@php
    $isPassword = $type === 'password';
    $id = $attributes->get('id', $name);
@endphp

<div class="field-ipk">
    <div class="field-ipk__box @error($name) is-invalid @enderror">
        @if ($icon)
            <i class="bi {{ $icon }} field-ipk__icon"></i>
        @endif

        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $id }}"
            value="{{ $isPassword ? '' : old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->except('id')->merge(['class' => 'field-ipk__input']) }}>

        @if ($isPassword)
            <button type="button" class="field-ipk__toggle" data-toggle-password="{{ $id }}">Lihat</button>
        @endif
    </div>

    @error($name)
        <div class="field-ipk__error">{{ $message }}</div>
    @else
        @if ($help)
            <div class="field-ipk__help">{{ $help }}</div>
        @endif
    @enderror
</div>