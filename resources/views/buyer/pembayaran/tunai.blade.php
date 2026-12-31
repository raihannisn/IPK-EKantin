@extends('layouts.buyer')

@section('title', 'Pembayaran Tunai')
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/checkout.css') }}" rel="stylesheet">
@endpush

@section('buyer')
<div class="pay-card">
    <h1 class="pay-card__title">Bayar ke kasir</h1>
    <p class="pay-card__sub">Tunjukkan kode pesanan ini kepada kasir untuk membayar pesananmu secara tunai.</p>

    <div class="qr-box qr-box--barcode">
        <i class="bi bi-cash-coin" style="font-size:4rem;color:#999"></i>
    </div>
    <div class="pay-code">{{ $pesanan['kode'] }}</div>

    <div class="detail-ipk mt-0 pt-0 border-0">
        <div class="detail-ipk__row">
            <span>Status pembayaran</span>
            <x-badge variant="{{ $pesanan['status_bayar'] === 'lunas' ? 'success' : 'pending' }}">
                {{ $pesanan['status_bayar'] === 'lunas' ? 'Lunas' : 'Menunggu pembayaran' }}
            </x-badge>
        </div>
        <div class="detail-ipk__row">
            <span>Status pesanan</span>
            <x-badge variant="neutral">{{ $pesanan['status_label'] }}</x-badge>
        </div>
    </div>

    <x-order-detail :items="$pesanan['items']"
                    :discount="$pesanan['diskon']"
                    :fee="$pesanan['biaya']"
                    :total="$pesanan['total']" />

    <div class="d-grid gap-2 mt-4">
        <x-button variant="gradient" :href="route('orders.show', ['order' => $orderModel, 'view' => 'status'])">
            Cek Status Pesanan
        </x-button>

        @if (! empty($canCancel))
            <button type="button" class="btn-ipk btn-ipk--danger"
                    data-bs-toggle="modal" data-bs-target="#modalBatalkanTunai">
                Batalkan Pesanan
            </button>
        @endif

        <x-button variant="outline" :href="route('home')">Kembali ke Beranda</x-button>
    </div>
</div>

@if (! empty($canCancel))
    <x-modal id="modalBatalkanTunai" title="Batalkan pesanan ini?">
        <form id="formBatalkanTunai" method="POST" action="{{ route('orders.cancel', $orderModel) }}">
            @csrf
            <p class="mb-2">Pesanan <strong>{{ $pesanan['kode'] }}</strong> akan dibatalkan dan stok produk dikembalikan.</p>
            <textarea name="notes" rows="2" maxlength="500" class="form-control"
                      placeholder="Alasan pembatalan (opsional)"></textarea>
        </form>
        <x-slot:footer>
            <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" form="formBatalkanTunai" class="btn-ipk btn-ipk--danger btn-ipk--sm">Ya, Batalkan</button>
        </x-slot:footer>
    </x-modal>
@endif
@endsection