@extends('layouts.app')

@section('title', 'Tes Komponen')
@section('nav_active', 'kantin')
@section('nav_cart', '1')

@section('content')
@php
    // Paginator contoh: 45 data, 9 per halaman
    $demo = new \Illuminate\Pagination\LengthAwarePaginator(
        [], 45, 9, (int) request('page', 1), ['path' => url()->current()]
    );
@endphp

<div class="container py-4">

    <h2 class="fw-bold fs-5">Toast</h2>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <x-button size="sm" onclick="ipkToast('Selamat Datang, USER!', 'Kamu berhasil masuk.', 'success')">Toast sukses</x-button>
        <x-button size="sm" variant="danger-dark" onclick="ipkToast('Pembayaran gagal', 'Coba lagi nanti.', 'danger')">Toast gagal</x-button>
        <x-button size="sm" variant="outline" onclick="ipkToast('Keranjang diperbarui', '', 'info')">Toast info</x-button>
    </div>

    <h2 class="fw-bold fs-5">Modal</h2>
    <div class="mb-4">
        <x-button size="sm" data-bs-toggle="modal" data-bs-target="#modalHapus">Buka modal</x-button>
    </div>

    <h2 class="fw-bold fs-5">Tombol loading</h2>
    <div class="mb-4">
        <x-button size="sm"
            onclick="this.classList.add('is-loading'); setTimeout(() => this.classList.remove('is-loading'), 2000)">
            Simpan
        </x-button>
    </div>

    <h2 class="fw-bold fs-5">Skeleton dan spinner</h2>
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-8"><div class="skeleton-ipk" style="height: 90px"></div></div>
        <div class="col-4"><div class="spinner-ipk"></div></div>
    </div>

    <h2 class="fw-bold fs-5">Empty state</h2>
    <x-empty-state title="Keranjang masih kosong" text="Yuk pilih menu favoritmu dulu.">
        <x-button size="sm" href="#">Lihat kantin</x-button>
    </x-empty-state>

    <h2 class="fw-bold fs-5 mt-4">Pagination (coba klik angka dan panah)</h2>
    <x-pagination :paginator="$demo" />

</div>

<x-modal id="modalHapus" title="Hapus produk?" size="sm">
    Produk yang dihapus tidak bisa dikembalikan.
    <x-slot:footer>
        <x-button variant="outline" size="sm" data-bs-dismiss="modal">Batal</x-button>
        <x-button variant="danger-dark" size="sm" data-bs-dismiss="modal"
                  onclick="ipkToast('Produk dihapus', '', 'success')">Hapus</x-button>
    </x-slot:footer>
</x-modal>
@endsection