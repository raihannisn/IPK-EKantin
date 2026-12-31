@extends('errors.layout')

@section('code', '403')
@section('icon', 'bi-shield-lock')
@section('title', 'Akses ditolak')
@section('message', ($exception ?? null)?->getMessage() ?: 'Kamu tidak punya izin untuk membuka halaman ini. Masuk dengan akun yang sesuai atau kembali ke beranda.')