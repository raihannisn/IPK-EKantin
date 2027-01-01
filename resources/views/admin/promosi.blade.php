<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Promosi - IPK</title>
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
        $promotions = $promotions ?? collect();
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
            <a class="on" href="{{ route('admin.promotions.index') }}">Promosi</a>
            <a href="{{ route('admin.history') }}">Riwayat</a>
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
                <a class="on" href="{{ route('admin.promotions.index') }}">Promosi<span>›</span></a>
                <a href="{{ route('admin.history') }}">Riwayat<span>›</span></a>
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

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h1 class="m-0">Daftar Promosi</h1>
                    <a href="{{ route('admin.master.csv.promotions.export') }}" class="btn btn-light rounded-pill btn-sm">Ekspor CSV</a>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <input id="q" type="search" class="form-control rounded-pill" placeholder="Cari nama atau kode promo">
                    </div>
                    <div class="col-md-3">
                        <select id="fs" class="form-select rounded-pill" aria-label="Status">
                            <option value="">Status: Semua</option>
                            <option value="Aktif">Aktif</option>
                            <option value="Terjadwal">Terjadwal</option>
                            <option value="Berakhir">Berakhir</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="sort" class="form-select rounded-pill" aria-label="Urutkan">
                            <option value="new">Terbaru</option>
                            <option value="name">Nama A-Z</option>
                            <option value="end">Segera berakhir</option>
                        </select>
                    </div>
                </div>

                <div id="promoList"></div>
                <div class="box text-center" id="promoEmpty" hidden>
                    <h2>Promosi tidak ditemukan</h2>
                    <p class="muted mb-0">Belum ada promosi yang cocok dengan filter.</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="box">
                    <h2 id="promoFormTitle">Tambah Promosi</h2>
                    <form id="promoForm" method="POST" action="{{ route('admin.promotions.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="promoMethod" value="POST">
                        <label class="d-block mb-2">Kode promo
                            <input id="promoCode" name="code" value="{{ old('code') }}" class="form-control text-uppercase" placeholder="HEMAT10" required>
                        </label>
                        <label class="d-block mb-2">Nama promosi
                            <input id="promoName" name="name" value="{{ old('name') }}" class="form-control" required>
                        </label>
                        <label class="d-block mb-2">Deskripsi
                            <textarea id="promoDesc" name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                        </label>
                        <div class="row g-2 mb-2">
                            <label class="col-6">Jenis diskon
                                <select id="promoType" name="discount_type" class="form-select">
                                    <option value="percentage">Persen (%)</option>
                                    <option value="fixed">Potongan (Rp)</option>
                                </select>
                            </label>
                            <label class="col-6">Nilai diskon
                                <input id="promoValue" name="discount_value" type="number" min="1" value="{{ old('discount_value') }}" class="form-control" required>
                            </label>
                            <label class="col-6">Min. belanja (Rp)
                                <input id="promoMin" name="min_order_amount" type="number" min="0" value="{{ old('min_order_amount', 0) }}" class="form-control">
                            </label>
                            <label class="col-6">Maks. diskon (Rp)
                                <input id="promoMax" name="max_discount" type="number" min="0" value="{{ old('max_discount') }}" class="form-control" placeholder="Opsional">
                            </label>
                            <label class="col-6">Mulai
                                <input id="promoStart" name="start_date" type="date" value="{{ old('start_date', now()->format('Y-m-d')) }}" class="form-control" required>
                            </label>
                            <label class="col-6">Selesai
                                <input id="promoEnd" name="end_date" type="date" value="{{ old('end_date', now()->addDays(14)->format('Y-m-d')) }}" class="form-control" required>
                            </label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="promoActive" name="is_active" value="1" checked>
                            <label class="form-check-label" for="promoActive">Promosi aktif</label>
                        </div>
                        <button class="act" id="promoSubmitBtn" type="submit">Simpan Promosi</button>
                        <button type="button" id="promoCancelBtn" class="btn btn-light rounded-pill w-100 mt-2 d-none" onclick="resetPromoForm()">Batal Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <form id="promoDeleteForm" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const promotions = @json($promotions);
        const storeUrl = @json(route('admin.promotions.store'));
        const updateUrlTpl = @json(route('admin.promotions.update', '__ID__'));
        const deleteUrlTpl = @json(route('admin.promotions.destroy', '__ID__'));
        const todayStr = new Date().toLocaleDateString('sv');
        const rp = n => 'Rp' + Math.round(Number(n || 0)).toLocaleString('id-ID');
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');

        const promoStatus = p => !p.is_active ? 'Nonaktif' : p.end_date < todayStr ? 'Berakhir' : p.start_date > todayStr ? 'Terjadwal' : 'Aktif';
        const statusClass = { Aktif: 'ok', Terjadwal: 'wait', Berakhir: 'no', Nonaktif: 'done' };

        function renderPromos() {
            const q = document.getElementById('q').value.toLowerCase().trim();
            const fs = document.getElementById('fs').value;
            const sort = document.getElementById('sort').value;

            const rows = promotions
                .filter(p => (!fs || promoStatus(p) === fs) && (p.name + ' ' + p.code).toLowerCase().includes(q))
                .sort((a, b) => sort === 'name' ? a.name.localeCompare(b.name) : sort === 'end' ? a.end_date.localeCompare(b.end_date) : b.id - a.id);

            document.getElementById('promoEmpty').hidden = rows.length > 0;
            document.getElementById('promoList').innerHTML = rows.map(p => {
                const st = promoStatus(p);
                const disc = p.discount_type === 'percentage' ? p.discount_value + '%' : rp(p.discount_value);
                return `<article class="promo">
                    <div class="info-p">
                        <b>${esc(p.name)}</b>
                        <small>Kode: <b>${esc(p.code)}</b> · Diskon ${disc} · Min. ${rp(p.min_order_amount)}<br>${esc(p.start_date)} – ${esc(p.end_date)} · Dipakai ${p.orders_count}x</small>
                    </div>
                    <div class="meta">
                        <span class="pill ${statusClass[st]}">${st}</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" onclick="editPromo(${p.id})">Edit</button>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill" onclick="deletePromo(${p.id})">Hapus</button>
                    </div>
                </article>`;
            }).join('');
        }

        function editPromo(id) {
            const p = promotions.find(x => x.id === id);
            if (!p) return;
            document.getElementById('promoFormTitle').textContent = 'Edit Promosi';
            document.getElementById('promoForm').action = updateUrlTpl.replace('__ID__', p.id);
            document.getElementById('promoMethod').value = 'PUT';
            document.getElementById('promoCode').value = p.code;
            document.getElementById('promoName').value = p.name;
            document.getElementById('promoDesc').value = p.description || '';
            document.getElementById('promoType').value = p.discount_type;
            document.getElementById('promoValue').value = Math.round(p.discount_value);
            document.getElementById('promoMin').value = Math.round(p.min_order_amount || 0);
            document.getElementById('promoMax').value = p.max_discount !== null ? Math.round(p.max_discount) : '';
            document.getElementById('promoStart').value = p.start_date;
            document.getElementById('promoEnd').value = p.end_date;
            document.getElementById('promoActive').checked = Boolean(p.is_active);
            document.getElementById('promoSubmitBtn').textContent = 'Perbarui Promosi';
            document.getElementById('promoCancelBtn').classList.remove('d-none');
        }

        function resetPromoForm() {
            document.getElementById('promoFormTitle').textContent = 'Tambah Promosi';
            document.getElementById('promoForm').action = storeUrl;
            document.getElementById('promoMethod').value = 'POST';
            document.getElementById('promoForm').reset();
            document.getElementById('promoActive').checked = true;
            document.getElementById('promoSubmitBtn').textContent = 'Simpan Promosi';
            document.getElementById('promoCancelBtn').classList.add('d-none');
        }

        function deletePromo(id) {
            if (!confirm('Hapus / nonaktifkan promosi ini?')) return;
            const form = document.getElementById('promoDeleteForm');
            form.action = deleteUrlTpl.replace('__ID__', id);
            form.submit();
        }

        document.getElementById('q').addEventListener('input', renderPromos);
        document.getElementById('fs').addEventListener('change', renderPromos);
        document.getElementById('sort').addEventListener('change', renderPromos);
        renderPromos();
    </script>
</body>

</html>
