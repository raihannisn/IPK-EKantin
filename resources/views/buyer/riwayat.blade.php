@extends('layouts.buyer')

@section('title', 'Riwayat Pesanan')
@section('nav_active', 'riwayat')

@push('styles')
    <link href="{{ asset('assets/css/riwayat.css') }}" rel="stylesheet">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/riwayat.js') }}"></script>
@endpush

@section('buyer')
@php
    // ===== DATA CONTOH. 'struk_url' hanya diisi untuk pesanan yang pembayarannya sudah lunas =====
    $riwayat = $riwayat ?? new \Illuminate\Pagination\LengthAwarePaginator(
        [
            ['id' => 5, 'kode' => 'IPK-20261227-005', 'kantin_id' => 1, 'kantin' => 'Kedai Bu Inah',   'tanggal' => '27 Des 2026, 17.05', 'status' => 'proses',     'total' => 29000, 'gambar' => null, 'struk_url' => url('/struk'),
             'items' => [['nama' => 'Nasi Goreng Ayam', 'qty' => 1], ['nama' => 'Es Teh Manis', 'qty' => 2]]],
            ['id' => 4, 'kode' => 'IPK-20261226-004', 'kantin_id' => 2, 'kantin' => 'Kantin Pak Budi', 'tanggal' => '26 Des 2026, 12.30', 'status' => 'selesai',    'total' => 16000, 'gambar' => null, 'sudah_dinilai' => false, 'struk_url' => url('/struk'),
             'items' => [['nama' => 'Mie Ayam Bakso', 'qty' => 1]]],
            ['id' => 3, 'kode' => 'IPK-20261225-003', 'kantin_id' => 1, 'kantin' => 'Kedai Bu Inah',   'tanggal' => '25 Des 2026, 09.15', 'status' => 'selesai',    'total' => 13000, 'gambar' => null, 'sudah_dinilai' => true,  'struk_url' => url('/struk'),
             'items' => [['nama' => 'Ayam Geprek', 'qty' => 1]]],
            ['id' => 2, 'kode' => 'IPK-20261224-002', 'kantin_id' => 3, 'kantin' => 'Warung Mbak Sri', 'tanggal' => '24 Des 2026, 13.40', 'status' => 'dibatalkan', 'total' => 9000,  'gambar' => null, 'struk_url' => null,
             'items' => [['nama' => 'Pisang Goreng', 'qty' => 1]]],
        ],
        12, 4, 1, ['path' => url()->current()]
    );
@endphp

<h1 class="page-title">Riwayat Pesanan</h1>
<p class="page-subtitle">Semua pesananmu ada di sini.</p>

<form method="GET" action="{{ url('/riwayat') }}" class="filter-bar">
    <div>
        <label for="dari">Dari tanggal</label>
        <input type="date" id="dari" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm">
    </div>
    <div>
        <label for="sampai">Sampai tanggal</label>
        <input type="date" id="sampai" name="sampai" value="{{ request('sampai') }}" min="{{ request('dari') }}" class="form-control form-control-sm">
    </div>
    <div>
        <label for="filterStatus">Status</label>
        <select id="filterStatus" name="status" class="form-select form-select-sm">
            <option value="">Semua status</option>
            @foreach (['menunggu' => 'Menunggu Konfirmasi', 'proses' => 'Dalam Proses', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $nilai => $nama)
                <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="filter-bar__actions">
        <button type="submit" class="btn-ipk btn-ipk--gradient btn-ipk--sm">Terapkan</button>
        <a href="{{ url('/riwayat') }}" class="btn-ipk btn-ipk--outline btn-ipk--sm">Reset</a>
    </div>
</form>

@forelse ($riwayat as $order)
    <x-history-card :order="$order" />
@empty
    @if (request()->hasAny(['dari', 'sampai', 'status']))
        <x-empty-state icon="bi-search" title="Pesanan tidak ditemukan"
                       text="Coba ubah filter tanggal atau status." />
    @else
        <x-empty-state icon="bi-clock-history" title="Belum ada pesanan"
                       text="Pesanan yang kamu buat akan muncul di sini." />
    @endif
@endforelse

<div class="mt-4 d-flex justify-content-center">
    <x-pagination :paginator="$riwayat" />
</div>

{{-- ===== POPUP PENILAIAN (dipakai bersama semua kartu) ===== --}}
<x-modal id="modalNilai" title="Berikan Penilaian">
    <form id="formNilai" method="POST" action="#">
        @csrf
        <p class="mb-2">Bagaimana pesananmu dari <strong data-rate-name>kantin ini</strong>?</p>

        <div class="rating-ipk">
            @for ($n = 5; $n >= 1; $n--)
                <input type="radio" name="rating" id="bintang{{ $n }}" value="{{ $n }}" required>
                <label for="bintang{{ $n }}" title="{{ $n }} bintang"><i class="bi bi-star-fill"></i></label>
            @endfor
        </div>

        <textarea name="ulasan" rows="3" maxlength="500" class="form-control mt-3"
                  placeholder="Tulis ulasan (opsional)"></textarea>
    </form>

    <x-slot:footer>
        <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm" data-bs-dismiss="modal">Batal</button>
        <button type="submit" form="formNilai" class="btn-ipk btn-ipk--gradient btn-ipk--sm">Kirim</button>
    </x-slot:footer>
</x-modal>
@endsection