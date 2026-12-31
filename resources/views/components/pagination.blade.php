@props(['paginator'])

@php
    $current = $paginator->currentPage();
    $last    = $paginator->lastPage();
    // Tampilkan halaman pertama, terakhir, dan yang di sekitar halaman aktif
    $pages = collect([1, $current - 1, $current, $current + 1, $last])
        ->filter(fn ($p) => $p >= 1 && $p <= $last)
        ->unique()->sort()->values();
@endphp

<nav class="pagination-ipk" aria-label="Navigasi halaman">
    @if ($paginator->onFirstPage())
        <span class="pagination-ipk__arrow is-disabled"><i class="bi bi-chevron-left"></i></span>
    @else
        <a class="pagination-ipk__arrow" href="{{ $paginator->previousPageUrl() }}" aria-label="Sebelumnya">
            <i class="bi bi-chevron-left"></i>
        </a>
    @endif

    @foreach ($pages as $i => $p)
        @if ($i > 0 && $p - $pages[$i - 1] > 1)
            <span class="pagination-ipk__gap">…</span>
        @endif

        @if ($p === $current)
            <span class="pagination-ipk__page is-current" aria-current="page">{{ $p }}</span>
        @else
            <a class="pagination-ipk__page" href="{{ $paginator->url($p) }}">{{ $p }}</a>
        @endif
    @endforeach

    @if ($paginator->hasMorePages())
        <a class="pagination-ipk__arrow" href="{{ $paginator->nextPageUrl() }}" aria-label="Berikutnya">
            <i class="bi bi-chevron-right"></i>
        </a>
    @else
        <span class="pagination-ipk__arrow is-disabled"><i class="bi bi-chevron-right"></i></span>
    @endif
</nav>