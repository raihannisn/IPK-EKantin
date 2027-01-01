# Backend Integration Contract — Info Perut Kenyang (IPK)

Dokumen ini menjadi acuan integrasi antara **Backend (BE-1 & BE-2)** dan **Frontend (FE)** pada proyek **Info Perut Kenyang** (Laravel 13, MySQL 8.4, Midtrans Sandbox).

---

## 1. Konvensi Umum & Keamanan

* **Autentikasi:** Session-based Laravel (Breeze + Google OAuth).
* **CSRF Protection:** Semua request `POST`, `PUT`, `PATCH`, `DELETE` wajib menyertakan `@csrf` (form Blade) atau header `X-CSRF-TOKEN` (AJAX/Fetch). Satu-satunya endpoint bebas CSRF adalah `POST /webhooks/midtrans`.
* **Request JSON (AJAX/Fetch):** Sertakan header `Accept: application/json` agar endpoint transaksi & dashboard mengembalikan respons JSON dan error validasi `422` dalam format terstruktur.
* **RBAC Role Slug:** `admin`, `kasir`, `dapur`, `pembeli`. Akses role tidak sesuai otomatis mengembalikan `403 Forbidden`.
* **Anti-IDOR:** Seluruh endpoint `pembeli` (keranjang, checkout, pembayaran, daftar/detail/pembatalan order, dashboard) terkunci ke `Auth::id()` — mengakses resource milik pengguna lain menghasilkan `403 Forbidden`.
* **Upload File:** Gunakan `enctype="multipart/form-data"` untuk form yang mengunggah `image` atau `profile_photo` (format: `jpg, jpeg, png, webp`, maks `2 MB`).

---

## 2. Autentikasi, OAuth & Profil

| Method | URI | Route Name | Role | Keterangan & Field Wajib |
|---|---|---|---|---|
| `GET` | `/login` | `login` | Guest | View `auth.login` |
| `POST` | `/login` | — | Guest | `email`, `password`, `remember` (opsional). Redirect otomatis ke dashboard sesuai role. |
| `GET` | `/register` | `register` | Guest | View `auth.register` |
| `POST` | `/register` | — | Guest | Wajib: `name`, `username` (`alpha_dash`, unique), `phone`, `email` (unique), `password`, `password_confirmation`. Role otomatis terkunci ke `pembeli`. |
| `POST` | `/logout` | `logout` | Auth | Keluar sesi, redirect ke `/` |
| `GET` | `/auth/google` | `auth.google` | Guest | Redirect ke Google OAuth |
| `GET` | `/auth/google/callback` | `auth.google.callback` | Guest | Callback OAuth; akun baru otomatis ber-role `pembeli` |
| `GET` | `/dashboard` | `dashboard` | Auth | Auto-redirect ke `admin.dashboard`, `kasir.dashboard`, `dapur.dashboard`, atau `pembeli.dashboard` |
| `GET` | `/profile` | `profile.edit` | Auth | View `profile.edit` |
| `PATCH` | `/profile` | `profile.update` | Auth | Perbarui profil pengguna |
| `DELETE` | `/profile` | `profile.destroy` | Auth | Hapus akun sendiri |

---

## 3. Dashboard per Role (Dual Response: Blade & JSON)

Semua dashboard menghitung metrik langsung dari query database.
* Request browser biasa merender Blade view.
* Request dengan header `Accept: application/json` mengembalikan JSON `{ "message": "...", "dashboard": { ... } }`.

| Method | URI | Route Name | Role | View Blade & Variabel | Struktur Payload JSON (`dashboard.*`) |
|---|---|---|---|---|---|
| `GET` | `/admin/dashboard` (alias: `/admin/master/dashboard`) | `admin.dashboard` (`admin.master.dashboard`) | `admin` | `admin.dashboard` (fallback `dashboard`): `roleLabel`, `stats`, `recentOrders`, `lowStockProducts` | `stats` (`categories_count`, `products_count`, `low_stock_products_count`, `active_promotions_count`, `users_count`, `active_users_count`, `orders_count`, `today_orders_count`, `today_paid_revenue`), `recent_orders`, `low_stock_products` |
| `GET` | `/kasir/dashboard` | `kasir.dashboard` | `kasir` | `dashboard`: `roleLabel` (`'Kasir'`), `dashboardData` | `summary` (`today_transactions_count`, `today_paid_payments_count`, `today_paid_revenue`, `pending_cash_count`, `pending_cash_amount`, `paid_payments_count`, `paid_payments_total`), `pending_cash_payments`, `payment_history` |
| `GET` | `/dapur/dashboard` | `dapur.dashboard` | `dapur` | `dashboard`: `roleLabel` (`'Dapur'`), `dashboardData` | `summary` (`confirmed_count`, `processing_count`, `ready_count`, `total_active_queue_count`, `completed_today_count`), `queues` (`confirmed`, `processing`, `ready`) — hanya order berstatus pembayaran `paid` |
| `GET` | `/pembeli/dashboard` | `pembeli.dashboard` | `pembeli` | `dashboard`: `roleLabel` (`'Pembeli'`), `dashboardData` | `summary` (`total_orders_count`, `active_orders_count`, `completed_orders_count`, `cancelled_orders_count`, `total_spent`), `active_orders`, `order_history` |

---

## 4. Katalog Publik & Master Data Admin (BE-2)

Seluruh endpoint di bagian ini menggunakan alur **Blade View + Redirect + Flash Session**.

### A. Katalog Menu Read-Only (Publik / Pembeli)

| Method | URI | Route Name | View Blade & Variabel |
|---|---|---|---|
| `GET` | `/catalog/products` | `catalog.products.index` | `catalog.products.index` (`products`, `categories`) |
| `GET` | `/catalog/products/{product}` | `catalog.products.show` | `catalog.products.show` (`product`) |

### B. CRUD Master Data (`auth`, `role:admin`, prefix `/admin/master`)

| Resource | Base URI | Route Name Prefix | View Blade & Variabel | Field Form & Validasi Utama |
|---|---|---|---|---|
| **Kategori** | `/admin/master/categories` | `admin.master.categories.{index,create,store,edit,update,destroy}` | `admin.master.categories.{index,create,edit}` (`categories` / `category`) | `name` (req, max 100), `slug` (opt, unique), `description` (opt, max 1000), `image` (opt, img max 2MB), `is_active` (bool) |
| **Produk** | `/admin/master/products` | `admin.master.products.{index,create,store,edit,update,destroy}` | `admin.master.products.{index,create,edit}` (`products`, `categories` / `product`, `categories`) | `category_id` (req, exists), `name` (req, max 150), `slug` (opt, unique), `description` (opt, max 2000), `price` (req, numeric >= 0), `stock` (req, int >= 0), `image` (opt, img max 2MB), `is_available` (bool) |
| **Promosi** | `/admin/master/promotions` | `admin.master.promotions.{index,create,store,edit,update,destroy}` | `admin.master.promotions.{index,create,edit}` (`promotions` / `promotion`) | `code` (req, auto-UPPERCASE, unique, max 50), `name` (req, max 150), `description` (opt), `discount_type` (`percentage`\|`fixed`), `discount_value` (req, >= 0, maks 100 jika `percentage`), `min_order_amount` (opt), `max_discount` (opt), `start_date` (req, date), `end_date` (req, >= `start_date`), `is_active` (bool) |
| **Pengguna** | `/admin/master/users` | `admin.master.users.{index,create,store,edit,update,destroy}` | `admin.master.users.{index,create,edit}` (`users`, `roles` / `user`, `roles`) | `role_id` (req, exists), `name` (req, max 150), `username` (req, `alpha_dash`, unique, max 80), `email` (req, unique, max 150), `password` (req saat create / opt saat update, min 8), `phone` (opt, max 30), `profile_photo` (opt, img max 2MB), `is_active` (bool) |

### C. Export & Import CSV Master Data (`auth`, `role:admin`)

| Method | URI | Route Name | Fungsi |
|---|---|---|---|
| `GET` | `/admin/master/csv/categories/export` | `admin.master.csv.categories.export` | Unduh CSV kategori |
| `POST` | `/admin/master/csv/categories/import` | `admin.master.csv.categories.import` | Unggah & impor CSV kategori |
| `GET` | `/admin/master/csv/products/export` | `admin.master.csv.products.export` | Unduh CSV produk |
| `POST` | `/admin/master/csv/products/import` | `admin.master.csv.products.import` | Unggah & impor CSV produk |
| `GET` | `/admin/master/csv/promotions/export` | `admin.master.csv.promotions.export` | Unduh CSV promosi |
| `GET` | `/admin/master/csv/users/export` | `admin.master.csv.users.export` | Unduh CSV pengguna |

---

## 5. Keranjang & Checkout (BE-1 — JSON Ready)

Seluruh endpoint di bagian ini khusus **`role:pembeli`** dan mengembalikan respons JSON (bila `Accept: application/json`).

| Method | URI | Route Name | Request Body | Status Sukses & Perilaku |
|---|---|---|---|---|
| `GET` | `/cart` | `cart.index` | — | `200` — isi keranjang aktif, daftar item, promo aktif, estimasi subtotal & diskon |
| `POST` | `/cart/items` | `cart.items.store` | `{ "product_id": 1, "quantity": 2 }` | `201` — tambah item (validasi ketersediaan & stok di server) |
| `PATCH` | `/cart/items/{cartItem}` | `cart.items.update` | `{ "quantity": 3 }` | `200` — ubah jumlah item milik sendiri (anti-IDOR) |
| `DELETE` | `/cart/items/{cartItem}` | `cart.items.destroy` | — | `200` — hapus 1 item dari keranjang |
| `DELETE` | `/cart/clear` | `cart.clear` | — | `200` — kosongkan seluruh keranjang |
| `POST` | `/cart/promo` | `cart.promo.apply` | `{ "code": "HEMAT10" }` | `200` — terapkan kode promo aktif (validasi masa berlaku & minimal belanja) |
| `DELETE` | `/cart/promo` | `cart.promo.remove` | — | `200` — lepas promo dari keranjang |
| `POST` | `/checkout` | `checkout.store` | `{ "payment_method": "cash" \| "qris", "notes": "opsional" }` | `201` — atomic transaction: cek ulang harga & stok terbaru (`lockForUpdate`), simpan snapshot harga/promo, kurangi stok, buat `Order` (`waiting_payment`) + `Payment` (`pending`), arsipkan cart, kirim email `OrderCreated`. Rollback penuh (`422`) bila ada stok kurang. |

---

## 6. Pembayaran Tunai & QRIS Midtrans Sandbox (BE-1)

| Method | URI | Route Name | Role | Keterangan |
|---|---|---|---|---|
| `POST` | `/orders/{order}/pay/qris` | `orders.pay.qris` | `pembeli` | Membuat / mengambil ulang **Snap Token** QRIS Midtrans Sandbox. FE cukup panggil `window.snap.pay(snap_token, ...)` menggunakan script Midtrans Sandbox (`MIDTRANS_CLIENT_KEY`). |
| `POST` | `/orders/{order}/payment/sync` | `orders.payment.sync` | `pembeli,kasir,admin` | Sinkronisasi status transaksi langsung ke Midtrans Core API (fallback bila webhook tertunda di lokal). |
| `POST` | `/orders/{order}/pay/cash/confirm` | `orders.pay.cash.confirm` | `kasir,admin` | Konfirmasi pembayaran tunai oleh Kasir. Mengubah `payment_status = paid`, `order_status = confirmed`, mencatat histori, dan mengirim email `PaymentConfirmed`. |
| `POST` | `/webhooks/midtrans` | `webhooks.midtrans` | Publik (Server Midtrans) | Verifikasi SHA-512 signature + idempotensi. Status `settlement`/`capture` -> lunas (`confirmed`) + email `PaymentConfirmed`. Status `expire`/`cancel`/`deny` -> batal (`cancelled`), stok kembali, + email pembatalan. |

---

## 7. Manajemen Pesanan & State Machine (BE-1)

| Method | URI | Route Name | Role | Query / Request Body | Keterangan |
|---|---|---|---|---|---|
| `GET` | `/orders` | `orders.index` | `pembeli,kasir,dapur,admin` | `?search=...&status=...&per_page=...` | Daftar pesanan terpaginasi dari DB. Untuk `pembeli`, otomatis terfilter milik sendiri. |
| `GET` | `/orders/kitchen` | `orders.kitchen` | `dapur,admin` | `?status=...` | Antrean khusus dapur: hanya pesanan dengan pembayaran `paid` pada status `confirmed`, `processing`, `ready`. |
| `GET` | `/orders/cash-pending` | `orders.cash.pending` | `kasir,admin` | `?search=...` | Daftar pesanan tunai (`cash`) berstatus `waiting_payment` & pembayaran `pending`. |
| `GET` | `/orders/{order}` | `orders.show` | `pembeli,kasir,dapur,admin` | — | Detail pesanan lengkap (`items`, `payments`, `status_histories`, `user`). Anti-IDOR untuk `pembeli`. |
| `PATCH` | `/orders/{order}/status` | `orders.status.update` | `dapur,kasir,admin` | `{ "status": "processing" \| "ready" \| "completed", "notes": "opsional" }` | Transisi tervalidasi oleh State Machine + audit log di `order_status_histories` + email `OrderStatusUpdated`. |
| `POST` | `/orders/{order}/cancel` | `orders.cancel` | `pembeli,kasir,admin` | `{ "notes": "opsional" }` | Membatalkan pesanan yang masih `waiting_payment`, mengembalikan stok produk, menggagalkan payment, mencatat histori, + email pembatalan. |

### Aturan Transisi Status (`order_status`)

| Dari Status | Ke Status | Syarat Pembayaran | Role Diizinkan | Efek Samping |
|---|---|---|---|---|
| *(checkout)* | `waiting_payment` | `pending` | `pembeli` | Kurangi stok, kirim email pesanan baru |
| `waiting_payment` | `confirmed` | `paid` | `kasir`, `admin`, atau Midtrans Webhook | Catat histori, kirim email pembayaran lunas |
| `waiting_payment` | `cancelled` | `pending` -> `failed`/`expired` | `pembeli` (pemilik), `kasir`, `admin`, atau Midtrans Webhook | Kembalikan stok, kirim email pembatalan |
| `confirmed` | `processing` | Wajib `paid` | `dapur`, `admin` | Catat histori, kirim email status diperbarui |
| `processing` | `ready` | Wajib `paid` | `dapur`, `admin` | Catat histori, kirim email pesanan siap diambil |
| `ready` | `completed` | Wajib `paid` | `kasir`, `admin` | Isi `completed_at`, catat histori, kirim email selesai |

Transisi di luar tabel di atas (misalnya lompat status atau memproses order belum lunas) ditolak server dengan HTTP `422 Unprocessable Entity`.

---

## 8. Notifikasi Email Otomatis (`DB::afterCommit`)

Notifikasi dikirim otomatis setelah transaksi database benar-benar commit (jika transaksi rollback, email tidak dikirim; kegagalan SMTP tidak membatalkan transaksi):

1. **`OrderCreatedNotification`** — terkirim saat checkout berhasil.
2. **`PaymentConfirmedNotification`** — terkirim saat pembayaran tunai dikonfirmasi kasir atau QRIS `settlement` (idempoten, hanya terkirim sekali).
3. **`OrderStatusUpdatedNotification`** — terkirim saat status berpindah ke `processing`, `ready`, `completed`, atau `cancelled`.

---

## 9. Checklist Pengujian Cepat untuk FE

1. Jalankan migrasi & seeder: `php artisan migrate --seed`
2. Pastikan variabel `.env` terisi: `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION=false`, dan konfigurasi SMTP Mailtrap/Mailpit (atau `MAIL_MAILER=log` untuk uji lokal).
3. Verifikasi seluruh 52 automated tests: `php artisan test`.