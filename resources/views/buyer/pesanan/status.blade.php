@extends('layouts.buyer')

@section('title', 'Status Pesanan ' . ($pesanan['kode'] ?? ''))
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/status.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/checkout.css') }}" rel="stylesheet">
@endpush

@section('buyer')
@php
    $status = $pesanan['status'];
    $steps  = ['Menunggu Bayar', 'Dikonfirmasi', 'Dimasak', 'Siap Diambil'];
    $tahap  = match ($status) {
        'waiting_payment' => 0,
        'confirmed'       => 1,
        'processing'      => 2,
        'ready'           => 3,
        'completed'       => 4,
        default           => 0,
    };
    $label  = $pesanan['status_label'] ?? '-';
    $varian = match ($status) {
        'waiting_payment' => 'pending',
        'confirmed', 'processing' => 'process',
        'ready', 'completed' => 'success',
        'cancelled' => 'danger',
        default => 'neutral',
    };
    $varianItem = [
        'Menunggu Bayar' => 'pending',
        'Antre Dapur'    => 'process',
        'Dimasak'        => 'process',
        'Siap Diambil'   => 'success',
        'Selesai'        => 'success',
        'Dibatalkan'     => 'danger',
    ];
@endphp

<h1 class="page-title">Status Pesanan</h1>
<p class="page-subtitle">Pantau perkembangan pesanan dan pembayaranmu di sini.</p>

<div class="row g-4">

    {{-- ===== KIRI: status, item, riwayat ===== --}}
    <div class="col-lg-8">
        <section class="card-ipk">
            <div class="order-head">
                <div>
                    <h2 class="order-head__code">{{ $pesanan['kode'] }}</h2>
                    <p class="order-head__sub">{{ $pesanan['kantin'] }} &bull; {{ $pesanan['tanggal'] }}</p>
                </div>
                <x-badge :variant="$varian">{{ $label }}</x-badge>
            </div>

            @if ($status === 'cancelled')
                <div class="cancel-card">
                    <i class="bi bi-x-circle-fill"></i>
                    <div>
                        <strong>Pesanan dibatalkan</strong>
                        <small>{{ $pesanan['alasan'] ?? 'Pesanan ini tidak dapat diproses.' }}</small>
                    </div>
                </div>
            @else
                <x-status-timeline :steps="$steps" :current="$tahap" />
            @endif

            @if (! empty($pesanan['kode_ambil']) && in_array($status, ['confirmed', 'processing', 'ready', 'completed'], true))
                <div class="pickup-code">
                    <small>Nomor antrean / pengambilan</small>
                    <strong>{{ $pesanan['kode'] }}</strong>
                    <span>Tunjukkan nomor pesanan ini saat mengambil pesananmu di kantin.</span>
                </div>
            @endif

            @if (! empty($pesanan['catatan']))
                <p class="small text-muted mt-3 mb-0">
                    <strong>Catatan:</strong> {{ $pesanan['catatan'] }}
                </p>
            @endif
        </section>

        <x-side-card title="Item pesanan" icon="bi-bag" class="mt-3">
            @foreach ($pesanan['items'] as $i)
                @php
                    $imgUrl = ! empty($i['gambar'])
                        ? (\Illuminate\Support\Str::startsWith($i['gambar'], ['http://', 'https://']) ? $i['gambar'] : asset($i['gambar']))
                        : null;
                @endphp
                <div class="item-row">
                    <div class="thumb-ipk">
                        @if ($imgUrl)<img src="{{ $imgUrl }}" alt="{{ $i['nama'] }}">@endif
                    </div>
                    <div class="item-row__body">
                        <strong>{{ $i['nama'] }}</strong>
                        <small>{{ $i['qty'] }}x @ Rp{{ number_format($i['harga'], 0, ',', '.') }}</small>
                    </div>
                    <x-badge :variant="$varianItem[$i['status']] ?? 'neutral'">{{ $i['status'] }}</x-badge>
                    <span class="item-row__price">Rp{{ number_format($i['harga'] * $i['qty'], 0, ',', '.') }}</span>
                </div>
            @endforeach
        </x-side-card>

        <x-side-card title="Riwayat Proses" icon="bi-clock-history" class="mt-3">
            <ul class="log-ipk">
                @foreach ($pesanan['riwayat'] as $r)
                    <li class="log-ipk__item">{{ $r['teks'] }}<small>{{ $r['waktu'] }}</small></li>
                @endforeach
            </ul>
        </x-side-card>
    </div>

    {{-- ===== KANAN: ringkasan, pembayaran & aksi ===== --}}
    <div class="col-lg-4">
        <x-side-card title="Ringkasan Pesanan" icon="bi-receipt">
            <div class="summary-row"><span>Metode</span><span>{{ $pesanan['metode'] }}</span></div>
            <div class="summary-row"><span>Subtotal</span><span>Rp{{ number_format($pesanan['subtotal'], 0, ',', '.') }}</span></div>
            @if ($pesanan['diskon'] > 0)
                <div class="summary-row"><span>Diskon promo</span><span class="text-success">-Rp{{ number_format($pesanan['diskon'], 0, ',', '.') }}</span></div>
            @endif
            <div class="summary-row summary-row--total">
                <span>Total</span><span>Rp{{ number_format($pesanan['total'], 0, ',', '.') }}</span>
            </div>

            <div class="d-grid gap-2 mt-3">
                @if (! empty($isAwaitingPayment))
                    <x-button variant="gradient" :href="route('orders.show', ['order' => $orderModel, 'view' => 'bayar'])" block>
                        <i class="bi bi-credit-card me-1"></i> Lanjutkan Pembayaran
                    </x-button>
                @endif

                @if ($pesanan['struk_url'])
                    <x-button variant="gradient" :href="$pesanan['struk_url']" block>
                        <i class="bi bi-receipt me-1"></i> Lihat & Cetak Struk
                    </x-button>
                @else
                    <button type="button" class="btn-ipk btn-ipk--outline w-100" disabled>
                        <i class="bi bi-receipt me-1"></i> Struk belum tersedia
                    </button>
                    <p class="summary-note mb-0">Struk muncul setelah pembayaran lunas.</p>
                @endif

                @if (! empty($canCancel))
                    <button type="button" class="btn-ipk btn-ipk--danger w-100"
                            data-bs-toggle="modal" data-bs-target="#modalBatalkanPesanan">
                        <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                    </button>
                @endif
            </div>
        </x-side-card>

        <div class="d-grid mt-3">
            <x-button variant="outline" :href="route('orders.index', ['tab' => 'riwayat'])">Lihat Riwayat Pesanan</x-button>
        </div>
    </div>
</div>

@if (! empty($canCancel))
    <x-modal id="modalBatalkanPesanan" title="Batalkan pesanan ini?">
        <form id="formBatalkanPesanan" method="POST" action="{{ route('orders.cancel', $orderModel) }}">
            @csrf
            <p class="mb-2">Pesanan <strong>{{ $pesanan['kode'] }}</strong> akan dibatalkan dan stok produk dikembalikan.</p>
            <textarea name="notes" rows="2" maxlength="500" class="form-control"
                      placeholder="Alasan pembatalan (opsional)"></textarea>
        </form>
        <x-slot:footer>
            <button type="button" class="btn-ipk btn-ipk--outline btn-ipk--sm" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" form="formBatalkanPesanan" class="btn-ipk btn-ipk--danger btn-ipk--sm">Ya, Batalkan</button>
        </x-slot:footer>
    </x-modal>
@endif
@endsection