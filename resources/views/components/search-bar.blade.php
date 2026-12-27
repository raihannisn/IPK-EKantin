@props(['name' => 'q', 'placeholder' => 'Mau makan apa hari ini?', 'action' => null])

<form class="search-ipk" role="search" method="GET" @if ($action) action="{{ $action }}" @endif>
    <i class="bi bi-search search-ipk__icon"></i>
    <input type="search" name="{{ $name }}" value="{{ request($name) }}"
           placeholder="{{ $placeholder }}" class="search-ipk__input" {{ $attributes }}>
</form>