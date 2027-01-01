<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IPK - Info Perut Kenyang')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/css/variables.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/components.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/loader.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/account.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/layout-ui.css') }}">
    @stack('styles')
</head>
<body>

    <x-navbar
        :active="trim($__env->yieldContent('nav_active'))"
        :minimal="$__env->hasSection('nav_minimal')"
        :cart="$__env->hasSection('nav_cart')" />

    <main>
        <x-page-loader />
        @hasSection('content')
            @yield('content')
        @else
            {{ $slot ?? '' }}
        @endif
    </main>

        <div id="toast-area" class="toast-area" aria-live="polite"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
    <script src="{{ asset('assets/js/upload.js') }}?v={{ filemtime(public_path('assets/js/upload.js')) }}"></script>

    @if (session('success') || session('error') || session('status'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                @if (session('success')) ipkToast(@json(session('success')), '', 'success'); @endif
                @if (session('status'))  ipkToast(@json(session('status')), '', 'success');  @endif
                @if (session('error'))   ipkToast(@json(session('error')), '', 'danger');    @endif
            });
        </script>
    @endif

    @stack('scripts')
    <x-confirm-dialog />
</body>
</html>