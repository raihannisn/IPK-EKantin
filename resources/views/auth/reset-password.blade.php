@extends('layouts.auth')

@section('title', 'Atur Ulang Kata Sandi')

@section('auth')
    <img src="{{ asset('assets/logos/logo-ipk.png') }}" alt="IPK" class="auth-ipk__logo">
    <h1 class="auth-ipk__title">Atur Ulang Kata Sandi</h1>
    <p class="auth-ipk__subtitle">Buat kata sandi baru untuk akunmu.</p>

    <form method="POST" action="{{ url('/reset-password') }}" data-loading>
        @csrf
        <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

        <x-input name="email" type="email" icon="bi-envelope" placeholder="Email"
                 :value="request('email')" autocomplete="email" required />

        <x-input name="password" type="password" icon="bi-lock" placeholder="Kata sandi baru"
                 autocomplete="new-password" required />

        <x-input name="password_confirmation" type="password" icon="bi-lock" placeholder="Ulangi kata sandi baru"
                 autocomplete="new-password" required />

        <x-button type="submit" size="lg" block>Simpan Kata Sandi</x-button>
    </form>

    <p class="auth-ipk__switch">
        <a href="{{ url('/login') }}" class="auth-ipk__link">Kembali ke halaman masuk</a>
    </p>
@endsection