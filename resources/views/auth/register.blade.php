@extends('layouts.auth')

@section('title', 'Buat akun')

@section('auth')
    <h1 class="auth-ipk__title auth-ipk__title--lg">Buat akun</h1>

    <form method="POST" action="{{ route('register') }}" data-loading>
        @csrf

        <x-input name="name" icon="bi-person" placeholder="Nama lengkap"
                 autocomplete="name" required />

        <x-input name="username" icon="bi-person" placeholder="Username"
                 help="Dipakai untuk masuk. Tidak boleh sama dengan pengguna lain."
                 autocomplete="username" required />

        <x-input name="phone" type="tel" icon="bi-telephone" placeholder="Nomor WhatsApp / Telepon"
                 help="Contoh: 081234567890" autocomplete="tel" maxlength="20" required />

        <x-input name="email" type="email" icon="bi-at" placeholder="Email"
                 help="Contoh: nama@kampus.ac.id" autocomplete="email" required />

        <x-input name="password" type="password" icon="bi-lock" placeholder="Kata sandi"
                 help="Minimal 8 karakter." autocomplete="new-password" required minlength="8" />

        <x-input name="password_confirmation" type="password" icon="bi-lock"
                 placeholder="Ulangi kata sandi" autocomplete="new-password" required />

        <x-button type="submit" size="lg" block>Buat akun</x-button>
    </form>

    <div class="auth-ipk__divider">atau</div>

    <p class="auth-ipk__switch">
        Sudah punya akun? <a href="{{ route('login') }}" class="auth-ipk__link">Masuk</a>
    </p>
@endsection