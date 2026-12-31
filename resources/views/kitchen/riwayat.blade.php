<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Pesanan - IPK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --main: #c2410c;
            --bg: #f9f6f1;
            --ink: #1f2933;
            --mute: #66707a
        }

        body {
            background: var(--bg);
            color: var(--ink);
            font-family: Poppins, sans-serif;
            font-size: 14px
        }

        h1 {
            font-weight: 600;
            font-size: 28px
        }

        h2 {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 12px
        }

        .muted,
        small {
            color: var(--mute)
        }

        a {
            text-decoration: none
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 8px 5%;
            box-shadow: 0 3px 5px #0004;
            min-height: 78px
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            font-size: 32px;
            color: var(--main)
        }

        .logo img {
            height: 52px
        }

        .logo small {
            font-size: 11px;
            font-style: italic;
            font-weight: 400
        }

        .top nav {
            gap: 24px
        }

        .top nav a {
            color: var(--ink)
        }

        .top nav a.on {
            font-weight: 700
        }

        .user {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 0;
            background: none;
            text-align: right;
            font-weight: 600
        }

        .user b {
            font-size: 30px
        }

        .user small {
            display: block;
            font-weight: 400
        }

        .user i,
        .avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #d9d9d9
        }

        .avatar {
            width: 100px;
            height: 100px;
            margin: 24px auto 8px;
            flex: none
        }

        .offcanvas {
            --bs-offcanvas-width: 290px;
            background: #e9e9e9
        }

        .side {
            margin-top: 24px;
            text-align: left
        }

        .side a {
            display: flex;
            justify-content: space-between;
            padding: 12px;
            border-radius: 12px;
            color: var(--ink)
        }

        .side a.on {
            background: #fde8da;
            color: #a8350a;
            font-weight: 600
        }

        .box {
            background: #fff;
            border-radius: 20px;
            padding: 20px
        }

        strong {
            display: block;
            font-size: 28px
        }

        em {
            font-style: normal;
            font-weight: 600;
            color: #18703f;
            font-size: 13px
        }

        em.warn {
            color: #96640c
        }

        .lane {
            background: #f6f3ec;
            border-radius: 16px;
            padding: 14px;
            margin-bottom: 12px
        }

        .lane h2 {
            display: flex;
            justify-content: space-between
        }

        .order {
            background: #fff;
            border: 1px solid #e5e2dc;
            border-radius: 16px;
            padding: 14px;
            height: 100%
        }

        .order p {
            margin: 6px 0
        }

        .order a {
            font-weight: 600;
            color: #0a2f9c
        }

        .act,
        .btn-main {
            background: var(--main);
            color: #fff;
            border: 0;
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 600
        }

        .act {
            width: 100%;
            margin-top: 10px
        }

        .act:disabled {
            background: #d9d9d9;
            color: var(--mute)
        }

        .pill {
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
            height: fit-content
        }

        .wait {
            background: #fff3c4;
            color: #8a5a00
        }

        .ok {
            background: #ddf5e6;
            color: #18703f
        }

        .done {
            background: #eeebe6;
            color: var(--mute)
        }

        .line {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px
        }

        .line i {
            width: 46px;
            height: 46px;
            border-radius: 8px;
            background: #d9d9d9
        }

        .kv {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 10px
        }

        .total,
        .change {
            background: #f6f3ec;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px
        }

        .change {
            display: flex;
            justify-content: space-between;
            background: #ddf5e6;
            color: #18703f;
            margin-top: 12px
        }

        .money {
            border: 2px solid var(--main);
            font-size: 20px;
            font-weight: 700
        }

        .note {
            border: 1px solid #ddd;
            border-radius: 14px;
            padding: 12px;
            min-height: 110px
        }

        .history {
            list-style: none;
            padding: 0;
            background: #fff;
            border-radius: 20px
        }

        .history li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-bottom: 1px solid #ddd
        }

        .history small {
            display: block
        }

        .history li.d-none {
            display: none !important
        }

        .bar {
            height: 12px;
            border-radius: 9px;
            background: #f5b79a
        }

        .bar i {
            display: block;
            width: 50%;
            height: 100%;
            background: var(--main);
            border-radius: 9px
        }

        .pagination {
            --bs-pagination-color: var(--ink);
            --bs-pagination-active-bg: var(--main);
            --bs-pagination-active-border-color: var(--main)
        }
    </style>
</head>

<body>
    @php
        $orders = $orders ?? collect();
        $kitchenSummary = $kitchenSummary ?? [];
        $paymentBreakdown = $paymentBreakdown ?? collect();
        $totalRevenue = $totalRevenue ?? null;
    @endphp
    <header class="top">
        <a class="logo" href="{{ url('/kitchen/antrean') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}"
                alt="IPK" onerror="this.replaceWith('IPK')"><small>Info Perut<br>Kenyang Kamu!</small></a>
        <nav class="d-none d-lg-flex"><a class="" href="{{ url('/kitchen/antrean') }}">Antrean</a><a
                class="" href="{{ url('/kitchen/detail') }}">Pesanan Masuk</a><a class="on"
                href="{{ url('/kitchen/riwayat') }}">Riwayat Pesanan</a></nav>
        <button class="user" data-bs-toggle="offcanvas" data-bs-target="#side" aria-label="Buka menu"><b>☰</b><span
                class="d-none d-sm-block">{{ auth()->user()?->name ?? 'Nama akun belum tersedia' }}<small>{{ auth()->user()?->role ?? 'Peran belum tersedia' }}</small></span><i></i></button>
    </header>
    <aside class="offcanvas offcanvas-end" id="side" tabindex="-1">
        <div class="offcanvas-body d-flex flex-column text-center">
            <button class="btn-close ms-auto" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            <div class="avatar"></div>
            <b>{{ auth()->user()?->name ?? 'Nama akun belum tersedia' }}</b><small>{{ auth()->user()?->role ?? 'Peran belum tersedia' }}</small>
            <nav class="side"><a class="" href="{{ url('/kitchen/antrean') }}">Antrean<span>›</span></a><a
                    class="" href="{{ url('/kitchen/detail') }}">Pesanan Masuk<span>›</span></a><a class="on"
                    href="{{ url('/kitchen/riwayat') }}">Riwayat Pesanan<span>›</span></a></nav>
            <button class="btn btn-light text-danger rounded-pill mt-auto">Keluar</button><small class="mt-2">IPK ·
                Info Perut Kenyang · v1.0</small>
        </div>
    </aside>
    <main class="container-xl py-4">
        <div class="row g-4">
            <div class="col-lg-8">
                <h1>Riwayat Pesanan</h1>
                <p class="muted">Pesanan yang sudah selesai di Kantin Pusat.</p>
                <ul class="history">
                    @forelse ($orders as $order)
                        <li>
                            <div><b>{{ data_get($order, 'code', 'Kode pesanan tidak tersedia') }}</b>
                                <small>{{ data_get($order, 'items_summary', 'Rincian item tidak tersedia') }}</small>
                            </div>
                            <span
                                class="ms-auto muted">{{ data_get($order, 'completed_at_formatted', 'Waktu tidak tersedia') }}</span>
                            <b>{{ data_get($order, 'preparation_duration', 'Durasi belum tersedia') }}</b>
                            <span
                                class="pill done">{{ data_get($order, 'status_label', 'Status tidak tersedia') }}</span>
                        </li>
                    @empty
                        <li>
                            <div class="muted text-center p-3">Belum ada riwayat pesanan.</div>
                        </li>
                    @endforelse
                </ul>
                <p id="empty" class="muted text-center" hidden>Tidak ada pesanan yang cocok. Coba ganti filter.</p>
                @if (method_exists($orders, 'links'))
                    {{ $orders->withQueryString()->links() }}
                @endif
            </div>
            <div class="col-lg-4">
                <div class="d-flex flex-wrap gap-2 mb-3"><button class="btn-main">Ekspor Laporan</button><select
                        id="fm" class="form-select w-auto rounded-pill" aria-label="Semua metode">
                        <option value="">Semua metode</option>
                        <option>QRIS</option>
                        <option>Tunai</option>
                    </select><select id="fk" class="form-select w-auto rounded-pill" aria-label="Semua kategori">
                        <option value="">Semua kategori</option>
                        <option>Makanan</option>
                        <option>Minuman</option>
                        <option>Cemilan</option>
                    </select></div>
                <div class="box mb-3">
                    <h2>Ringkasan Hari Ini</h2>
                    <div class="kv"><span>Pesanan
                            selesai</span><b>{{ data_get($kitchenSummary, 'completed_count', 'Belum tersedia') }}</b>
                    </div>
                    <div class="kv"><span>Rata-rata
                            proses</span><b>{{ data_get($kitchenSummary, 'average_duration', 'Belum tersedia') }}</b>
                    </div>
                    <div class="kv">
                        <span>Tercepat</span><b>{{ data_get($kitchenSummary, 'fastest_duration', 'Belum tersedia') }}</b>
                    </div>
                </div>
                <div class="box mb-3">
                    <h2>Metode pembayaran</h2>
                    @forelse ($paymentBreakdown as $payment)
                        <div class="kv">
                            <b>{{ data_get($payment, 'method_label') }}</b><span>{{ data_get($payment, 'percentage') }}%</span>
                        </div>
                    @empty
                        <p class="muted mb-0">Data metode pembayaran belum tersedia.</p>
                    @endforelse
                </div>
                <div class="box">
                    <div class="d-flex justify-content-between">
                        <h2>Total Pendapatan</h2>
                    </div><strong>{{ $totalRevenue ?? 'Belum tersedia' }}</strong>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script></script>
</body>

</html>
