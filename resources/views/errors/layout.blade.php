<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') - @yield('title') | IPK</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('assets/css/variables.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/components.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/errors.css') }}" rel="stylesheet">
</head>
<body class="error-page">
    <header class="error-head">
        <a href="{{ url('/') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}" alt="IPK - Info Perut Kenyang"></a>
    </header>

    <main class="error-main">
        <section class="error-card">
            <i class="bi @yield('icon') error-card__icon"></i>
            <div class="error-card__code">@yield('code')</div>
            <h1 class="error-card__title">@yield('title')</h1>
            <p class="error-card__text">@yield('message')</p>

            <div class="error-card__actions">
                <a href="{{ url('/') }}" class="btn-ipk btn-ipk--gradient">Kembali ke Beranda</a>
                <button type="button" class="btn-ipk btn-ipk--outline"
                        onclick="history.length > 1 ? history.back() : (location.href = '{{ url('/') }}')">
                    Halaman sebelumnya
                </button>
            </div>
        </section>
    </main>
</body>
</html>