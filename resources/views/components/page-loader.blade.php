<div class="page-loader" id="pageLoader" role="status" aria-live="polite">
    <div class="page-loader__ring">
        @for ($n = 0; $n < 10; $n++)<i style="--n: {{ $n }}"></i>@endfor
        <img class="page-loader__logo" src="{{ asset('assets/logos/logo-ipk.png') }}" alt="">
    </div>
    <p class="page-loader__text">Sedang loading, mohon tunggu</p>
</div>
<noscript><style>.page-loader { display: none; }</style></noscript>