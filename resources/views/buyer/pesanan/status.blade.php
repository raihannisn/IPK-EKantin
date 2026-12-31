@extends('layouts.buyer')

@section('title', 'Status Pesanan')
@section('nav_active', 'pesanan')

@push('styles')
    <link href="{{ asset('assets/css/status.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/checkout.css') }}" rel="stylesheet">
@endpush

@section('buyer')
@php
    // ===== DATA CONTOH. Saat preview, ganti status lewat alamat: /pesanan?status=menunggu|proses|selesai|dibatalkan =====
    $pesanan = $pesanan ?? [
        'kode'      => 'IPK-20261227-001',
        'kode_ambil' => 'A-017',
        'kantin'    => 'Kedai Bu Inah',
        'status'    => request('status', 'proses'),
        'alasan'    => 'Stok menu habis.',
        'total'     => 29000,
        'biaya'     => 1000,
        'struk_url' => null,
        'items'     => [
            ['nama' => 'Nasi Goreng Ayam', 'harga' => 18000, 'qty' => 1, 'status' => 'Diproses', 'gambar' => null],
            ['nama' => 'Es Teh Manis',     'harga' => 5000,  'qty' => 2, 'status' => 'Selesai',  'gambar' => null],
        ],
        'riwayat'   => [
            ['waktu' => '27 Des 2026, 17.20', 'teks' => 'Pesanan sedang dibuat oleh kantin'],
            ['waktu' => '27 Des 2026, 17.12', 'teks' => 'Pesanan dikonfirmasi kantin'],
            ['waktu' => '27 Des 2026, 17.10', 'teks' => 'Pembayaran diterima'],
            ['waktu' => '27 Des 2026, 17.05', 'teks' => 'Pesanan dibuat'],
        ],
    ];

    $status  = $pesanan['status'];
    // 0 = menunggu, 1 = proses, 3 = semua tahap selesai
    $tahap   = ['menunggu' => 0, 'proses' => 1, 'selesai' => 3][$status] ?? 0;
    $label   = ['menunggu' => 'Menunggu Konfirmasi', 'proses' => 'Dalam Proses', 'selesai' => 'Pesanan Selesai', 'dibatalkan' => 'Dibatalkan'][$status] ?? '-';
    $varian  = ['menunggu' => 'pending', 'proses' => 'process', 'selesai' => 'success', 'dibatalkan' => 'danger'][$status] ?? 'neutral';
    $varianItem = ['Menunggu' => 'pending', 'Diproses' => 'process', 'Selesai' => 'success', 'Dibatalkan' => 'danger'];
@endphp

<h1 class="page-title">Status Pesanan</h1>
<p class="page-subtitle">Pantau pesananmu di sini.</p>

<div class="row g-4">

    {{-- ===== KIRI: status, item, riwayat ===== --}}
    <div class="col-lg-8">
        <section class="card-ipk">
            <div class="order-head">
                <div>
                    <h2 class="order-head__code">{{ $pesanan['kode'] }}</h2>
                    <p class="order-head__sub">{{ $pesanan['kantin'] }}</p>
                </div>
                <x-badge :variant="$varian">{{ $label }}</x-badge>
            </div>

            @if ($status === 'dibatalkan')
                <div class="cancel-card">
                    <i class="bi bi-x-circle-fill"></i>
                    <div>
                        <strong>Pesanan dibatalkan</strong>
                        <small>{{ $pesanan['alasan'] ?? 'Pesanan ini tidak dapat diproses.' }}</small>
                    </div>
                </div>
            @else
                <x-status-timeline :current="$tahap" />
            @endif

            
            @if (! empty($pesanan['kode_ambil']) && in_array($status, ['proses', 'selesai'], true))
                <div class="pickup-code">
                    <small>Kode pengambilan</small>
                    <strong>{{ $pesanan['kode_ambil'] }}</strong>
                    <span>Tunjukkan kode ini saat mengambil pesananmu di kantin.</span>
                </div>
            @endif
        </section>

        <x-side-card title="Item pesanan" icon="bi-bag" class="mt-3">
            @foreach ($pesanan['items'] as $i)
                <div class="item-row">
                    <div class="thumb-ipk">
                        @if (! empty($i['gambar']))<img src="{{ asset($i['gambar']) }}" alt="{{ $i['nama'] }}">@endif
                    </div>
                    <div class="item-row__body">
                        <strong>{{ $i['nama'] }}</strong>
                        <small>{{ $i['qty'] }}x</small>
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

    {{-- ===== KANAN: struk ===== --}}
    <div class="col-lg-4">
        <x-side-card title="Struk Pesanan" icon="bi-receipt">
            <div class="summary-row"><span>Biaya layanan</span><span>Rp{{ number_format($pesanan['biaya'], 0, ',', '.') }}</span></div>
            <div class="summary-row summary-row--total">
                <span>Total</span><span>Rp{{ number_format($pesanan['total'], 0, ',', '.') }}</span>
            </div>

            <div class="mt-3">
                @if ($pesanan['struk_url'])
                    <x-button variant="gradient" :href="$pesanan['struk_url']" block>
                        <i class="bi bi-download me-1"></i> Unduh struk
                    </x-button>
                @else
                    <button type="button" class="btn-ipk btn-ipk--outline w-100" disabled>
                        <i class="bi bi-download me-1"></i> Struk belum tersedia
                    </button>
                    <p class="summary-note">Struk muncul setelah pembayaran dikonfirmasi.</p>
                @endif
            </div>
        </x-side-card>

        <div class="d-grid mt-3">
            <x-button variant="outline" :href="url('/riwayat')">Lihat Riwayat Pesanan</x-button>
        </div>
    </div>
</div>
@endsection