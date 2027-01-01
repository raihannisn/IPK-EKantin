<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan - IPK</title>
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
        $order = $order ?? null;
        $orderItems = data_get($order, 'items', collect());
        $allowedNextStatuses = $allowedNextStatuses ?? [];
        $roleName = auth()->user()?->role?->name ?? 'Kasir';
    @endphp
    <header class="top">
        <a class="logo" href="{{ route('cashier.dashboard') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}"
                alt="IPK" onerror="this.replaceWith('IPK')"><small>Info Perut<br>Kenyang Kamu!</small></a>
        <nav class="d-none d-lg-flex">
            <a href="{{ route('cashier.dashboard') }}">Dashboard</a>
            <a class="on" href="{{ route('cashier.orders') }}">Pesanan Masuk</a>
            <a href="{{ route('cashier.history') }}">Riwayat Pesanan</a>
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
                <a href="{{ route('cashier.dashboard') }}">Dashboard<span>›</span></a>
                <a class="on" href="{{ route('cashier.orders') }}">Pesanan Masuk<span>›</span></a>
                <a href="{{ route('cashier.history') }}">Riwayat Pesanan<span>›</span></a>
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

        @if (!$order)
            <div class="box text-center">
                <h1>Pesanan tidak tersedia</h1>
                <p class="muted">Pilih pesanan dari daftar untuk melihat detailnya.</p>
                <a class="btn-main" href="{{ route('cashier.orders') }}">Kembali ke pesanan</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <h1>Detail Pesanan</h1>
                    <p class="muted">{{ data_get($order, 'code') }} · {{ data_get($order, 'customer.name') }} ·
                        {{ data_get($order, 'payment_method_label') }}</p>
                    <a class="btn-main d-inline-block mb-3" href="{{ route('cashier.orders') }}">‹ Kembali ke Pesanan Masuk</a>
                    <div class="box mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <h2>Isi Pesanan</h2>
                            <span class="pill {{ data_get($order, 'pill_class', 'done') }}">{{ data_get($order, 'status_label') }}</span>
                        </div>
                        @forelse ($orderItems as $item)
                            <div class="line"><i></i>{{ data_get($item, 'product.name') }} ×
                                {{ data_get($item, 'quantity') }}<b class="ms-auto">{{ data_get($item, 'subtotal_formatted') }}</b></div>
                        @empty
                            <p class="muted">Rincian produk pesanan belum tersedia.</p>
                        @endforelse
                        @if (data_get($order, 'discount', 0) > 0)
                            <div class="kv text-success">
                                <span>Diskon promo</span>
                                <b>-Rp{{ number_format((float) data_get($order, 'discount'), 0, ',', '.') }}</b>
                            </div>
                        @endif
                        <div class="kv border-top pt-3"><b>Total</b><b>{{ data_get($order, 'total_formatted') }}</b></div>
                    </div>
                    <div class="box">
                        <h2>Informasi Pesanan</h2>
                        <div class="kv"><span>Dibuat</span><b>{{ data_get($order, 'created_at_formatted') }}</b></div>
                        <div class="kv"><span>Pembeli</span><b>{{ data_get($order, 'customer.name') }}</b></div>
                        <div class="kv"><span>Metode</span><b>{{ data_get($order, 'payment_method_label') }}</b></div>
                        <div class="kv"><span>Status bayar</span><b>{{ data_get($order, 'payment_status_label') }}</b></div>
                        <div class="kv"><span>Status pesanan</span><b>{{ data_get($order, 'status_label') }}</b></div>
                        <div class="kv"><span>Voucher / promo</span><b>{{ data_get($order, 'promotion.name', 'Tidak digunakan') }}</b></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="box mb-3">
                        <h2>Aksi Kasir</h2>
                        <div class="total">Total yang harus dibayar<strong>{{ data_get($order, 'total_formatted') }}</strong></div>

                        @if (data_get($order, 'payment_method') === 'cash' && data_get($order, 'status') === 'waiting_payment' && data_get($order, 'payment_status') === 'pending')
                            <form method="POST" action="{{ route('orders.pay.cash.confirm', $orderModel) }}">
                                @csrf
                                <label for="cashReceived" class="fw-semibold">Uang diterima</label>
                                <input id="cashReceived" type="number"
                                    min="{{ (int) ceil((float) data_get($order, 'total', 0)) }}"
                                    data-order-total="{{ (float) data_get($order, 'total', 0) }}"
                                    value="{{ (int) ceil((float) data_get($order, 'total', 0)) }}"
                                    class="form-control money" required>
                                <div class="change" id="cashChangeBox">
                                    <span>Kembalian</span>
                                    <b id="cashChangeText">Rp0</b>
                                </div>
                                <input type="text" name="notes" class="form-control mt-2" maxlength="500"
                                    placeholder="Catatan kasir (opsional)">
                                <button type="submit" class="act w-100 mt-3">Konfirmasi Pembayaran Tunai</button>
                            </form>
                        @elseif (data_get($order, 'payment_method') === 'qris' && data_get($order, 'payment_status') === 'pending')
                            <form method="POST" action="{{ route('orders.payment.sync', $orderModel) }}">
                                @csrf
                                <button type="submit" class="act w-100">Sinkronkan Status QRIS</button>
                            </form>
                        @endif

                        @if (in_array('completed', $allowedNextStatuses, true))
                            <form method="POST" action="{{ route('orders.status.update', $orderModel) }}" class="mt-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="act w-100">Tandai Pesanan Selesai</button>
                            </form>
                        @endif

                        @if (data_get($order, 'is_paid'))
                            <a href="{{ route('cashier.orders.receipt', $orderModel) }}"
                               class="btn btn-outline-secondary w-100 rounded-pill mt-2">Lihat &amp; Cetak Struk</a>
                        @endif

                        @if (in_array('cancelled', $allowedNextStatuses, true))
                            <form method="POST" action="{{ route('orders.cancel', $orderModel) }}" class="mt-2"
                                  onsubmit="return confirm('Batalkan pesanan ini dan kembalikan stok produk?')">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100 rounded-pill">Batalkan Pesanan</button>
                            </form>
                        @endif
                    </div>
                    <div class="box">
                        <h2>Catatan Pembeli</h2>
                        <div class="note">{{ data_get($order, 'notes', 'Tidak ada catatan dari pembeli.') }}</div>
                    </div>
                </div>
            </div>
        @endif
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const cashInput = document.getElementById('cashReceived');
        const changeText = document.getElementById('cashChangeText');
        if (cashInput && changeText) {
            const updateChange = () => {
                const total = Number(cashInput.dataset.orderTotal || 0);
                const received = Number(cashInput.value || 0);
                const change = Math.max(0, received - total);
                changeText.textContent = 'Rp' + change.toLocaleString('id-ID');
            };
            cashInput.addEventListener('input', updateChange);
            updateChange();
        }
    </script>
</body>

</html>
