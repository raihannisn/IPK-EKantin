@extends('layouts.buyer')

@section('title', 'Profil Saya')
@section('nav_active', 'profil')

@section('buyer')
@php
    $user = auth()->user();
    $profil = $profil ?? [
        'nama'    => $user?->name ?? 'Pembeli',
        'email'   => $user?->email ?? '',
        'telepon' => $user?->phone ?? '',
        'peran'   => $user?->role?->name ?? 'Pembeli',
        'foto'    => $user?->profile_photo ? \Illuminate\Support\Facades\Storage::url($user->profile_photo) : null,
    ];
    $inisial = mb_strtoupper(mb_substr($profil['nama'], 0, 1));
@endphp

@if (session('success'))
    <div class="alert alert-success rounded-4 py-2 px-3 mb-3">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger rounded-4 py-2 px-3 mb-3">{{ $errors->first() }}</div>
@endif

<div class="row g-4">

    {{-- KIRI: info singkat dan foto profil --}}
    <div class="col-lg-4">
        <section class="card-ipk">
            <div class="profil-ipk__head">
                <span class="avatar-ipk avatar-ipk--lg">
                    @if (! empty($profil['foto']))
                        <img src="{{ $profil['foto'] }}" alt="{{ $profil['nama'] }}">
                    @else
                        {{ $inisial }}
                    @endif
                </span>
                <h2 class="profil-ipk__name">{{ $profil['nama'] }}</h2>
                <span class="profil-ipk__role">{{ $profil['peran'] }}</span>
            </div>

            <form method="POST" action="{{ route('profil.photo') }}" enctype="multipart/form-data" data-loading>
                @csrf
                <div class="profil-ipk__upload">
                    <x-file-upload name="foto" label="Ganti foto" :round="true" :current="$profil['foto']" />
                </div>
                <div class="profil-ipk__actions justify-content-center">
                    <x-button type="submit" size="sm">Simpan Foto</x-button>
                </div>
            </form>
        </section>
    </div>

    {{-- KANAN: edit profil dan ubah password --}}
    <div class="col-lg-8">

        <section class="card-ipk">
            <h2 class="card-ipk__title mb-3"><i class="bi bi-person"></i> Edit Profil</h2>

            <form method="POST" action="{{ route('profil.update') }}" data-loading>
                @csrf
                @method('PUT')

                <div class="profil-ipk__fields">
                    <div>
                        <span class="profil-ipk__label">Nama lengkap</span>
                        <x-input name="nama" icon="bi-person" placeholder="Nama lengkap"
                                 :value="old('nama', $profil['nama'])" autocomplete="name" required />
                    </div>
                    <div>
                        <span class="profil-ipk__label">Email</span>
                        <x-input name="email" type="email" icon="bi-envelope" placeholder="Email"
                                 :value="old('email', $profil['email'])" autocomplete="email" required />
                    </div>
                    <div>
                        <span class="profil-ipk__label">Nomor telepon</span>
                        <x-input name="telepon" icon="bi-telephone" placeholder="Nomor telepon"
                                 :value="old('telepon', $profil['telepon'])" autocomplete="tel" />
                    </div>
                </div>

                <div class="profil-ipk__actions">
                    <x-button type="submit">Simpan Perubahan</x-button>
                </div>
            </form>
        </section>

        <section class="card-ipk mt-4">
            <h2 class="card-ipk__title mb-3"><i class="bi bi-lock"></i> Ubah Password</h2>

            <form method="POST" action="{{ route('profil.password') }}" data-loading>
                @csrf
                @method('PUT')

                <div class="profil-ipk__fields">
                    <div>
                        <span class="profil-ipk__label">Password saat ini</span>
                        <x-input name="current_password" type="password" icon="bi-lock"
                                 placeholder="Password saat ini" autocomplete="current-password" required />
                    </div>
                    <div>
                        <span class="profil-ipk__label">Password baru</span>
                        <x-input name="password" type="password" icon="bi-lock"
                                 placeholder="Password baru" autocomplete="new-password" required />
                    </div>
                    <div>
                        <span class="profil-ipk__label">Ulangi password baru</span>
                        <x-input name="password_confirmation" type="password" icon="bi-lock"
                                 placeholder="Ulangi password baru" autocomplete="new-password" required />
                    </div>
                </div>

                <div class="profil-ipk__actions">
                    <x-button type="submit">Ubah Password</x-button>
                </div>
            </form>
        </section>

    </div>
</div>
@endsection