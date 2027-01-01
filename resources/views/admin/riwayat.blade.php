<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat - IPK</title>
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

        .no {
            background: #fde4e2;
            color: #b42318
        }

        .history li {
            flex-wrap: wrap
        }

        .nav-pills {
            --bs-nav-pills-link-active-bg: var(--main);
            --bs-nav-link-color: var(--ink);
            --bs-nav-link-hover-color: var(--main)
        }

        .chip {
            border: 0;
            border-radius: 50px;
            padding: 8px 18px;
            background: #fff;
            color: var(--ink);
            font-weight: 600
        }

        .chip.on {
            background: var(--main);
            color: #fff
        }

        .promo {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            background: #fff;
            border: 1px solid #e5e2dc;
            border-radius: 20px;
            padding: 16px;
            margin-bottom: 12px
        }

        .thumb {
            width: 64px;
            height: 64px;
            border-radius: 10px;
            background: #d9d9d9;
            object-fit: cover;
            flex: none
        }

        .info-p {
            flex: 1;
            min-width: 140px
        }

        .info-p small {
            display: block
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            margin-left: auto
        }

        .banner {
            display: block;
            width: 100%;
            height: 140px;
            border-radius: 12px;
            background: #d9d9d9;
            object-fit: cover;
            margin-bottom: 8px
        }

        .change-row {
            background: #fff3ec;
            border-radius: 12px;
            padding: 10px 12px
        }

        .form-check-input:checked {
            background-color: var(--main);
            border-color: var(--main)
        }
    </style>
</head>

<body>
    @php
        $reportSummary = $reportSummary ?? [];
        $orders = $orders ?? collect();
        $filters = $filters ?? [];
        $roleName = auth()->user()?->role?->name ?? 'Admin';
    @endphp
    <header class="top">
        <a class="logo" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}"
                alt="IPK" onerror="this.replaceWith('IPK')"><small>Info Perut<br>Kenyang Kamu!</small></a>
        <nav class="d-none d-lg-flex">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.analytics') }}">Analisis</a>
            <a href="{{ route('admin.products.index') }}">Produk</a>
            <a href="{{ route('admin.users.index') }}">Pengguna</a>
            <a href="{{ route('admin.promotions.index') }}">Promosi</a>
            <a class="on" href="{{ route('admin.history') }}">Riwayat</a>
        </nav>
        <button class="user" data-bs-toggle="offcanvas" data-bs-target="#side" aria-label="Buka menu"><b>☰</b><span
                class="d-none d-sm-block">{{ auth()->user()?->name ?? 'Admin' }}<small>{{ $roleName }}</small></span><i></i></button>
    </header>
    <aside class="offcanvas offcanvas-end" id="side" tabindex="-1">
        <div class="offcanvas-body d-flex flex-column text-center">
            <button class="btn-close ms-auto" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            <div class="avatar"></div>
            <b>{{ auth()->user()?->name ?? 'Admin' }}</b><small>{{ $roleName }}</small>
            <nav class="side">
                <a href="{{ route('admin.dashboard') }}">Dashboard<span>›</span></a>
                <a href="{{ route('admin.analytics') }}">Analisis<span>›</span></a>
                <a href="{{ route('admin.products.index') }}">Produk<span>›</span></a>
                <a href="{{ route('admin.users.index') }}">Pengguna<span>›</span></a>
                <a href="{{ route('admin.promotions.index') }}">Promosi<span>›</span></a>
                <a class="on" href="{{ route('admin.history') }}">Riwayat<span>›</span></a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="btn btn-light text-danger rounded-pill w-100">Keluar</button>
            </form>
            <small class="mt-2">IPK · Info Perut Kenyang · v1.0</small>
        </div>
    </aside>
    <main class="container-xl py-4">
        <h1>Laporan Transaksi</h1>
        <p class="muted">Riwayat pesanan dan pembayaran sesuai filter yang dipilih.</p>
        <div class="row g-3 mb-3">
            <div class="col-6 col-lg-3">
                <div class="box h-100">Total pesanan<strong>{{ data_get($reportSummary, 'orders_count', 0) }}</strong></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="box h-100">Pembayaran lunas<strong>{{ data_get($reportSummary, 'paid_count', 0) }}</strong></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="box h-100">Menunggu pembayaran<strong>{{ data_get($reportSummary, 'pending_count', 0) }}</strong></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="box h-100">Total pembayaran lunas<strong>{{ data_get($reportSummary, 'revenue_formatted', 'Rp0') }}</strong></div>
            </div>
        </div>
        <form method="GET" action="{{ route('admin.history') }}" class="box mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-xl-3">
                    <label class="form-label" for="orderSearch">Nomor order</label>
                    <input id="orderSearch" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control"
                        placeholder="Cari nomor order">
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label" for="dateFrom">Dari tanggal</label>
                    <input id="dateFrom" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control">
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label" for="dateTo">Sampai tanggal</label>
                    <input id="dateTo" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control">
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label" for="orderStatus">Status pesanan</label>
                    <select id="orderStatus" name="order_status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (['waiting_payment' => 'Menunggu pembayaran', 'confirmed' => 'Dikonfirmasi', 'processing' => 'Diproses', 'ready' => 'Siap diambil', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['order_status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label" for="paymentStatus">Status pembayaran</label>
                    <select id="paymentStatus" name="payment_status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (['pending' => 'Menunggu', 'paid' => 'Lunas', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa', 'refunded' => 'Dikembalikan'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['payment_status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label" for="paymentMethod">Metode pembayaran</label>
                    <select id="paymentMethod" name="payment_method" class="form-select">
                        <option value="">Semua metode</option>
                        <option value="qris" @selected(($filters['payment_method'] ?? '') === 'qris')>QRIS</option>
                        <option value="cash" @selected(($filters['payment_method'] ?? '') === 'cash')>Tunai</option>
                    </select>
                </div>
                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn-main">Terapkan filter</button>
                    <a href="{{ route('admin.history') }}" class="btn btn-outline-secondary rounded-pill">Reset</a>
                    <a href="{{ route('admin.history.export', request()->query()) }}" class="btn btn-outline-success rounded-pill">Export CSV</a>
                </div>
            </div>
        </form>
        <div class="table-responsive box p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="p-3">Nomor order</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status pembayaran</th>
                        <th>Status pesanan</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php($payment = $order->payments->first())
                        <tr>
                            <td class="p-3 fw-semibold">{{ $order->order_number }}</td>
                            <td>{{ $order->user?->name ?? '—' }}</td>
                            <td>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                            <td>{{ $payment?->payment_method === 'qris' ? 'QRIS' : ($payment?->payment_method === 'cash' ? 'Tunai' : '—') }}</td>
                            <td>{{ $payment?->payment_status ? ucfirst($payment->payment_status) : '—' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $order->order_status)) }}</td>
                            <td>{{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H.i') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted p-4">Tidak ada transaksi yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($orders, 'links'))
            <div class="mt-3">{{ $orders->withQueryString()->links() }}</div>
        @endif
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
