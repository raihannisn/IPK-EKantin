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
        $hasPromotionData = isset($promotions);
        $promotions = $promotions ?? collect();
        $canteens = $canteens ?? collect();
        $categories = $categories ?? collect();
    @endphp
    <header class="top">
        <a class="logo" href="{{ url('/admin/dashboard') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}"
                alt="IPK" onerror="this.replaceWith('IPK')"><small>Info Perut<br>Kenyang Kamu!</small></a>
        <nav class="d-none d-lg-flex"><a class="" href="{{ url('/admin/dashboard') }}">Dashboard</a><a
                class="" href="{{ url('/admin/analisis') }}">Analisis</a><a class=""
                href="{{ url('/admin/produk') }}">Produk</a><a class=""
                href="{{ url('/admin/pengguna') }}">Pengguna</a><a class="on"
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
                    class="" href="{{ url('/admin/analisis') }}">Analisis<span>›</span></a><a class=""
                    href="{{ url('/admin/produk') }}">Produk<span>›</span></a><a class=""
                    href="{{ url('/admin/pengguna') }}">Pengguna<span>›</span></a><a class="on"
                    href="{{ url('/admin/promosi') }}">Promosi<span>›</span></a><a class=""
                    href="{{ url('/admin/riwayat') }}">Riwayat<span>›</span></a></nav>
            <button class="btn btn-light text-danger rounded-pill mt-auto">Keluar</button><small class="mt-2">IPK ·
                Info Perut Kenyang · v1.0</small>
        </div>
    </aside>

    <main class="container-xl py-4">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h1 id="title" class="m-0">Daftar Promosi</h1>
                    <div class="d-flex flex-wrap gap-2"><button class="btn btn-light rounded-pill" id="ekspor"
                            type="button">Ekspor</button><button class="btn-main" id="add" type="button">Tambah
                            Promosi</button></div>
                </div>
                <p class="muted" id="subtitle" hidden></p>
                <div class="d-flex gap-2 mb-3"><button class="chip on" id="tabList">Daftar Promosi</button><button
                        class="chip" id="tabEdit">Update Promosi</button></div>

                <section id="vList">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3" id="kantin"></div>
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-5"><input id="q" type="search"
                                class="form-control rounded-pill" placeholder="Cari promosi atau kode"
                                aria-label="Cari"></div>
                        <div class="col-4 col-md"><select id="fk" class="form-select rounded-pill"
                                aria-label="Kategori">
                                <option value="">Kategori: Semua</option>
                                @foreach ($categories as $category)
                                    <option>{{ data_get($category, 'name') }}</option>
                                @endforeach
                            </select></div>
                        <div class="col-4 col-md"><select id="fs" class="form-select rounded-pill"
                                aria-label="Status">
                                <option value="">Status: Semua</option>
                                <option>Aktif</option>
                                <option>Terjadwal</option>
                                <option>Berakhir</option>
                                <option>Nonaktif</option>
                            </select></div>
                        <div class="col-4 col-md"><select id="sort" class="form-select rounded-pill"
                                aria-label="Urutkan">
                                <option value="new">Terbaru</option>
                                <option value="name">Nama A-Z</option>
                                <option value="end">Segera berakhir</option>
                            </select></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2"><span
                            class="muted info"></span></div>
                    <div id="list"></div>
                    <div class="box text-center" id="empty" hidden>
                        <h2>{{ $hasPromotionData ? 'Promosi tidak ditemukan' : 'Data promosi belum tersedia' }}</h2>
                        <p class="muted">
                            {{ $hasPromotionData ? 'Ubah kata kunci atau filter.' : 'Daftar akan tampil setelah backend mengirimkan data.' }}
                        </p><button class="btn btn-light rounded-pill" id="reset">Hapus filter</button>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between mt-3"><span class="muted info"></span>
                        <ul class="pagination pagination-sm" id="pages"></ul>
                    </div>
                </section>

                <section id="vEdit" hidden>
                    <div class="box mb-3">
                        <h2>Informasi, Nilai Diskon, dan Gambar</h2>
                        <div id="slotEdit"></div>
                    </div>
                    <div class="box mb-3" id="adj">
                        <h2>Penyesuaian kuota · kuota sekarang <span id="now"></span></h2>
                        <div class="d-flex flex-wrap gap-2 mb-2"><button class="chip on"
                                data-m="add">Tambah</button><button class="chip"
                                data-m="sub">Kurangi</button><button class="chip" data-m="set">Atur
                                ulang</button></div>
                        <label class="d-block">Jumlah kuota<input type="number" min="0" class="form-control"
                                id="amount"></label><em id="result"></em>
                    </div>
                </section>
            </div>

            <div class="col-lg-4">
                <div class="box" id="sideAdd">
                    <h2>Tambah Promosi</h2>
                    <div id="slotSide">
                        <form id="F" method="POST" action="{{ url('/admin/promosi') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="_method" id="method" value="POST">
                            <input type="hidden" name="promotion_id" id="promotionId">
                            <label class="d-block mb-2">Nama promosi<input name="nama" class="form-control"
                                    required></label>
                            <div class="row g-2 mb-2"><label class="col-6">Kantin<select name="kantin"
                                        class="form-select" required>
                                        <option value="">Pilih kantin</option>
                                        @foreach ($canteens as $canteen)
                                            <option>{{ data_get($canteen, 'name') }}</option>
                                        @endforeach
                                    </select></label>
                                <label class="col-6">Kategori<select name="kategori" class="form-select" required>
                                        <option value="">Pilih kategori</option>
                                        @foreach ($categories as $category)
                                            <option>{{ data_get($category, 'name') }}</option>
                                        @endforeach
                                    </select></label>
                            </div>
                            <label class="d-block mb-2">Deskripsi
                                <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                            </label>
                            <div class="row g-2 mb-2"><label class="col-6">Jenis diskon<select name="jenis"
                                        class="form-select">
                                        <option value="persen">Persen (%)</option>
                                        <option value="rp">Potongan (Rp)</option>
                                    </select></label>
                                <label class="col-6">Besar diskon<input name="nilai" type="number"
                                        min="1" class="form-control" required></label>
                                <label class="col-6">Harga normal (Rp)<input name="harga" type="number"
                                        min="1" class="form-control" required></label>
                                <label class="col-6">Kuota promosi<input name="kuota" type="number"
                                        min="0" class="form-control" required></label>
                                <label class="col-6">Mulai<input name="mulai" type="date" class="form-control"
                                        required></label>
                                <label class="col-6">Selesai<input name="selesai" type="date"
                                        class="form-control" required></label>
                            </div>
                            <label class="d-block mb-2">Gambar (JPG/PNG, maks 2 MB)<input id="file"
                                    type="file" accept="image/png,image/jpeg" class="form-control"></label>
                            <div id="imgBox" hidden><img id="pv" class="img-fluid rounded-3 mb-1"
                                    alt="Pratinjau banner"><button type="button" class="btn btn-sm text-danger"
                                    id="noImg">Hapus gambar</button></div>
                            <button class="act" id="save" type="submit">Simpan Promosi</button>
                            <button type="button" class="btn btn-light rounded-pill w-100 mt-2"
                                id="cancel">Batal</button>
                        </form>
                    </div>
                </div>

                <div id="sideEdit" hidden>
                    <div class="box mb-3">
                        <h2>Perubahan Belum Disimpan</h2>
                        <div id="changes"></div>
                    </div>
                    <div class="box mb-3">
                        <h2>Pratinjau di Web Pembeli</h2>
                        <div class="order" id="preview"></div>
                    </div>
                    <div class="box">
                        <h2>Riwayat Update</h2>
                        <div id="log"></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="mForm" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title m-0" id="mTitle"></h2><button class="btn-close"
                        data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="slotModal"></div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="mDetail" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title m-0">Detail Promosi</h2><button class="btn-close" data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="detail"></div>
            </div>
        </div>
    </div>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div class="toast" id="toast" role="status">
            <div class="toast-body" id="msg"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const $ = id => document.getElementById(id),
            F = $('F'),
            E = F.elements,
            PER = 5;
        const esc = s => String(s).replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
        const day = n => {
            const d = new Date();
            d.setDate(d.getDate() + n);
            return d.toLocaleDateString('sv')
        };
        const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
        const tgl = s => new Date(s + 'T00:00').toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });

        let data = @json($promotions),
            hasPromotionData = @json($hasPromotionData),
            page = 1,
            kantin = '',
            view = 'list',
            editId = null,
            curId = data[0]?.id ?? null,
            img = '',
            mode = 'add';
        const modal = n => bootstrap.Modal.getOrCreateInstance($(n));
        const find = id => data.find(p => p.id === id),
            code = p => p.kode ?? p.code ?? 'Kode belum tersedia';
        const disc = p => p.jenis == 'persen' ? p.nilai + '%' : rp(p.nilai);
        const final = p => Math.max(0, p.jenis == 'persen' ? p.harga * (1 - p.nilai / 100) : p.harga - p.nilai);
        const status = p => !p.on ? 'Nonaktif' : p.selesai < day(0) ? 'Berakhir' : p.mulai > day(0) ? 'Terjadwal' : 'Aktif';
        const statusClass = {
            Aktif: 'ok',
            Terjadwal: 'wait',
            Berakhir: 'no',
            Nonaktif: 'done'
        };
        const stPill = p => `<span class="pill ${statusClass[status(p)]}">${status(p)}</span>`;
        const stock = p => p.kuota == 0 ? '<span class="pill no">Stok Habis</span>' : p.kuota <= 5 ?
            '<span class="pill wait">Stok Menipis</span>' : '<span class="pill ok">Stok Terpenuhi</span>';
        const thumb = (src, cls) => src ? `<img src="${src}" class="${cls}" alt="">` : `<div class="${cls}"></div>`;

        function toast(text, ok = true) {
            $('msg').textContent = (ok ? '✅ ' : '⚠️ ') + text;
            bootstrap.Toast.getOrCreateInstance($('toast')).show()
        }

        function filtered() {
            const q = $('q').value.toLowerCase().trim();
            const r = data.filter(p => (!kantin || p.kantin == kantin) && (!$('fk').value || p.kategori == $('fk').value) &&
                (!$('fs').value || status(p) == $('fs').value) && (p.nama + ' ' + code(p)).toLowerCase().includes(q));
            return r.sort((a, b) => $('sort').value == 'name' ? a.nama.localeCompare(b.nama) : $('sort').value == 'end' ? a
                .selesai.localeCompare(b.selesai) : b.id - a.id)
        }

        function render() {
            const r = filtered(),
                max = Math.max(1, Math.ceil(r.length / PER));
            page = Math.min(page, max);
            const rows = r.slice((page - 1) * PER, page * PER);
            const canteens = [...new Set(data.map(p => p.kantin).filter(Boolean))];
            $('kantin').innerHTML = '<span class="muted">Kantin</span>' + ['', ...canteens].map(k =>
                `<button class="chip ${k==kantin?'on':''}" data-k="${k}">${k||'Semua Kantin'}</button>`
            ).join('');
            $('list').innerHTML = rows.map(p =>
                `<article class="promo" data-id="${p.id}">
  ${thumb(p.img,'thumb')}
  <div class="info-p"><b>${esc(p.nama)}</b><small>Diskon ${disc(p)} · ${code(p)}<br>${tgl(p.mulai)} – ${tgl(p.selesai)}</small></div>
  <div class="meta"><span class="pill done">${p.kantin}</span><b>${rp(final(p))}</b><span>${p.kuota}</span>${stock(p)}${stPill(p)}
   <button class="btn btn-sm btn-outline-secondary rounded-pill" data-a="detail" type="button">Detail</button><button class="btn btn-sm btn-outline-secondary rounded-pill" data-a="edit" type="button">Edit</button></div></article>`
            ).join('');
            $('empty').hidden = r.length > 0;
            if (!r.length) {
                $('empty').querySelector('h2').textContent = hasPromotionData ?
                    'Promosi tidak ditemukan' :
                    'Data promosi belum tersedia';
                $('empty').querySelector('p').textContent = hasPromotionData ?
                    'Ubah kata kunci atau filter.' :
                    'Daftar akan tampil setelah backend mengirimkan data.';
            }
            document.querySelectorAll('.info').forEach(e => e.textContent = r.length ?
                `Menampilkan ${(page-1)*PER+1}-${(page-1)*PER+rows.length} dari ${r.length} promosi` : '');
            const li = (n, t, off, on) =>
                `<li class="page-item ${off?'disabled':''} ${on?'active':''}"><button class="page-link" data-p="${n}">${t}</button></li>`;
            $('pages').innerHTML = r.length ? li(page - 1, '‹', page == 1) + Array.from({
                length: max
            }, (_, i) => li(i + 1, i + 1, false, page == i + 1)).join('') + li(page + 1, '›', page == max) : '';
        }

        function setImg(src) {
            img = src;
            $('pv').src = src;
            $('imgBox').hidden = !src;
        }

        function fill(p) {
            editId = p ? p.id : null;
            F.reset();
            F.classList.remove('was-validated');
            $('method').value = p ? 'PUT' : 'POST';
            $('promotionId').value = p ? p.id : '';
            ['nama', 'kantin', 'kategori', 'deskripsi', 'jenis', 'nilai', 'harga', 'kuota', 'mulai', 'selesai'].forEach(k =>
                E[k].value = p ? p[k] : k == 'jenis' ? 'persen' : '');
            setImg(p ? p.img : '');
            $('save').textContent = p ? 'Simpan dan Perbarui Promosi' : 'Simpan Promosi';
        }
        const read = () => {
            const o = Object.fromEntries(new FormData(F));
            ['nilai', 'harga', 'kuota'].forEach(k => o[k] = +o[k]);
            o.img = img;
            return o
        };

        // Satu form dipakai di panel samping, modal, dan tab Update
        function place() {
            const p = view == 'edit' ? find(curId) : null;
            $(view == 'edit' ? 'slotEdit' : 'slotSide').append(F);
            fill(p)
        }

        function show(v) {
            if (v == 'edit' && !find(curId)) {
                if (!data.length) {
                    toast('Belum ada promosi untuk diubah', false);
                    v = 'list'
                } else curId = data[0].id
            }
            view = v;
            const ed = v == 'edit';
            $('vList').hidden = $('sideAdd').hidden = ed;
            $('vEdit').hidden = $('sideEdit').hidden = !ed;
            $('subtitle').hidden = !ed;
            $('tabList').classList.toggle('on', !ed);
            $('tabEdit').classList.toggle('on', ed);
            $('title').textContent = ed ? 'Update Promosi' : 'Daftar Promosi';
            place();
            if (ed) {
                $('amount').value = '';
                $('result').textContent = '';
                side()
            } else render();
        }

        function openForm(p) {
            $('mTitle').textContent = p ? 'Edit Promosi' : 'Tambah Promosi';
            $('slotModal').append(F);
            fill(p);
            modal('mForm').show()
        }
        $('mForm').addEventListener('hidden.bs.modal', () => {
            place();
            side()
        });

        function side() {
            const p = find(curId);
            if (!p || view != 'edit') return;
            const n = read();
            $('subtitle').textContent = `${p.nama} · ${code(p)} · ${p.kantin}`;
            $('now').textContent = p.kuota;
            const label = {
                nama: 'Nama',
                kantin: 'Kantin',
                kategori: 'Kategori',
                deskripsi: 'Deskripsi',
                jenis: 'Jenis diskon',
                nilai: 'Besar diskon',
                harga: 'Harga normal',
                kuota: 'Kuota',
                mulai: 'Mulai',
                selesai: 'Selesai',
                img: 'Gambar'
            };
            $('changes').innerHTML = Object.keys(label).filter(k => n[k] !== p[k]).map(k =>
                `<div class="kv change-row"><span>${label[k]}</span><b>${k=='img'?'Diubah':esc(n[k])}</b></div>`).join(
                '') || '<p class="muted m-0">Belum ada perubahan.</p>';
            $('preview').innerHTML =
                `${thumb(n.img,'banner')}<h2 class="mt-2">${esc(n.nama)} (Promo ${disc(n)})</h2><p class="muted">${n.kantin} · ${rp(final(n))} <s>${rp(n.harga)}</s> · ${n.kuota>0?'Tersedia':'Habis'}</p>`;
            $('log').innerHTML = '<p class="muted m-0">Riwayat perubahan belum tersedia.</p>';
        }

        F.onsubmit = e => {
            const o = read();
            E.nilai.setCustomValidity(o.nilai > (o.jenis == 'persen' ? 100 : o.harga) ? 'x' : '');
            E.selesai.setCustomValidity(o.selesai < o.mulai ? 'x' : '');
            if (!o.nama.trim() || !F.checkValidity()) {
                e.preventDefault();
                F.classList.add('was-validated');
                toast('Periksa nama, nilai diskon, dan tanggal sebelum menyimpan.', false)
            }
        };
        F.oninput = () => {
            E.nilai.setCustomValidity('');
            E.selesai.setCustomValidity('');
            side()
        };
        $('cancel').onclick = () => {
            if ($('slotModal').contains(F)) modal('mForm').hide();
            else if (view == 'edit') show('list');
            else fill(null)
        };
        $('file').onchange = e => {
            const f = e.target.files[0];
            if (!f) return;
            if (!/^image\/(png|jpeg)$/.test(f.type) || f.size > 2 * 1024 * 1024) {
                e.target.value = '';
                return toast('Gambar harus JPG/PNG, maksimal 2 MB', false)
            }
            const r = new FileReader();
            r.onload = () => {
                setImg(r.result);
                side()
            };
            r.readAsDataURL(f)
        };
        $('noImg').onclick = () => {
            setImg('');
            side()
        };

        function quota() {
            const p = find(curId),
                v = $('amount').value;
            if (!p) return;
            const n = v === '' ? p.kuota : Math.max(0, mode == 'add' ? p.kuota + +v : mode == 'sub' ? p.kuota - v : +v);
            E.kuota.value = n;
            $('result').textContent = 'Kuota menjadi ' + n;
            side()
        }
        $('amount').oninput = quota;
        $('adj').onclick = e => {
            const b = e.target.closest('[data-m]');
            if (!b) return;
            mode = b.dataset.m;
            $('adj').querySelectorAll('[data-m]').forEach(x => x.classList.toggle('on', x == b));
            quota()
        };

        $('list').onclick = e => {
            const b = e.target.closest('[data-a]');
            if (!b) return;
            const p = find(+b.closest('.promo').dataset.id);
            if (b.dataset.a == 'edit') {
                curId = p.id;
                openForm(p)
            } else {
                $('detail').innerHTML = thumb(p.img, 'banner') + [
                    ['Kode', code(p)],
                    ['Nama', esc(p.nama)],
                    ['Kantin', p.kantin],
                    ['Kategori', p.kategori],
                    ['Deskripsi', esc(p.deskripsi || '-')],
                    ['Diskon', disc(p)],
                    ['Harga', `${rp(final(p))} <s>${rp(p.harga)}</s>`],
                    ['Kuota', p.kuota],
                    ['Periode', `${tgl(p.mulai)} – ${tgl(p.selesai)}`],
                    ['Status', stPill(p)]
                ].map(([a, b]) =>
                    `<div class="kv"><span class="muted">${a}</span><span class="text-end">${b}</span></div>`).join(
                    '');
                modal('mDetail').show()
            }
        };
        const refilter = () => {
            page = 1;
            render()
        };
        $('q').oninput = $('fk').onchange = $('fs').onchange = $('sort').onchange = refilter;
        $('kantin').onclick = e => {
            const b = e.target.closest('[data-k]');
            if (b) {
                kantin = b.dataset.k;
                refilter()
            }
        };
        $('reset').onclick = () => {
            $('q').value = $('fk').value = $('fs').value = kantin = '';
            refilter()
        };
        $('pages').onclick = e => {
            const b = e.target.closest('[data-p]');
            if (b) {
                page = +b.dataset.p;
                render()
            }
        };
        $('add').onclick = () => openForm(null);
        $('tabList').onclick = () => show('list');
        $('tabEdit').onclick = () => show('edit');
        $('ekspor').onclick = () => {
            const csv = ['kode,nama,kantin,diskon,mulai,selesai,status', ...filtered().map(p => [code(p), p.nama, p
                .kantin, disc(p), p.mulai, p.selesai, status(p)
            ].map(v => `"${String(v).replace(/"/g,'""')}"`).join(','))].join('\n');
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([csv], {
                type: 'text/csv'
            }));
            a.download = 'promosi.csv';
            a.click();
            toast('Data promosi diekspor')
        };
        show('list');
    </script>
</body>

</html>
