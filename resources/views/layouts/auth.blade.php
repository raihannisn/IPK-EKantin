@extends('layouts.app')

{{-- Halaman auth memakai navbar versi minimal --}}
@section('nav_minimal', '1')

@push('styles')
    <link href="{{ asset('assets/css/auth.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="auth-ipk">
        @yield('auth')
    </div>
@endsection