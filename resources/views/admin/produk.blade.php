<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk - IPK</title>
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
        $products = $products ?? collect();
        $categories = $categories ?? collect();
        $canteens = $canteens ?? collect();
    @endphp
    <header class="top">
        <a class="logo" href="{{ url('/admin/dashboard') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}"
                alt="IPK" onerror="this.replaceWith('IPK')"><small>Info Perut<br>Kenyang Kamu!</small></a>
        <nav class="d-none d-lg-flex"><a class="" href="{{ url('/admin/dashboard') }}">Dashboard</a><a
                class="" href="{{ url('/admin/analisis') }}">Analisis</a><a class="on"
                href="{{ url('/admin/produk') }}">Produk</a><a class=""
                href="{{ url('/admin/pengguna') }}">Pengguna</a><a class=""
                href="{{ url('/admin/promosi') }}">Promosi</a><a class=""
                href="{{ url('/admin/riwayat') }}">Riwayat</a></nav>
        <button class="user" data-bs-toggle="offcanvas" data-bs-target="#side" aria-label="Buka menu"><b>☰</b><span
                class="d-none d-sm-block">{{ auth()->user()?->name ?? 'Nama akun belum tersedia' }}<small>{{ auth()->user()?->role ?? 'Peran belum tersedia' }}</small></span><i></i></button>
    </header>
    <aside class="offcanvas offcanvas-end" id="side" tabindex="-1">
        <div class="offcanvas-body d-flex flex-column text-center">
            <button class="btn-close ms-auto" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            <div class="avatar"></div>
            <b>{{ auth()->user()?->name ?? 'Nama akun belum tersedia' }}</b><small>{{ auth()->user()?->role ?? 'Peran belum tersedia' }}</small>
            <nav class="side"><a class="" href="{{ url('/admin/dashboard') }}">Dashboard<span>›</span></a><a
                    class="" href="{{ url('/admin/analisis') }}">Analisis<span>›</span></a><a class="on"
                    href="{{ url('/admin/produk') }}">Produk<span>›</span></a><a class=""
                    href="{{ url('/admin/pengguna') }}">Pengguna<span>›</span></a><a class=""
                    href="{{ url('/admin/promosi') }}">Promosi<span>›</span></a><a class=""
                    href="{{ url('/admin/riwayat') }}">Riwayat<span>›</span></a></nav>
            <button class="btn btn-light text-danger rounded-pill mt-auto">Keluar</button><small class="mt-2">IPK ·
                Info Perut Kenyang · v1.0</small>
        </div>
    </aside>
    <main class="container-xl py-4">
        <div class="row g-3">
            <div class="col-lg-8">
                <h1>Daftar Produk</h1>
                <form method="GET" action="{{ url('/admin/produk') }}" class="row g-2 mb-3">
                    <div class="col-md-8">
                        <label class="visually-hidden" for="productSearch">Cari nama atau kode produk</label>
                        <input id="productSearch" name="q" value="{{ request('q') }}"
                            class="form-control rounded-pill" placeholder="Cari produk atau kode">
                    </div>
                    <div class="col-md-3">
                        <label class="visually-hidden" for="productCategory">Filter kategori</label>
                        <select id="productCategory" name="category" class="form-select rounded-pill">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ data_get($category, 'id') }}" @selected((string) request('category') === (string) data_get($category, 'id'))>
                                    {{ data_get($category, 'name') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1"><button class="btn-main w-100" type="submit">Cari</button></div>
                </form>
                <ul class="history">
                    @forelse ($products as $product)
                        <li>
                            <div><b>{{ data_get($product, 'name', 'Nama produk belum tersedia') }}</b>
                                <small>{{ data_get($product, 'category.name', 'Kategori belum tersedia') }} ·
                                    {{ data_get($product, 'code', 'Kode belum tersedia') }} ·
                                    {{ data_get($product, 'canteen.name', 'Kantin belum ditentukan') }}</small>
                            </div>
                            <div class="ms-auto d-flex align-items-center gap-2 flex-wrap justify-content-end">
                                <b>{{ data_get($product, 'price_formatted', 'Harga belum tersedia') }}</b>
                                <span>{{ data_get($product, 'stock', 'Stok belum tersedia') }}</span>
                                <span
                                    class="pill done">{{ data_get($product, 'status_label', 'Status belum tersedia') }}</span>
                            </div>
                        </li>
                    @empty
                        <li>
                            <div class="muted text-center p-3">Belum ada produk untuk ditampilkan.</div>
                        </li>
                    @endforelse
                </ul>
                @if (method_exists($products, 'links'))
                    {{ $products->withQueryString()->links() }}
                @endif
            </div>
            <div class="col-lg-4">
                <div class="box mb-3">
                    <h2>Tambah Produk</h2>
                    <form method="POST" action="{{ url('/admin/produk') }}" enctype="multipart/form-data">
                        @csrf
                        <label for="productName" class="d-block mb-2">Nama produk<input id="productName" name="name"
                                class="form-control" type="text" required></label>
                        <label for="productCanteen" class="d-block mb-2">Kantin<select id="productCanteen"
                                name="canteen_id" class="form-select" required>
                                <option value="">Pilih kantin</option>
                                @foreach ($canteens as $canteen)
                                    <option value="{{ data_get($canteen, 'id') }}">{{ data_get($canteen, 'name') }}
                                    </option>
                                @endforeach
                            </select></label>
                        <label for="productCategoryCreate" class="d-block mb-2">Kategori<select
                                id="productCategoryCreate" name="category_id" class="form-select" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ data_get($category, 'id') }}">{{ data_get($category, 'name') }}
                                    </option>
                                @endforeach
                            </select></label>
                        <label for="productPrice" class="d-block mb-2">Harga (Rp)<input id="productPrice"
                                name="price" class="form-control" type="number" min="0" required></label>
                        <label for="productStock" class="d-block mb-2">Stok<input id="productStock" name="stock"
                                class="form-control" type="number" min="0" required></label>
                        <label for="productImage" class="d-block mb-2">Foto produk<input id="productImage"
                                name="image" class="form-control" type="file"
                                accept="image/png,image/jpeg"></label>
                        <button class="act" type="submit">Simpan Produk</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
