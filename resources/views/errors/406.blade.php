@extends('errors.layout')

@section('code', '406')
@section('icon', 'bi-slash-circle')
@section('title', 'Permintaan tidak dapat diterima')
@section('message', ($exception ?? null)?->getMessage() ?: 'Akun atau permintaanmu tidak sesuai untuk membuka halaman ini. Pastikan kamu masuk dengan akun yang benar.')