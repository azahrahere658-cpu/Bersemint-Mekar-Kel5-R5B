# Bersemint Dashboard + Midtrans — Laravel 12 siap jalan

Aplikasi toko bouquet: dashboard publik (`/`), checkout Midtrans Snap (`/checkout`),
webhook (`/midtrans/notification`), dan panel admin (`/admin`).

## 1. Syarat

- PHP ^8.2, Composer, SQLite (default, tanpa setup DB)
- Kunci Midtrans Sandbox dari https://dashboard.midtrans.com

## 2. Jalan pertama kali

```bash
cd "bersemint-dashboard 2"
composer install
cp .env.example .env          # jika belum ada
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan db:seed           # isi data contoh (produk, review, dll.)

# Akun (sesuai .env / seeder):
# - Admin: username admin | email admin@bersemint.test | password 87654321 (lihat ADMIN_* di .env)
# - Customer: email customer@bersemint.test | password password123
./serve.sh 8080                          # buka http://127.0.0.1:8080
                                         # (serve.sh = artisan serve + limit upload 10 MB,
                                         #  supaya foto HEIC iPhone bisa diunggah;
                                         #  artisan serve biasa hanya 2 MB)
```

> Akun contoh hanya untuk lokal. Di production set `ADMIN_PASSWORD` yang kuat di `.env`
> lalu `php artisan db:seed --class=UserSeeder`. Jangan commit `.env`.

## 3. Konfigurasi wajib di `.env`

```
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxx
MIDTRANS_IS_PRODUCTION=false
WHATSAPP_NUMBER=6281234567890
```

Dashboard Midtrans → Settings → Configuration → Payment Notification URL:

```
https://DOMAIN-ANDA/midtrans/notification
```

Kartu uji sandbox: `4811 1111 1111 1114` (CVV 123, OTP 112233).

## 4. Akun & peran

### Login Admin (label kredensial)

| Label | Nilai |
|---|---|
| **URL login admin** | `http://localhost:8080/admin/login` |
| **Username admin** | `admin` |
| **Password admin** | `87654321` |
| **Username customer** | `customer` |
| **Password customer** | `password123` |

| URL | Akses |
|---|---|
| `/` | Publik (katalog + checkout) |
| `/masuk` | **Semua peran**: pelanggan → beranda, admin → panel admin. Identifier boleh username **atau email** |
| `/daftar` | Selalu jadi akun `customer` (tidak ada self-register admin) |
| `/admin/login` | Hanya role `admin` (customer ditolak dengan pesan yang sama persis) |
| `/admin` | Dashboard statistik + pesanan terbaru |
| `/admin/products` | Kelola produk: tambah, ubah, hapus, upload foto, aktif/nonaktif |
| `/admin/orders` + `/admin/orders/{id}` | Daftar pesanan (filter status + cari) dan detail item |

## 5. Yang diperbaiki dari potongan kode awal

- Scaffold Laravel 12 lengkap (sebelumnya hanya snippet `web.snippet.php` / `services.snippet.php`).
- `Kernel.php` + `RouteServiceProvider.php` gaya Laravel 10 dihapus; middleware
  (`admin`, `guest`, CSRF-except webhook) pindah ke `bootstrap/app.php`.
- `VerifyCsrfToken.php` usang dihapus (CSRF dikecualikan via `validateCsrfTokens`).
- Konflik migrasi `users` (bawaan Laravel vs custom) diganti jadi
  `add_username_role_to_users_table` (alter, bukan create) + FK `orders.user_id`.
- File yang hilang ditambahkan: `Product` model + migrasi + `ProductSeeder` +
  `ProductFactory`, `DatabaseSeeder`, `.env.example`, gambar placeholder.
- `DashboardController` hanya tampilkan produk aktif; `User` pakai
  `HasFactory`/`Notifiable` + relasi orders.
- Tes: `php artisan test` → 6 passed (home, redirect admin, tolak customer,
  validasi checkout, tolak webhook palsu).

## 6. Perintah berguna

```bash
php artisan route:list
php artisan test
php artisan db:seed --class=ProductSeeder
php artisan db:seed --class=UserSeeder
```
