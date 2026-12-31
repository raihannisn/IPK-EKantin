@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')

@section('auth')
    <img src="{{ asset('assets/logos/logo-ipk.png') }}" alt="IPK" class="auth-ipk__logo">
    <h1 class="auth-ipk__title">Lupa Kata Sandi?</h1>
    <p class="auth-ipk__subtitle">Masukkan email akunmu. Kami akan mengirim tautan untuk mengatur ulang kata sandi.</p>

    @if (session('status'))
        <div class="alert alert-success small" role="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ url('/forgot-password') }}" data-loading>
        @csrf

        <x-input name="email" type="email" icon="bi-envelope" placeholder="Email"
                 autocomplete="email" required autofocus />

        <x-button type="submit" size="lg" block>Kirim Tautan</x-button>
    </form>

    <p class="auth-ipk__switch">
        Ingat kata sandimu? <a href="{{ url('/login') }}" class="auth-ipk__link">Kembali masuk</a>
    </p>
@endsection