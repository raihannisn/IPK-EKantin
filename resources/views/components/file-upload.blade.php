@props([
    'name',
    'label'   => 'Pilih foto',
    'hint'    => 'JPG atau PNG, maksimal 2 MB',
    'accept'  => 'image/png,image/jpeg',
    'maxMb'   => 2,
    'current' => null,     // path foto yang sudah ada (untuk halaman edit)
    'round'   => false,    // true = pratinjau bulat (foto profil)
])

<div {{ $attributes->class(['upload-ipk', 'upload-ipk--round' => $round]) }} data-upload data-max-mb="{{ $maxMb }}">
    <div class="upload-ipk__preview">
        <img src="{{ $current ? asset($current) : '' }}" alt="" data-upload-img @if (! $current) hidden @endif>
        <i class="bi bi-image" data-upload-placeholder @if ($current) hidden @endif></i>
    </div>

    <div class="upload-ipk__body">
        <label class="btn-ipk btn-ipk--outline btn-ipk--sm mb-0">
            <i class="bi bi-upload"></i> {{ $label }}
            <input type="file" name="{{ $name }}" accept="{{ $accept }}" class="visually-hidden" data-upload-input>
        </label>
        <small class="upload-ipk__hint" data-upload-hint data-hint-default="{{ $hint }}">{{ $hint }}</small>
        <small class="upload-ipk__error" data-upload-error hidden></small>
        @error($name)
            <small class="upload-ipk__error">{{ $message }}</small>
        @enderror
    </div>
</div>