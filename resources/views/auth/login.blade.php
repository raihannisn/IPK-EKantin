@extends('layouts.auth')

@section('title', 'Masuk')

@section('auth')
    <img src="{{ asset('assets/logos/logo-ipk.png') }}" alt="IPK" class="auth-ipk__logo">
    <h1 class="auth-ipk__title">Info Perut Kenyang!</h1>
    <p class="auth-ipk__subtitle">Masuk untuk memesan makanan kampus</p>

    <form method="POST" action="{{ route('login') }}" data-loading>
        @csrf

        <x-input name="login" icon="bi-person" placeholder="Email atau username"
                 autocomplete="username" required autofocus />

        <x-input name="password" type="password" icon="bi-lock" placeholder="Kata sandi"
                 autocomplete="current-password" required />

        <div class="auth-ipk__row">
            <label class="check-ipk">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya
            </label>
            <a href="{{ url('/forgot-password') }}" class="auth-ipk__link">Lupa kata sandi?</a>
        </div>

        <x-button type="submit" size="lg" block>Masuk</x-button>
    </form>

    <div class="auth-ipk__divider">atau</div>

    <div class="auth-ipk__social">
        <a href="{{ route('auth.google') }}" class="btn-google" aria-label="Masuk dengan Google">
            <img src="{{ asset('assets/icons/google.svg') }}" alt="">
        </a>
    </div>

    <p class="auth-ipk__switch">
        Belum punya akun? <a href="{{ route('register') }}" class="auth-ipk__link">Daftar sekarang</a>
    </p>
@endsection