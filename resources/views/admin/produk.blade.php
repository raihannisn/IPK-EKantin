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
        $roleName = auth()->user()?->role?->name ?? 'Admin';
    @endphp
    <header class="top">
        <a class="logo" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}"
                alt="IPK" onerror="this.replaceWith('IPK')"><small>Info Perut<br>Kenyang Kamu!</small></a>
        <nav class="d-none d-lg-flex">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.analytics') }}">Analisis</a>
            <a class="on" href="{{ route('admin.products.index') }}">Produk</a>
            <a href="{{ route('admin.users.index') }}">Pengguna</a>
            <a href="{{ route('admin.promotions.index') }}">Promosi</a>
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
                <a class="on" href="{{ route('admin.products.index') }}">Produk<span>›</span></a>
                <a href="{{ route('admin.users.index') }}">Pengguna<span>›</span></a>
                <a href="{{ route('admin.promotions.index') }}">Promosi<span>›</span></a>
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
            <div class="alert {{ session('failed_count', 0) > 0 ? 'alert-warning' : 'alert-success' }} rounded-4 py-2 px-3">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger rounded-4 py-2 px-3">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger rounded-4 py-2 px-3">{{ $errors->first() }}</div>
        @endif
        @if (session()->has('imported_count'))
            <div class="alert {{ session('failed_count', 0) > 0 ? 'alert-warning' : 'alert-info' }} rounded-4 py-2 px-3">
                Import selesai: {{ session('imported_count') }} baris berhasil dan {{ session('failed_count', 0) }} baris gagal.
                @if (session('import_errors'))
                    <ul class="mb-0 mt-2">
                        @foreach (session('import_errors') as $importError)
                            <li>{{ $importError }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
        @if (session('import_errors') && ! session()->has('imported_count'))
            <div class="alert alert-warning rounded-4 py-2 px-3">
                <strong>Baris CSV yang gagal:</strong>
                <ul class="mb-0 mt-2">
                    @foreach (session('import_errors') as $importError)
                        <li>{{ $importError }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <h1 class="m-0">Daftar Produk</h1>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.master.csv.products.export') }}" class="btn btn-light rounded-pill btn-sm">Ekspor Produk CSV</a>
                        <a href="{{ route('admin.master.csv.categories.export') }}" class="btn btn-light rounded-pill btn-sm">Ekspor Kategori CSV</a>
                    </div>
                </div>
                <div class="box mb-3">
                    <h2>Impor CSV</h2>
                    <div class="row g-3">
                        <form method="POST" action="{{ route('admin.master.csv.products.import') }}"
                            enctype="multipart/form-data" class="col-md-6">
                            @csrf
                            <input type="hidden" name="return_to" value="products">
                            <label for="importProductsFile" class="form-label">Impor produk</label>
                            <div class="input-group">
                                <input id="importProductsFile" type="file" name="file" class="form-control"
                                    accept=".csv,text/csv" required>
                                <button class="btn btn-outline-success" type="submit">Impor</button>
                            </div>
                            <small>CSV wajib memiliki category_slug, name, price, dan stock.</small>
                        </form>
                        <form method="POST" action="{{ route('admin.master.csv.categories.import') }}"
                            enctype="multipart/form-data" class="col-md-6">
                            @csrf
                            <input type="hidden" name="return_to" value="products">
                            <label for="importCategoriesFile" class="form-label">Impor kategori</label>
                            <div class="input-group">
                                <input id="importCategoriesFile" type="file" name="file" class="form-control"
                                    accept=".csv,text/csv" required>
                                <button class="btn btn-outline-success" type="submit">Impor</button>
                            </div>
                            <small>CSV wajib memiliki kolom name.</small>
                        </form>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 mb-3">
                    <div class="col-md-7">
                        <label class="visually-hidden" for="productSearch">Cari nama produk</label>
                        <input id="productSearch" name="q" value="{{ request('q') }}"
                            class="form-control rounded-pill" placeholder="Cari produk...">
                    </div>
                    <div class="col-md-3">
                        <label class="visually-hidden" for="productCategory">Filter kategori</label>
                        <select id="productCategory" name="category" class="form-select rounded-pill">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-grid"><button class="btn-main" type="submit">Cari</button></div>
                </form>
                <ul class="history mb-3">
                    @forelse ($products as $product)
                        <li>
                            @if ($product['image_url'])
                                <img src="{{ $product['image_url'] }}" alt="{{ $product['name'] }}" class="thumb">
                            @endif
                            <div>
                                <b>{{ $product['name'] }}</b>
                                <small>{{ $product['category']['name'] }} · Stok: {{ $product['stock'] }}</small>
                            </div>
                            <div class="ms-auto d-flex align-items-center gap-2 flex-wrap justify-content-end">
                                <b>{{ $product['price_formatted'] }}</b>
                                <span class="pill {{ $product['pill_class'] }}">{{ $product['status_label'] }}</span>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill"
                                    onclick='editProduct(@json($product))'>Edit</button>
                                <form method="POST" action="{{ route('admin.products.destroy', $product['id']) }}"
                                    onsubmit="return confirm('Hapus / nonaktifkan produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li><div class="muted text-center p-3 w-100">Belum ada produk untuk ditampilkan.</div></li>
                    @endforelse
                </ul>
                @if (method_exists($products, 'links'))
                    {{ $products->withQueryString()->links() }}
                @endif
                <section class="box mt-4" aria-labelledby="categoryManagementTitle">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 id="categoryManagementTitle" class="mb-1">Kelola Kategori</h2>
                            <small>Tambah, ubah, atau hapus kategori produk.</small>
                        </div>
                        <button type="button" class="btn-main" onclick="createCategory()">Tambah Kategori</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Slug</th>
                                    <th>Produk</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                    <tr>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->slug }}</td>
                                        <td>{{ $category->products_count }}</td>
                                        <td>{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill"
                                                    data-id="{{ $category->id }}"
                                                    data-name="{{ $category->name }}"
                                                    data-slug="{{ $category->slug }}"
                                                    data-description="{{ $category->description }}"
                                                    data-active="{{ $category->is_active ? '1' : '0' }}"
                                                    onclick="editCategory(this)">Edit</button>
                                                <form method="POST"
                                                    action="{{ route('admin.master.categories.destroy', $category) }}"
                                                    onsubmit="return confirm('Hapus kategori ini? Kategori yang masih memiliki produk tidak dapat dihapus.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="return_to" value="products">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted p-3">Belum ada kategori.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
            <div class="col-lg-4">
                <div class="box mb-3">
                    <h2 id="productFormTitle">Tambah Produk</h2>
                    <form id="productForm" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="productMethod" value="POST">
                        <label for="productName" class="d-block mb-2">Nama produk
                            <input id="productName" name="name" value="{{ old('name') }}" class="form-control" type="text" required>
                        </label>
                        <label for="productCategoryCreate" class="d-block mb-2">Kategori
                            <select id="productCategoryCreate" name="category_id" class="form-select" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label for="productDesc" class="d-block mb-2">Deskripsi
                            <textarea id="productDesc" name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                        </label>
                        <div class="row g-2 mb-2">
                            <label for="productPrice" class="col-6">Harga (Rp)
                                <input id="productPrice" name="price" value="{{ old('price') }}" class="form-control" type="number" min="0" required>
                            </label>
                            <label for="productStock" class="col-6">Stok
                                <input id="productStock" name="stock" value="{{ old('stock', 10) }}" class="form-control" type="number" min="0" required>
                            </label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="productAvailable" name="is_available" value="1" checked>
                            <label class="form-check-label" for="productAvailable">Produk tersedia</label>
                        </div>
                        <label for="productImage" class="d-block mb-2">Foto produk (JPG/PNG, maks 2 MB)
                            <input id="productImage" name="image" class="form-control" type="file" accept="image/png,image/jpeg,image/webp">
                        </label>
                        <button class="act" id="productSubmitBtn" type="submit">Simpan Produk</button>
                        <button type="button" id="productCancelBtn" class="btn btn-light rounded-pill w-100 mt-2 d-none" onclick="resetProductForm()">Batal Edit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="categoryFormModal" tabindex="-1" aria-labelledby="categoryFormTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form id="categoryForm" method="POST" action="{{ route('admin.master.categories.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="categoryMethod" value="POST">
                        <input type="hidden" name="return_to" value="products">
                        <input type="hidden" name="is_active" value="0">
                        <div class="modal-header">
                            <h2 class="modal-title" id="categoryFormTitle">Tambah Kategori</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <label for="categoryName" class="d-block mb-2">Nama kategori
                                <input id="categoryName" name="name" value="{{ old('name') }}" class="form-control" required>
                            </label>
                            <label for="categorySlug" class="d-block mb-2">Slug (opsional)
                                <input id="categorySlug" name="slug" value="{{ old('slug') }}" class="form-control">
                            </label>
                            <label for="categoryDescription" class="d-block mb-2">Deskripsi
                                <textarea id="categoryDescription" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                            </label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="categoryActive" name="is_active" value="1" checked>
                                <label class="form-check-label" for="categoryActive">Kategori aktif</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-main" id="categorySubmitBtn">Simpan Kategori</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const storeUrl = @json(route('admin.products.store'));
        const updateUrlTpl = @json(route('admin.products.update', '__ID__'));
        const categoryStoreUrl = @json(route('admin.master.categories.store'));
        const categoryUpdateUrlTpl = @json(route('admin.master.categories.update', '__ID__'));
        const categoryFormModal = new bootstrap.Modal(document.getElementById('categoryFormModal'));

        function editProduct(p) {
            document.getElementById('productFormTitle').textContent = 'Edit Produk';
            document.getElementById('productForm').action = updateUrlTpl.replace('__ID__', p.id);
            document.getElementById('productMethod').value = 'PUT';
            document.getElementById('productName').value = p.name;
            document.getElementById('productCategoryCreate').value = p.category_id;
            document.getElementById('productDesc').value = p.description || '';
            document.getElementById('productPrice').value = Math.round(p.price);
            document.getElementById('productStock').value = p.stock;
            document.getElementById('productAvailable').checked = Boolean(p.is_available);
            document.getElementById('productSubmitBtn').textContent = 'Perbarui Produk';
            document.getElementById('productCancelBtn').classList.remove('d-none');
            document.getElementById('productName').focus();
        }

        function resetProductForm() {
            document.getElementById('productFormTitle').textContent = 'Tambah Produk';
            document.getElementById('productForm').action = storeUrl;
            document.getElementById('productMethod').value = 'POST';
            document.getElementById('productForm').reset();
            document.getElementById('productAvailable').checked = true;
            document.getElementById('productSubmitBtn').textContent = 'Simpan Produk';
            document.getElementById('productCancelBtn').classList.add('d-none');
        }

        function createCategory() {
            document.getElementById('categoryFormTitle').textContent = 'Tambah Kategori';
            document.getElementById('categoryForm').action = categoryStoreUrl;
            document.getElementById('categoryMethod').value = 'POST';
            document.getElementById('categoryForm').reset();
            document.getElementById('categoryActive').checked = true;
            document.getElementById('categorySubmitBtn').textContent = 'Simpan Kategori';
            categoryFormModal.show();
        }

        function editCategory(button) {
            const category = button.dataset;
            document.getElementById('categoryFormTitle').textContent = 'Edit Kategori';
            document.getElementById('categoryForm').action = categoryUpdateUrlTpl.replace('__ID__', category.id);
            document.getElementById('categoryMethod').value = 'PUT';
            document.getElementById('categoryName').value = category.name;
            document.getElementById('categorySlug').value = category.slug;
            document.getElementById('categoryDescription').value = category.description || '';
            document.getElementById('categoryActive').checked = category.active === '1';
            document.getElementById('categorySubmitBtn').textContent = 'Perbarui Kategori';
            categoryFormModal.show();
        }

        @if ($errors->any() && old('return_to') === 'products')
            categoryFormModal.show();
        @endif
    </script>
</body>
</html>
