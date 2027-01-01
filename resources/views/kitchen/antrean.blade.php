<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Antrean Dapur - IPK</title>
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
        $ordersByStatus = $ordersByStatus ?? null;
        $kitchenSummary = $kitchenSummary ?? [];
        $roleName = auth()->user()?->role?->name ?? 'Petugas Dapur';
        $orderStatusGroups = [
            'pending'    => ['title' => 'Perlu Diproses', 'next' => 'processing', 'btn' => 'Mulai Masak'],
            'processing' => ['title' => 'Sedang Dimasak', 'next' => 'ready',      'btn' => 'Tandai Siap Diambil'],
            'ready'      => ['title' => 'Siap Diambil',   'next' => 'completed',  'btn' => 'Selesai Diambil'],
        ];
    @endphp
    <header class="top">
        <a class="logo" href="{{ route('kitchen.queue') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}"
                alt="IPK" onerror="this.replaceWith('IPK')"><small>Info Perut<br>Kenyang Kamu!</small></a>
        <nav class="d-none d-lg-flex">
            <a class="on" href="{{ route('kitchen.queue') }}">Antrean</a>
            <a href="{{ route('kitchen.detail') }}">Detail Pesanan</a>
            <a href="{{ route('kitchen.history') }}">Riwayat Pesanan</a>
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
                <a class="on" href="{{ route('kitchen.queue') }}">Antrean<span>›</span></a>
                <a href="{{ route('kitchen.detail') }}">Detail Pesanan<span>›</span></a>
                <a href="{{ route('kitchen.history') }}">Riwayat Pesanan<span>›</span></a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="btn btn-light text-danger rounded-pill w-100">Keluar</button>
            </form>
            <small class="mt-2">IPK · Info Perut Kenyang · v1.0</small>
        </div>
    </aside>
    <main class="container-xl py-4">
        @if (session('success'))
            <div class="alert alert-success rounded-4 py-2 px-3">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger rounded-4 py-2 px-3">{{ $errors->first() }}</div>
        @endif

        <h1>Antrean Dapur</h1>
        <p class="muted">Pesanan berbayar yang perlu disiapkan secara berurutan (FIFO).</p>
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="box h-100">Perlu diproses<strong>{{ data_get($kitchenSummary, 'pending_count', 0) }}</strong><em class="warn">menunggu dimasak</em></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="box h-100">Sedang dimasak<strong>{{ data_get($kitchenSummary, 'processing_count', 0) }}</strong><em>sekarang</em></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="box h-100">Siap diambil<strong>{{ data_get($kitchenSummary, 'ready_count', 0) }}</strong><em>menunggu konsumen</em></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="box h-100">Selesai hari ini<strong>{{ data_get($kitchenSummary, 'completed_today_count', 0) }}</strong><em>{{ data_get($kitchenSummary, 'average_duration', '-') }}</em></div>
            </div>
        </div>

        @foreach ($orderStatusGroups as $status => $cfg)
            @php
                $statusOrders = data_get($ordersByStatus, $status);
            @endphp
            <section class="lane">
                <h2>{{ $cfg['title'] }}<span>{{ is_countable($statusOrders) ? count($statusOrders) : 0 }}</span></h2>
                <div class="row g-2">
                    @forelse ($statusOrders ?? [] as $order)
                        <div class="col-12 col-sm-6 col-lg-3">
                            <article class="order d-flex flex-column">
                                <div class="d-flex justify-content-between">
                                    <b>{{ data_get($order, 'code') }}</b>
                                    <a href="{{ route('kitchen.detail', ['order' => data_get($order, 'id')]) }}">Detail</a>
                                </div>
                                <small>{{ data_get($order, 'customer_name') }}</small>
                                <p>{{ data_get($order, 'items_summary') }}</p>
                                @if (data_get($order, 'notes'))
                                    <small class="text-danger">Catatan: {{ data_get($order, 'notes') }}</small>
                                @endif
                                <small class="mt-auto">{{ data_get($order, 'age_label') }}</small>
                                <form method="POST" action="{{ route('orders.status.update', data_get($order, 'id')) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $cfg['next'] }}">
                                    <button type="submit" class="act">{{ $cfg['btn'] }}</button>
                                </form>
                            </article>
                        </div>
                    @empty
                        <div class="col-12"><p class="muted mb-0">Tidak ada pesanan pada tahap ini.</p></div>
                    @endforelse
                </div>
            </section>
        @endforeach
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
