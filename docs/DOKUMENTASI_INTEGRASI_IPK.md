# Dokumentasi Integrasi IPK-EKantin

Dokumen ini merangkum skema database, route, validasi form, alur pesanan dan pembayaran, serta cara menjalankan aplikasi berdasarkan kode pada branch `integration/be-fe`.

## 1. Arsitektur dan akses

- Aplikasi menggunakan Laravel 13 dan Eloquent ORM. Koneksi database mengikuti `DB_CONNECTION` pada `.env`; `.env.example` menggunakan SQLite.
- Autentikasi menggunakan session. Role utama: `admin`, `kasir`, `dapur`, dan `pembeli`.
- Route admin dilindungi `auth` dan `role:admin`. Route staf/pembeli juga memakai middleware role. Role yang tidak diizinkan menerima `403`.
- Daftar/detail order, checkout, dan aksi pembayaran mendukung JSON saat request memakai `Accept: application/json`; antrean dapur disajikan sebagai JSON. Workspace admin menggunakan Blade dan redirect dengan flash message.
- Foto dan gambar diunggah ke disk `public`; jalankan `php artisan storage:link` agar dapat diakses melalui web.

## 2. Skema 11 tabel domain

Tabel `password_reset_tokens`, `sessions`, `cache`, dan `jobs` merupakan tabel pendukung Laravel dan tidak termasuk 11 tabel domain di bawah.

| Tabel | Kolom penting dan batasan | Relasi Eloquent / foreign key |
|---|---|---|
| `roles` | `name` (50), `slug` (50, unik), `description` (nullable), `is_active`, timestamps | `Role hasMany User`; slug role dipakai middleware akses. |
| `users` | `role_id`, `google_id` (nullable, unik), `name` (100), `username` (50, unik), `email` (100, unik), `email_verified_at`, `password` (nullable untuk akun OAuth), `phone` (nullable, 20), `profile_photo`, `is_active`, remember token, timestamps | `belongsTo Role`; `hasOne Cart`; `hasMany Order`, `confirmedPayments` melalui `payments.confirmed_by`, dan `statusHistories`. FK role memakai `RESTRICT`. |
| `categories` | `name` (100), `slug` (120, unik), `description`, `image`, `is_active`, timestamps | `Category hasMany Product`. |
| `products` | `category_id`, `name` (150), `slug` (170, unik), `description`, `price` decimal(12,2), `stock` unsigned integer, `image`, `is_available`, timestamps | `belongsTo Category`; `hasMany CartItem` dan `OrderItem`. FK kategori memakai `RESTRICT`. |
| `promotions` | `code` (50, unik), `name` (150), `description`, `discount_type` (`percentage`/`fixed`), `discount_value`, `min_order_amount`, `max_discount`, `start_date`, `end_date`, `is_active`, timestamps | `hasMany Cart` dan `Order`. |
| `carts` | `user_id` unik, `promotion_id` nullable, `status` (`active`/`checked_out`), `notes`, timestamps | `belongsTo User` dan `Promotion`; `hasMany CartItem`. Penghapusan user menghapus cart; penghapusan promo mengosongkan FK promo. |
| `cart_items` | `cart_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `notes`, timestamps; kombinasi cart dan product unik | `belongsTo Cart` dan `Product`. Kedua FK memakai cascade delete. |
| `orders` | `order_number` unik, `user_id`, `promotion_id` nullable, `subtotal`, `discount_amount`, `total_amount`, `order_status`, `notes`, `completed_at`, timestamps | `belongsTo User` dan `Promotion`; `hasMany OrderItem`, `Payment`, dan `OrderStatusHistory`. FK user memakai `RESTRICT`; promo nullable dengan `SET NULL`. |
| `order_items` | `order_id`, `product_id`, snapshot `product_name` dan `product_price`, `quantity`, `subtotal`, `notes`, timestamps | `belongsTo Order` dan `Product`. FK order cascade; FK product restrict. |
| `payments` | `order_id`, `payment_method` (`qris`/`cash`), `amount`, `payment_status` (`pending`/`paid`/`failed`/`expired`/`refunded`), `transaction_id` nullable unik, `snap_token`, `confirmed_by` nullable, `paid_at`, `expired_at`, `gateway_payload` JSON, timestamps | `belongsTo Order`; `confirmedBy` belongs to User. FK order restrict; penghapus user pengonfirmasi mengatur `confirmed_by` menjadi null. |
| `order_status_histories` | `order_id`, `user_id` nullable, `previous_status`, `new_status`, `notes`, `changed_at` dengan default waktu database, timestamps | `belongsTo Order` dan `User`; FK order cascade, FK user `SET NULL` agar histori webhook tetap tersimpan tanpa aktor user. |

Nilai `order_status` yang diizinkan database: `waiting_payment`, `confirmed`, `processing`, `ready`, `completed`, `cancelled`. Tabel transaksi menyimpan snapshot item dan harga saat order dibuat.

## 3. Route utama berdasarkan role

### Autentikasi dan profil

| Method | URI | Akses / fungsi |
|---|---|---|
| `GET`, `POST` | `/register` | Guest; pendaftaran akun pembeli. |
| `GET`, `POST` | `/login` | Guest; login dengan email atau username dan password. |
| `POST` | `/logout` | Auth; keluar dan mengakhiri session. |
| `GET` | `/auth/google`, `/auth/google/callback` | Guest; mulai dan menyelesaikan Google OAuth. Akun OAuth baru mendapat role pembeli. |
| `GET`, `POST` | `/forgot-password` | Guest; minta email reset password. |
| `GET` | `/reset-password/{token}` | Guest; tampilkan form reset password. |
| `POST` | `/reset-password` | Guest; simpan password baru. |
| `GET` | `/verify-email`, `/verify-email/{id}/{hash}` | Auth; prompt dan tautan verifikasi bertanda tangan. |
| `POST` | `/email/verification-notification` | Auth; kirim ulang email verifikasi, dibatasi rate limiter. |
| `GET`, `POST` | `/confirm-password` | Auth; tampilkan dan konfirmasi password. |
| `PUT` | `/password` | Auth; ubah password melalui flow Breeze. |
| `GET` | `/dashboard` | Auth; redirect ke dashboard sesuai role. |
| `GET`, `PATCH`, `DELETE` | `/profile` | Auth; profil Breeze, pembaruan informasi, dan penghapusan akun sendiri. FK `orders.user_id` membatasi penghapusan bila user masih memiliki order. |
| `GET`, `PUT` | `/profil` | Auth; halaman serta pembaruan profil pembeli. |
| `POST` | `/profil/foto` | Auth; unggah foto profil. |
| `PUT` | `/profil/password` | Auth; ubah password dengan verifikasi password saat ini. |

### Pembeli

| Method | URI | Route name / fungsi |
|---|---|---|
| `GET` | `/`, `/catalog/products`, `/catalog/products/{product}` | Katalog publik; daftar dan detail produk. |
| `GET` | `/pembeli/dashboard` | `pembeli.dashboard`. |
| `GET`, `POST` | `/cart`, `/cart/items` | Lihat cart dan tambah item (`cart.index`, `cart.items.store`). |
| `PATCH`, `DELETE` | `/cart/items/{cartItem}` | Ubah atau hapus item milik pembeli. |
| `DELETE` | `/cart/clear`, `/cart/promo` | Kosongkan cart atau lepas promo. |
| `POST` | `/cart/promo` | `cart.promo.apply`; terapkan promo. |
| `POST` | `/checkout` | `checkout.store`; buat order dari cart aktif. |
| `POST` | `/orders/{order}/pay/qris` | `orders.pay.qris`; mulai pembayaran QRIS milik pembeli. |
| `GET` | `/orders`, `/orders/{order}` | Daftar/detail order; pembeli hanya dapat melihat order miliknya. |
| `POST` | `/orders/{order}/cancel` | Batalkan order sendiri yang masih menunggu pembayaran. |

### Kasir

- Dashboard: `GET /kasir/dashboard` (`kasir.dashboard`) dan workspace `GET /cashier/dashboard`.
- Workspace order: `GET /cashier/pesanan`, `/cashier/pesanan/{order}`, `/cashier/pesanan/{order}/struk`, dan `/cashier/riwayat`.
- Konfirmasi cash: `POST /orders/{order}/pay/cash/confirm` (`orders.pay.cash.confirm`).
- Daftar pending cash: `GET /orders/cash-pending` (`orders.cash.pending`).
- Dapat melihat order, melakukan sinkronisasi pembayaran QRIS, membatalkan order yang memenuhi syarat, serta menyelesaikan status `ready` menjadi `completed`.

### Dapur

- Dashboard: `GET /dapur/dashboard` (`dapur.dashboard`).
- Workspace: `GET /kitchen/antrean`, `/kitchen/detail/{order?}`, dan `/kitchen/riwayat`.
- Antrean API: `GET /orders/kitchen` (`orders.kitchen`); hanya menampilkan order lunas pada status `confirmed`, `processing`, atau `ready`.
- Dapat mengubah status `confirmed` ke `processing`, `processing` ke `ready`, dan `ready` ke `completed` setelah pembayaran lunas.

### Admin

- Dashboard: `GET /admin/dashboard` dan `/admin/master/dashboard`.
- Master data di bawah `/admin/master`: resource kategori, produk, promosi, pengguna (`index`, `create`, `store`, `edit`, `update`, `destroy`).
- CSV: `GET /admin/master/csv/categories/export`, `POST /admin/master/csv/categories/import`, `GET /admin/master/csv/products/export`, `POST /admin/master/csv/products/import`, `GET /admin/master/csv/promotions/export`, dan `GET /admin/master/csv/users/export`.
- Workspace: `GET /admin/analisis`, `/admin/produk`, `/admin/pengguna`, `/admin/promosi`, `/admin/riwayat`; terdapat aksi CRUD sesuai halaman dan `GET /admin/riwayat/export`.
- Admin juga mendapat akses order bersama role terkait: `GET /orders`, `GET /orders/{order}`, sinkronisasi pembayaran, konfirmasi cash, update status, dan pembatalan sesuai aturan service.
- Penghapusan pada master data menjaga referensi transaksi: produk/promosi yang sudah dipakai dinonaktifkan, sedangkan penghapusan pengguna menonaktifkan akun. Tidak ada route admin untuk menghapus order atau payment.

### Route order lintas role

| Method | URI | Role / catatan |
|---|---|---|
| `GET` | `/orders` (`orders.index`) | Pembeli, kasir, dapur, admin; hasil pembeli dibatasi ke order sendiri. |
| `GET` | `/orders/{order}` (`orders.show`) | Pembeli, kasir, dapur, admin; akses pembeli diverifikasi sebagai pemilik. |
| `POST` | `/orders/{order}/payment/sync` (`orders.payment.sync`) | Pembeli, kasir, admin; pembeli hanya dapat menyinkronkan order sendiri. |
| `PATCH` | `/orders/{order}/status` (`orders.status.update`) | Dapur, kasir, admin; transisi tetap diperiksa oleh state machine. |
| `POST` | `/orders/{order}/cancel` (`orders.cancel`) | Pembeli, kasir, admin; hanya order belum lunas yang masih `waiting_payment`. |
| `GET` | `/orders/kitchen` (`orders.kitchen`) | Dapur, admin; antrean order yang sudah lunas. |
| `GET` | `/orders/cash-pending` (`orders.cash.pending`) | Kasir, admin; pembayaran tunai menunggu konfirmasi. |

### Webhook Midtrans

`POST /webhooks/midtrans` (`webhooks.midtrans`) adalah endpoint callback server Midtrans tanpa session login. Payload diverifikasi menggunakan signature SHA-512 sebelum memutakhirkan pembayaran. Endpoint ini dikecualikan dari CSRF pada konfigurasi aplikasi.

## 4. Field form penting dan validasi

Validasi berikut merujuk ke request/controller yang menangani form. Aturan file gambar berlaku untuk JPEG, PNG, atau WebP, dengan batas 2 MB, kecuali disebut berbeda.

| Form | Field dan aturan utama |
|---|---|
| Registrasi | `name` wajib, string, maks. 255; `username` wajib, `alpha_dash`, maks. 50, unik; `phone` wajib, maks. 20; `email` wajib, lowercase, valid, maks. 255, unik; `password` wajib, `password_confirmation` harus cocok, mengikuti `Password::defaults()`. Role selalu diset ke `pembeli` oleh server. |
| Login | `password` wajib. Identifier menerima email atau username melalui `login` (atau field `email` pada form lama). Percobaan dibatasi rate limiter; akun nonaktif ditolak. |
| Produk (`/admin/master/products`) | `category_id` wajib dan harus ada; `name` wajib maks. 150; `slug` opsional, unik, maks. 170; `description` opsional maks. 2.000; `price` numerik ≥ 0; `stock` integer ≥ 0; `image` opsional; `is_available` boolean. Workspace `/admin/produk` membuat slug otomatis dan batas deskripsi 1.000 karakter. |
| Kategori | `name` wajib maks. 100; `slug` opsional, unik, maks. 120; `description` opsional maks. 1.000; `image` opsional; `is_active` boolean. |
| Promosi master | `code` wajib, unik, maks. 50, dinormalisasi uppercase; `name` wajib maks. 150; `discount_type` `percentage` atau `fixed`; `discount_value` numerik ≥ 0, persentase maks. 100; `min_order_amount` dan `max_discount` opsional numerik ≥ 0; `start_date` wajib dan `end_date` wajib ≥ tanggal mulai; `is_active` boolean. Form workspace `/admin/promosi` juga membatasi `code` ke `alpha_dash` dan `discount_value` minimal 1; validasi workspace tersebut tidak menerapkan batas atas 100 pada diskon persentase. |
| Pengguna master | `role_id` wajib dan harus ada; `name` wajib maks. 150; `username` wajib `alpha_dash`, unik, maks. 80; `email` wajib valid dan unik, maks. 150; password wajib saat create, opsional saat update, minimal 8 karakter; `phone` opsional maks. 30; `profile_photo` opsional image maks. 2 MB; `is_active` opsional boolean. |
| Pengguna workspace | Form tambah `/admin/pengguna` memakai `name` maks. 255, `username` maks. 100, `email` maks. 255, `phone` maks. 25, `role_id` valid, dan password minimal 8. Edit memakai aturan `UserRequest` master di atas; username/email unik mengabaikan pengguna yang sedang diedit. |
| Cart | Tambah item: `product_id` wajib integer/existing; `quantity` integer 1–99; `notes` opsional maks. 255. Update item menggunakan aturan quantity/notes yang sama. Ketersediaan dan stok diperiksa ulang server. |
| Promo cart | `code` wajib string maks. 50; kode harus aktif, masih dalam masa berlaku, dan memenuhi minimum belanja. |
| Checkout | `payment_method` wajib `qris` atau `cash`; `promo_code` opsional string maks. 50; `notes` opsional maks. 1.000. |
| Profil pembeli | `nama` wajib maks. 255; `email` wajib lowercase, valid, maks. 255, unik selain akun sendiri; `telepon` opsional maks. 25. Foto: field `foto` wajib image jpg/jpeg/png/webp, maks. 2 MB. Ubah password memerlukan `current_password` yang benar dan password baru terkonfirmasi mengikuti `Password::defaults()`. |
| Status order | `status` wajib salah satu status order; `notes` opsional maks. 500. Validasi state machine dan role tetap dilakukan service. Pembatalan menerima `notes` opsional maks. 500. |
| Filter laporan admin | `q` opsional maks. 100; `date_from` tanggal opsional; `date_to` opsional dan tidak boleh sebelum `date_from`; status order/payment dan metode harus termasuk nilai enum yang tersedia. |
| Import CSV | Field `file` wajib, format CSV/TXT, maks. 2 MB. Header kategori minimal `name`; baris kategori memvalidasi nama maks. 120, slug opsional maks. 140, deskripsi maks. 500, dan status boolean. Header produk minimal `category_slug,name,price,stock`; kategori harus ditemukan, nama maks. 150, slug opsional maks. 170, harga numerik ≥ 0, stok integer ≥ 0, dan status ketersediaan boolean. Validasi dilakukan per baris; baris valid tetap diimpor dan ringkasan menampilkan jumlah berhasil/gagal serta nomor baris gagal. |

## 5. Status pesanan dan pembayaran

Status pesanan dan pembayaran adalah dua alur terpisah. Checkout menyimpan order `waiting_payment` dan payment `pending`; status pesanan tidak menjadi `confirmed` sebelum pembayaran tercatat lunas.

### Tunai (`cash`)

1. Pembeli checkout dengan `payment_method=cash`; stok dikurangi dalam transaksi database, snapshot `OrderItem` dibuat, dan order menunggu pembayaran.
2. Kasir/admin mengonfirmasi melalui `POST /orders/{order}/pay/cash/confirm`.
3. Payment berubah dari `pending` menjadi `paid`, `paid_at` dan `confirmed_by` diisi, order menjadi `confirmed`, lalu histori status dicatat.

### QRIS Midtrans Sandbox (`qris`)

1. Checkout membuat order `waiting_payment` dan payment `pending`.
2. Pembeli memanggil `POST /orders/{order}/pay/qris`; server membuat Snap transaction ke endpoint Sandbox dan mengembalikan token/URL pembayaran. Token dapat dipakai ulang selama belum kedaluwarsa.
3. Midtrans mengirim callback ke `/webhooks/midtrans`; signature dan nominal diverifikasi. `POST /orders/{order}/payment/sync` dapat meminta status Core API ketika webhook terlambat.
4. `settlement`, atau `capture` tanpa fraud status `challenge`, menandai payment `paid` dan order `confirmed`. Callback berulang tidak menurunkan status lunas.
5. `expire` menandai payment `expired`; `cancel`/`deny` menandai `failed`. Selama order masih menunggu pembayaran, pesanan dibatalkan dan stok dikembalikan. `pending`/`challenge` tidak melunasi order.

### Perjalanan status order setelah lunas

`confirmed → processing → ready → completed`.

- `dapur` atau `admin`: `confirmed → processing → ready`.
- `kasir`, `dapur`, atau `admin`: `ready → completed`; `completed_at` diisi.
- Pembatalan manual hanya untuk order `waiting_payment` yang belum lunas. Pembeli hanya dapat membatalkan order sendiri; kasir/admin juga dapat membatalkan order yang memenuhi syarat.
- Perubahan dicatat di `order_status_histories`. Pembayaran yang sudah lunas tidak dapat dibatalkan melalui alur pembatalan ini.

## 6. Akun demo dan menjalankan lokal

Seeder dijalankan berurutan oleh `DatabaseSeeder`: role, pengguna, kategori, produk, promosi, lalu transaksi demo. Akun demo menggunakan password yang sama; password disimpan dengan hashing Laravel. Gunakan hanya untuk development dan ganti sebelum aplikasi dipakai sungguhan.

| Role | Username | Email | Password development |
|---|---|---|---|
| Admin | `admin_ipk` | `admin@ipk.test` | `IPK123` |
| Kasir | `kasir_aul` | `aultsaqif@ipk.test` | `IPK123` |
| Dapur | `dapur_aqmal` | `aqmal@ipk.test` | `IPK123` |
| Pembeli | `pembeli_Raihan` | `raihannisn@ipk.test` | `IPK123` |

Seeder juga membuat empat kategori, sembilan produk makanan/minuman, dua promosi, cart demo, dan satu order cash lunas beserta item serta histori status.

Langkah setup dari root repository:

1. `composer install`
2. Salin `.env.example` menjadi `.env`; sesuaikan koneksi database. Untuk QRIS Sandbox, isi `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, dan `MIDTRANS_MERCHANT_ID`; pastikan `MIDTRANS_IS_PRODUCTION=false`. Jangan commit `.env` atau credential.
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan storage:link`
6. `npm install` lalu `npm run dev` untuk asset frontend.
7. Jalankan aplikasi, misalnya `php artisan serve`.
8. Verifikasi dengan `php artisan test`.
