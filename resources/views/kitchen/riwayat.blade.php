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
        $categories = $categories ?? collect();
        $kitchenSummary = $kitchenSummary ?? [];
        $paymentBreakdown = $paymentBreakdown ?? collect();
        $totalRevenue = $totalRevenue ?? 'Rp0';
        $roleName = auth()->user()?->role?->name ?? 'Petugas Dapur';
    @endphp
    <header class="top">
        <a class="logo" href="{{ route('kitchen.queue') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}"
                alt="IPK" onerror="this.replaceWith('IPK')"><small>Info Perut<br>Kenyang Kamu!</small></a>
        <nav class="d-none d-lg-flex">
            <a href="{{ route('kitchen.queue') }}">Antrean</a>
            <a href="{{ route('kitchen.detail') }}">Detail Pesanan</a>
            <a class="on" href="{{ route('kitchen.history') }}">Riwayat Pesanan</a>
        </nav>
        <button class="user" data-bs-toggle="offcanvas" data-bs-target="#side" aria-label="Buka menu"><b>☰</b><span
                class="d-none d-sm-block">{{ auth()->user()?->name ?? 'Nama akun' }}<small>{{ $roleName }}</small></span><i></i></button>
    </header>
    <aside class="offcanvas offcanvas-end" id="side" tabindex="-1">
        <div class="offcanvas-body d-flex flex-column text-center">
            <button class="btn-close ms-auto" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            <div class="avatar"></div>
            <b>{{ auth()->user()?->name ?? 'Nama akun' }}</b><small>{{ $roleName }}</small>
            <nav class="side">
                <a href="{{ route('kitchen.queue') }}">Antrean<span>›</span></a>
                <a href="{{ route('kitchen.detail') }}">Detail Pesanan<span>›</span></a>
                <a class="on" href="{{ route('kitchen.history') }}">Riwayat Pesanan<span>›</span></a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="btn btn-light text-danger rounded-pill w-100">Keluar</button>
            </form>
            <small class="mt-2">IPK · Info Perut Kenyang · v1.0</small>
        </div>
    </aside>
    <main class="container-xl py-4">
        <div class="row g-4">
            <div class="col-lg-8">
                <h1>Riwayat Pesanan</h1>
                <p class="muted">Pesanan yang sudah selesai diproses dapur.</p>
                <ul class="history">
                    @forelse ($orders as $order)
                        <li>
                            <div><b>{{ data_get($order, 'code') }}</b>
                                <small>{{ data_get($order, 'items_summary') }}</small>
                            </div>
                            <span class="ms-auto muted">{{ data_get($order, 'completed_at_formatted') }}</span>
                            <b>{{ data_get($order, 'preparation_duration') }}</b>
                            <span class="pill done">{{ data_get($order, 'status_label') }}</span>
                        </li>
                    @empty
                        <li><div class="muted text-center p-3 w-100">Belum ada riwayat pesanan selesai.</div></li>
                    @endforelse
                </ul>
                @if (method_exists($orders, 'links'))
                    <div class="mt-3">{{ $orders->withQueryString()->links() }}</div>
                @endif
            </div>
            <div class="col-lg-4">
                <form method="GET" action="{{ route('kitchen.history') }}" class="d-flex flex-wrap gap-2 mb-3">
                    <select name="method" class="form-select w-auto rounded-pill" aria-label="Semua metode" onchange="this.form.submit()">
                        <option value="">Semua metode</option>
                        <option value="qris" @selected(request('method') === 'qris')>QRIS</option>
                        <option value="cash" @selected(request('method') === 'cash')>Tunai</option>
                    </select>
                    <select name="category_id" class="form-select w-auto rounded-pill" aria-label="Semua kategori" onchange="this.form.submit()">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int) request('category_id') === $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </form>
                <div class="box mb-3">
                    <h2>Ringkasan Hari Ini</h2>
                    <div class="kv"><span>Pesanan selesai</span><b>{{ data_get($kitchenSummary, 'completed_count', 0) }}</b></div>
                    <div class="kv"><span>Rata-rata proses</span><b>{{ data_get($kitchenSummary, 'average_duration', '-') }}</b></div>
                    <div class="kv"><span>Tercepat</span><b>{{ data_get($kitchenSummary, 'fastest_duration', '-') }}</b></div>
                </div>
                <div class="box mb-3">
                    <h2>Metode pembayaran hari ini</h2>
                    @forelse ($paymentBreakdown as $payment)
                        <div class="kv">
                            <b>{{ data_get($payment, 'method_label') }}</b><span>{{ data_get($payment, 'percentage') }}%</span>
                        </div>
                    @empty
                        <p class="muted mb-0">Belum ada pembayaran hari ini.</p>
                    @endforelse
                </div>
                <div class="box">
                    <h2>Pendapatan Hari Ini</h2>
                    <strong>{{ $totalRevenue }}</strong>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
