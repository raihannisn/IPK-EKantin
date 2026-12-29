@extends('layouts.buyer')

@section('title', 'Checkout Pesanan')
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/checkout.css') }}" rel="stylesheet">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/checkout.js') }}"></script>
@endpush

@section('buyer')
@php
    // ===== DATA CONTOH =====
    $keranjang = $keranjang ?? [
        ['id' => 1, 'nama' => 'Nasi Goreng Ayam', 'kantin' => 'Kedai Bu Inah', 'harga' => 18000, 'qty' => 1, 'gambar' => null],
        ['id' => 2, 'nama' => 'Es Teh Manis',     'kantin' => 'Kedai Bu Inah', 'harga' => 5000,  'qty' => 2, 'gambar' => null],
    ];
    $info = $info ?? [
        ['bi-shop', 'Kedai Bu Inah'],
        ['bi-clock', 'Estimasi 10-15 menit'],
        ['bi-bag-check', 'Ambil sendiri di kantin'],
    ];
    $biayaLayanan = $biayaLayanan ?? 1000;
    $subtotal     = collect($keranjang)->sum(fn ($i) => $i['harga'] * $i['qty']);
    $adaItem      = count($keranjang) > 0;
@endphp

<h1 class="page-title">Checkout Pesanan</h1>
<p class="page-subtitle">Periksa pesananmu sebelum membayar.</p>

<div class="info-bar">
    @foreach ($info as [$ikon, $teks])
        <div class="info-bar__item"><i class="bi {{ $ikon }}"></i> {{ $teks }}</div>
    @endforeach
</div>

<form method="POST" action="{{ url('/checkout') }}" data-loading>
    @csrf

    {{-- data-cart: supaya buyer.js bisa menghitung ulang harga saat jumlah diubah --}}
    <div class="row g-4" data-cart>

        {{-- ===== KIRI: tabel pesanan ===== --}}
        <div class="col-lg-8">
            <table class="order-table">
                <thead>
                    <tr><th>Menu</th><th>Jumlah</th><th>Harga</th><th class="text-end">Hapus</th></tr>
                </thead>
                <tbody>
                    @forelse ($keranjang as $item)
                        @php $idItem = $item['id'] ?? $loop->iteration; @endphp
                        <tr data-cart-item data-price="{{ $item['harga'] }}">
                            <td>
                                <div class="order-table__product">
                                    <div class="thumb-ipk">
                                        @if (! empty($item['gambar']))
                                            <img src="{{ asset($item['gambar']) }}" alt="{{ $item['nama'] }}">
                                        @endif
                                    </div>
                                    <div>
                                        {{ $item['nama'] }}
                                        <small class="d-block fw-normal text-muted">{{ $item['kantin'] ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><x-qty-stepper :value="$item['qty']" /></td>
                            <td class="order-table__price" data-line-total>
                                Rp{{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                            </td>
                            <td class="text-end">
                                {{-- Form hapus ada di luar form checkout (HTML tidak boleh bersarang), dihubungkan lewat atribut form --}}
                                <button type="submit" form="hapus-{{ $idItem }}" class="btn-remove"
                                        data-confirm="Hapus item ini dari keranjang?"
                                        data-confirm-title="Hapus item"
                                        data-confirm-ok="Ya, hapus"
                                        aria-label="Hapus {{ $item['nama'] }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <x-empty-state icon="bi-cart" title="Keranjang kosong"
                                               text="Pilih menu dulu sebelum checkout." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- ===== CATATAN PESANAN ===== --}}
            <div class="mt-3">
                <label for="catatan" class="form-label fw-semibold small">
                    Catatan pesanan <span class="text-muted fw-normal">(opsional)</span>
                </label>
                <textarea id="catatan" name="catatan" rows="2" maxlength="200" class="form-control"
                          placeholder="Contoh: tidak pakai pedas, es dipisah">{{ old('catatan') }}</textarea>
                @error('catatan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-between mt-3">
                <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm"
                        data-bs-toggle="modal" data-bs-target="#modalKosongkan" @disabled(! $adaItem)>
                    <i class="bi bi-trash me-1"></i> Kosongkan Keranjang
                </button>
                <x-button variant="danger-dark" size="lg" :href="url('/')">Kembali</x-button>
            </div>
        </div>

        {{-- ===== KANAN: ringkasan & metode bayar ===== --}}
        <div class="col-lg-4">
            <x-side-card title="Ringkasan pembayaran" icon="bi-receipt">
                <div class="summary-row"><span>Subtotal</span><span data-subtotal>Rp{{ number_format($subtotal, 0, ',', '.') }}</span></div>
                <div class="summary-row"><span>Biaya layanan</span><span>Rp{{ number_format($biayaLayanan, 0, ',', '.') }}</span></div>
                <div class="summary-row summary-row--total">
                    <span>Total</span>
                    <span data-total data-fee="{{ $biayaLayanan }}">Rp{{ number_format($subtotal + $biayaLayanan, 0, ',', '.') }}</span>
                </div>
                <p class="summary-note">Total akhir dihitung ulang oleh sistem saat pesanan dibuat.</p>
            </x-side-card>

            <x-side-card title="Metode Pembayaran" icon="bi-wallet2" class="mt-3">
                @error('metode')<p class="text-danger small">{{ $message }}</p>@enderror

                <label class="pay-opt">
                    <input type="radio" name="metode" value="qris" @checked(old('metode', 'qris') === 'qris')>
                    <span class="pay-opt__box">
                        <i class="bi bi-qr-code"></i>
                        <span>QRIS<small>Scan dengan e-wallet atau m-banking</small></span>
                    </span>
                </label>

                <label class="pay-opt">
                    <input type="radio" name="metode" value="tunai" @checked(old('metode') === 'tunai')>
                    <span class="pay-opt__box">
                        <i class="bi bi-cash-coin"></i>
                        <span>Tunai<small>Bayar langsung ke kasir</small></span>
                    </span>
                </label>

                <button type="submit" class="btn-ipk btn-ipk--gradient w-100 mt-3" @disabled(! $adaItem)>
                    Buat Pesanan
                </button>
            </x-side-card>
        </div>
    </div>
</form>

{{-- Form hapus per item (disembunyikan, dipicu tombol tempat sampah di tabel) --}}
@foreach ($keranjang as $item)
    <form id="hapus-{{ $item['id'] ?? $loop->iteration }}" method="POST"
          action="{{ url('/keranjang/' . ($item['id'] ?? $loop->iteration)) }}" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endforeach

{{-- ===== POPUP KONFIRMASI KOSONGKAN KERANJANG ===== --}}
<x-modal id="modalKosongkan" title="Kosongkan keranjang?">
    <p class="mb-0">Semua menu di keranjang akan dihapus. Tindakan ini tidak bisa dibatalkan.</p>

    <x-slot:footer>
        <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm" data-bs-dismiss="modal">Batal</button>
        <form method="POST" action="{{ url('/keranjang') }}" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-ipk btn-ipk--danger btn-ipk--sm">Ya, kosongkan</button>
        </form>
    </x-slot:footer>
</x-modal>
@endsection