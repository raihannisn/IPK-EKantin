@extends('layouts.auth')

@section('title', 'Masuk dengan Google')

@section('auth')
@php
    // Data contoh. Nanti diganti data asli kalau BE membuat login Google.
    $accounts = [
        ['Akun 1', 'akun1@gmail.com'],
        ['Akun 2', 'akun2@gmail.com'],
        ['Akun 3', 'akun3@gmail.com'],
    ];
@endphp

<div class="account-card">
    <div class="account-card__head">
        <span class="account-card__g"><img src="{{ asset('assets/icons/google.svg') }}" alt=""></span>
        <h1 class="account-card__title">Masuk dengan Google</h1>
        <p class="account-card__sub">Pilih akun yang akan dipakai</p>
    </div>

    @foreach ($accounts as $i => [$nama, $email])
        <a href="#" class="account-item">
            <span class="account-item__avatar">{{ $i + 1 }}</span>
            <span>
                <strong>{{ $nama }}</strong>
                <small>{{ $email }}</small>
            </span>
        </a>
    @endforeach

    <a href="#" class="account-item">
        <span class="account-item__avatar account-item__avatar--outline">+</span>
        <strong>Gunakan akun lain</strong>
    </a>

    <p class="account-card__foot">
        Google akan membagikan nama, email, dan foto profilmu ke website ini
    </p>
</div>
@endsection