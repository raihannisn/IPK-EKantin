<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengguna - IPK</title>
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
        $users = $users ?? collect();
        $roles = $roles ?? collect();
        $roleName = auth()->user()?->role?->name ?? 'Admin';
    @endphp
    <header class="top">
        <a class="logo" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/logos/logo-ipk.png') }}"
                alt="IPK" onerror="this.replaceWith('IPK')"><small>Info Perut<br>Kenyang Kamu!</small></a>
        <nav class="d-none d-lg-flex">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.analytics') }}">Analisis</a>
            <a href="{{ route('admin.products.index') }}">Produk</a>
            <a class="on" href="{{ route('admin.users.index') }}">Pengguna</a>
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
                <a href="{{ route('admin.products.index') }}">Produk<span>›</span></a>
                <a class="on" href="{{ route('admin.users.index') }}">Pengguna<span>›</span></a>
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
            <div class="alert alert-success rounded-4 py-2 px-3">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger rounded-4 py-2 px-3">{{ $errors->first() }}</div>
        @endif

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                    <h1 class="m-0">Pengguna</h1>
                    <a href="{{ route('admin.master.csv.users.export') }}" class="btn btn-light rounded-pill btn-sm">Ekspor CSV</a>
                </div>
                <p class="muted">Daftar akun yang dikelola aplikasi.</p>
                <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 mb-3">
                    <div class="col-md-7">
                        <label class="visually-hidden" for="userSearch">Cari nama atau email</label>
                        <input id="userSearch" name="q" value="{{ request('q') }}" class="form-control rounded-pill"
                            placeholder="Cari nama, username, atau email">
                    </div>
                    <div class="col-md-3">
                        <label class="visually-hidden" for="userRole">Filter peran</label>
                        <select id="userRole" name="role" class="form-select rounded-pill">
                            <option value="">Semua peran</option>
                            @foreach (['pembeli' => 'Pembeli', 'kasir' => 'Kasir', 'dapur' => 'Petugas Dapur', 'admin' => 'Admin'] as $slug => $label)
                                <option value="{{ $slug }}" @selected(request('role') === $slug)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-grid"><button class="btn-main" type="submit">Cari</button></div>
                </form>
                <ul class="history mb-3">
                    @forelse ($users as $user)
                        <li>
                            <div>
                                <b>{{ $user['name'] }}</b>
                                <small>{{ '@' . $user['username'] }} · {{ $user['email'] }}</small>
                            </div>
                            <div class="ms-auto d-flex align-items-center gap-2 flex-wrap justify-content-end">
                                <span>{{ $user['role_label'] }}</span>
                                <span class="pill {{ $user['pill_class'] }}">{{ $user['status_label'] }}</span>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill"
                                    data-id="{{ $user['id'] }}"
                                    data-name="{{ $user['name'] }}"
                                    data-username="{{ $user['username'] }}"
                                    data-email="{{ $user['email'] }}"
                                    data-role-id="{{ $user['role_id'] }}"
                                    data-is-self="{{ $user['is_self'] ? '1' : '0' }}"
                                    onclick="editUser(this)">Edit</button>
                                @if (! $user['is_self'])
                                    <form method="POST" action="{{ route('admin.users.toggle', $user['id']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill">
                                            {{ $user['is_active'] ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li><div class="muted text-center p-3 w-100">Belum ada data pengguna.</div></li>
                    @endforelse
                </ul>
                @if (method_exists($users, 'links'))
                    {{ $users->withQueryString()->links() }}
                @endif
            </div>
            <div class="col-lg-4">
                <div class="box">
                    <h2>Tambah Pengguna</h2>
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf
                        <label class="d-block mb-2">Nama lengkap
                            <input name="name" value="{{ old('name') }}" class="form-control" required>
                        </label>
                        <label class="d-block mb-2">Username
                            <input name="username" value="{{ old('username') }}" class="form-control" required>
                        </label>
                        <label class="d-block mb-2">Email
                            <input name="email" type="email" value="{{ old('email') }}" class="form-control" required>
                        </label>
                        <label class="d-block mb-2">No. Telepon
                            <input name="phone" value="{{ old('phone') }}" class="form-control">
                        </label>
                        <label class="d-block mb-2">Peran
                            <select name="role_id" class="form-select" required>
                                <option value="">Pilih peran</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="d-block mb-2">Password (min. 8 karakter)
                            <input name="password" type="password" class="form-control" minlength="8" required>
                        </label>
                        <button class="act" type="submit">Simpan Pengguna</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="userEditModal" tabindex="-1" aria-labelledby="userEditTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form id="userEditForm" method="POST" action="{{ route('admin.users.update', '__ID__') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="user_edit" value="1">
                        <input type="hidden" name="user_edit_id" id="userEditId" value="{{ old('user_edit_id') }}">
                        <input type="hidden" name="user_is_self" id="userEditIsSelf" value="{{ old('user_is_self', '0') }}">
                        <input type="hidden" name="role_id" id="userEditRoleId" value="{{ old('role_id') }}">
                        <div class="modal-header">
                            <h2 class="modal-title" id="userEditTitle">Edit Pengguna</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <label for="userEditName" class="d-block mb-2">Nama lengkap
                                <input id="userEditName" name="name" value="{{ old('name') }}" class="form-control" required>
                            </label>
                            <label for="userEditUsername" class="d-block mb-2">Username
                                <input id="userEditUsername" name="username" value="{{ old('username') }}" class="form-control" required>
                            </label>
                            <label for="userEditEmail" class="d-block mb-2">Email
                                <input id="userEditEmail" name="email" type="email" value="{{ old('email') }}" class="form-control" required>
                            </label>
                            <label for="userEditRoleSelect" class="d-block mb-2">Peran
                                <select id="userEditRoleSelect" class="form-select" required>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label for="userEditPassword" class="d-block mb-2">Ubah Password (opsional)
                                <input id="userEditPassword" name="password" type="password" class="form-control"
                                    minlength="8" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah">
                            </label>
                            <small id="userEditSelfNote" class="muted d-none">
                                Role akun Anda dikunci agar tidak berubah tanpa sengaja.
                            </small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-main">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const userEditUrlTemplate = @json(route('admin.users.update', '__ID__'));
        const userEditModal = new bootstrap.Modal(document.getElementById('userEditModal'));
        const userEditRoleSelect = document.getElementById('userEditRoleSelect');

        userEditRoleSelect.addEventListener('change', function () {
            document.getElementById('userEditRoleId').value = this.value;
        });

        function editUser(button) {
            const user = button.dataset;
            const isSelf = user.isSelf === '1';

            document.getElementById('userEditForm').action = userEditUrlTemplate.replace('__ID__', user.id);
            document.getElementById('userEditId').value = user.id;
            document.getElementById('userEditName').value = user.name;
            document.getElementById('userEditUsername').value = user.username;
            document.getElementById('userEditEmail').value = user.email;
            document.getElementById('userEditPassword').value = '';
            document.getElementById('userEditRoleId').value = user.roleId;
            userEditRoleSelect.value = user.roleId;
            userEditRoleSelect.disabled = isSelf;
            document.getElementById('userEditIsSelf').value = isSelf ? '1' : '0';
            document.getElementById('userEditSelfNote').classList.toggle('d-none', !isSelf);
            userEditModal.show();
        }

        @if ($errors->any() && old('user_edit'))
            document.getElementById('userEditForm').action = userEditUrlTemplate.replace('__ID__', @json(old('user_edit_id')));
            userEditModal.show();
            userEditRoleSelect.disabled = @json(old('user_is_self') === '1');
            document.getElementById('userEditSelfNote').classList.toggle('d-none', !userEditRoleSelect.disabled);
        @endif
    </script>
</body>

</html>
