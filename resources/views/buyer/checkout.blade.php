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
    $keranjang    = $keranjang ?? [];
    $info         = $info ?? [
        ['bi-shop', 'Kantin Info Perut Kenyang'],
        ['bi-clock', 'Estimasi 10-15 menit'],
        ['bi-bag-check', 'Ambil sendiri di kantin'],
    ];
    $biayaLayanan = (float) ($biayaLayanan ?? 0);
    $subtotal     = (float) ($summary['subtotal'] ?? collect($keranjang)->sum(fn ($i) => $i['harga'] * $i['qty']));
    $diskon       = (float) ($summary['discount_amount'] ?? 0);
    $totalAkhir   = (float) ($summary['total_amount'] ?? max(0, $subtotal - $diskon)) + $biayaLayanan;
    $adaItem      = count($keranjang) > 0;
@endphp

<h1 class="page-title">Checkout Pesanan</h1>
<p class="page-subtitle">Periksa pesananmu sebelum membayar.</p>

@if ($errors->has('cart') || $errors->has('checkout'))
    <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
        {{ $errors->first('cart') ?: $errors->first('checkout') }}
    </div>
@endif

<div class="info-bar">
    @foreach ($info as [$ikon, $teks])
        <div class="info-bar__item"><i class="bi {{ $ikon }}"></i> {{ $teks }}</div>
    @endforeach
</div>

<form method="POST" action="{{ route('checkout.store') }}" data-loading>
    @csrf

    <div class="row g-4" data-cart>

        {{-- ===== KIRI: tabel pesanan ===== --}}
        <div class="col-lg-8">
            <table class="order-table">
                <thead>
                    <tr><th>Menu</th><th>Jumlah</th><th>Harga</th><th class="text-end">Hapus</th></tr>
                </thead>
                <tbody>
                    @forelse ($keranjang as $item)
                        @php
                            $idItem = $item['id'];
                            $itemImage = ! empty($item['gambar'])
                                ? (\Illuminate\Support\Str::startsWith($item['gambar'], ['http://', 'https://']) ? $item['gambar'] : asset($item['gambar']))
                                : null;
                        @endphp
                        <tr data-cart-item
                            data-price="{{ $item['harga'] }}"
                            data-update-url="{{ route('cart.items.update', $idItem) }}">
                            <td>
                                <div class="order-table__product">
                                    <div class="thumb-ipk">
                                        @if ($itemImage)
                                            <img src="{{ $itemImage }}" alt="{{ $item['nama'] }}">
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
                                <button type="submit" form="hapus-{{ $idItem }}" class="btn-remove"
                                        data-confirm="Hapus {{ $item['nama'] }} dari keranjang?"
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
                <label for="notes" class="form-label fw-semibold small">
                    Catatan pesanan <span class="text-muted fw-normal">(opsional)</span>
                </label>
                <textarea id="notes" name="notes" rows="2" maxlength="500" class="form-control"
                          placeholder="Contoh: tidak pakai pedas, es dipisah">{{ old('notes') }}</textarea>
                @error('notes')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-between mt-3">
                <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm"
                        data-bs-toggle="modal" data-bs-target="#modalKosongkan" @disabled(! $adaItem)>
                    <i class="bi bi-trash me-1"></i> Kosongkan Keranjang
                </button>
                <x-button variant="danger-dark" size="lg" :href="route('home')">Kembali</x-button>
            </div>
        </div>

        {{-- ===== KANAN: kode promo, ringkasan & metode bayar ===== --}}
        <div class="col-lg-4">
            <x-side-card title="Kode Promo" icon="bi-ticket-perforated">
                @if (! empty($promotion))
                    <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded bg-light border">
                        <div>
                            <strong class="d-block small">{{ $promotion->code }}</strong>
                            <span class="text-muted" style="font-size: 0.8rem;">{{ $promotion->name }}</span>
                        </div>
                        <button type="submit" form="form-promo-remove" class="btn btn-sm btn-outline-danger">
                            Lepas
                        </button>
                    </div>
                @else
                    <div class="input-group input-group-sm">
                        <input type="text"
                               name="code"
                               form="form-promo-apply"
                               value="{{ old('code') }}"
                               class="form-control text-uppercase"
                               placeholder="Masukkan kode promo"
                               maxlength="50"
                               @disabled(! $adaItem)>
                        <button type="submit" form="form-promo-apply" class="btn-ipk btn-ipk--outline btn-ipk--sm" @disabled(! $adaItem)>
                            Pakai
                        </button>
                    </div>
                    @error('code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                @endif
            </x-side-card>

            <x-side-card title="Ringkasan pembayaran" icon="bi-receipt" class="mt-3">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span data-subtotal>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row {{ $diskon > 0 ? '' : 'd-none' }}" data-discount-row>
                    <span>Diskon promo</span>
                    <span class="text-success" data-discount data-discount-value="{{ $diskon }}">-Rp{{ number_format($diskon, 0, ',', '.') }}</span>
                </div>
                @if ($biayaLayanan > 0)
                    <div class="summary-row">
                        <span>Biaya layanan</span>
                        <span>Rp{{ number_format($biayaLayanan, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="summary-row summary-row--total">
                    <span>Total</span>
                    <span data-total data-fee="{{ $biayaLayanan }}" data-discount-amount="{{ $diskon }}">
                        Rp{{ number_format($totalAkhir, 0, ',', '.') }}
                    </span>
                </div>
                <p class="summary-note">Total akhir dihitung ulang oleh sistem saat pesanan dibuat.</p>
            </x-side-card>

            <x-side-card title="Metode Pembayaran" icon="bi-wallet2" class="mt-3">
                @error('payment_method')<p class="text-danger small">{{ $message }}</p>@enderror

                <label class="pay-opt">
                    <input type="radio" name="payment_method" value="qris" @checked(old('payment_method', 'qris') === 'qris')>
                    <span class="pay-opt__box">
                        <i class="bi bi-qr-code"></i>
                        <span>QRIS<small>Scan dengan e-wallet atau m-banking</small></span>
                    </span>
                </label>

                <label class="pay-opt">
                    <input type="radio" name="payment_method" value="cash" @checked(old('payment_method') === 'cash')>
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

{{-- Form promo (di luar form checkout agar tidak bersarang) --}}
<form id="form-promo-apply" method="POST" action="{{ route('cart.promo.apply') }}" class="d-none">
    @csrf
</form>
<form id="form-promo-remove" method="POST" action="{{ route('cart.promo.remove') }}" class="d-none">
    @csrf
    @method('DELETE')
</form>

{{-- Form hapus per item --}}
@foreach ($keranjang as $item)
    <form id="hapus-{{ $item['id'] }}" method="POST"
          action="{{ route('cart.items.destroy', $item['id']) }}" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endforeach

{{-- ===== POPUP KONFIRMASI KOSONGKAN KERANJANG ===== --}}
<x-modal id="modalKosongkan" title="Kosongkan keranjang?">
    <p class="mb-0">Semua menu di keranjang akan dihapus. Tindakan ini tidak bisa dibatalkan.</p>

    <x-slot:footer>
        <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm" data-bs-dismiss="modal">Batal</button>
        <form method="POST" action="{{ route('cart.clear') }}" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-ipk btn-ipk--danger btn-ipk--sm">Ya, kosongkan</button>
        </form>
    </x-slot:footer>
</x-modal>
@endsection