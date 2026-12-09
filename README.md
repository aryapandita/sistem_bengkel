# Sistem Informasi Bengkel

Aplikasi web **Sistem Informasi Bengkel** berbasis **Laravel 11** dan **PHP 8.2+** dengan database **MySQL/MariaDB**. Dibangun untuk kebutuhan manajemen operasional bengkel kendaraan mulai dari pendaftaran order servis, pencatatan jasa & sparepart (otomatis mengurangi/mengembalikan stok melalui database transaction), pembayaran, cetak nota A4 & struk thermal 80mm PDF, hingga laporan pendapatan dan stok menipis.

## Fitur Utama
- **Autentikasi & Hak Akses Multi-Role** (`admin`, `kasir`, `mekanik`, `pelanggan`) menggunakan Laravel Breeze, middleware `role`, dan `ServiceOrderPolicy`.
- **Dashboard Multi-Role** dengan ringkasan statistik dan tombol aksi cepat sesuai peran pengguna.
- **Data Master Lengkap** (CRUD dari awal tanpa template admin): User, Mekanik, Pelanggan, Kendaraan, Jasa Servis, dan Sparepart dengan pencarian, pagination, validasi, dan soft delete.
- **Order Servis & Detail Pengerjaan**:
  - Pencarian pelanggan & kendaraan saat membuat order.
  - Pencegahan order ganda untuk kendaraan yang masih berstatus aktif.
  - Pengurangan stok otomatis saat sparepart ditambahkan dan pengembalian stok saat item dihapus atau order dibatalkan (menggunakan `DB::transaction` + `lockForUpdate`).
  - Perubahan status satu klik (`Antre` -> `Dikerjakan` -> `Selesai` -> `Diambil`).
- **Riwayat Servis Kendaraan**, termasuk tanggal terakhir ganti oli (jasa berkategori `Ganti Oli`).
- **Pembayaran, Nota PDF & Struk Thermal 80mm PDF** menggunakan DomPDF.
- **Laporan PDF**: pendapatan harian, bulanan, sparepart terpakai, dan daftar sparepart dengan stok di bawah minimum.

## Langkah Instalasi

1. **Clone repository & masuk ke folder proyek**
   ```bash
   git clone <url-repo-anda> sistem-informasi-bengkel
   cd sistem-informasi-bengkel
   ```

2. **Instal dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi database MySQL/MariaDB di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_bengkel
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Buat database `db_bengkel` di MySQL/MariaDB Anda.

4. **Jalankan Migration & Seeder**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

## Cara Mengatur Ukuran Kertas Struk (80mm)

Pengaturan identitas bengkel dan ukuran kertas struk tersimpan di [`config/bengkel.php`](config/bengkel.php):

```php
'struk' => [
    'paper_width_pt' => (float) env('STRUK_WIDTH_PT', 226.77),
    'paper_height_pt' => (float) env('STRUK_HEIGHT_PT', 850.00),
],
```

- **Konversi satuan**: `1 mm = 2.83465 pt`. Untuk kertas thermal **80mm**, lebarnya adalah `80 × 2.83465 = 226.77 pt`.
- Jika ingin menggunakan kertas **58mm**, ubah `STRUK_WIDTH_PT=164.41` di file `.env` (atau ubah langsung nilai default di `config/bengkel.php`).
- Tinggi kertas (`STRUK_HEIGHT_PT`) dapat disesuaikan jika daftar item pada struk sangat panjang.

## Akun Login Contoh (Hasil Seeder)

Semua akun contoh menggunakan password: `password`

| Role | Email | Password | Hak Akses Utama |
|---|---|---|---|
| `admin` | `admin@bengkel.test` | `password` | Kelola user, seluruh data master, order, pembayaran, struk, dan laporan |
| `kasir` | `kasir@bengkel.test` | `password` | Pelanggan, kendaraan, buat order servis, pembayaran, nota & cetak struk |
| `mekanik` | `mekanik@bengkel.test` | `password` | Lihat daftar tugas servis, ubah status pengerjaan, catat jasa & sparepart |
| `pelanggan` | `pelanggan@bengkel.test` | `password` | Lihat kendaraan terdaftar dan riwayat servis pribadi |
