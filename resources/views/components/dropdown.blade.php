@props([
    'label'   => null,                       // teks tombol (variant button) atau label aksesibilitas
    'icon'    => 'bi-three-dots-vertical',   // ikon (variant icon)
    'align'   => 'end',                      // end = menu rata kanan, start = rata kiri
    'variant' => 'icon',                     // icon | button
])

<div {{ $attributes->class(['dropdown', 'dropdown-ipk']) }}>
    @if ($variant === 'button')
        <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm"
                data-bs-toggle="dropdown" aria-expanded="false">
            {{ $label ?? 'Pilih' }} <i class="bi bi-chevron-down ms-1"></i>
        </button>
    @else
        <button type="button" class="dropdown-ipk__icon"
                data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ $label ?? 'Aksi' }}">
            <i class="bi {{ $icon }}"></i>
        </button>
    @endif

    <ul class="dropdown-menu dropdown-menu-{{ $align }}">
        {{ $slot }}
    </ul>
</div>
