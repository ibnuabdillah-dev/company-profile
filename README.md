# Company Profile

Website Company Profile yang dibangun menggunakan Laravel sebagai sistem informasi untuk menampilkan informasi perusahaan dan mengelola konten website melalui halaman administrator.

## Fitur Utama

### Website Publik
- Halaman Beranda.
- Halaman Tentang Perusahaan.
- Halaman Produk dan Layanan.
- Halaman Detail Layanan.
- Halaman Kontak.
- Halaman Artikel dan Berita.

### Admin Dashboard
- Login dan Logout administrator menggunakan Session Laravel.
- Dashboard dengan ringkasan jumlah data.
- Pengelolaan Artikel dan Berita (CRUD).
- Pengelolaan Profil Perusahaan.
- Pengelolaan Produk dan Layanan (CRUD).
- Pengelolaan Galeri (CRUD).
- Upload dan pengelolaan gambar.
- Riwayat aktivitas administrator.
- Laporan Produk dan Layanan dalam format PDF.

## Teknologi yang Digunakan

- **Framework:** Laravel 13
- **Bahasa Pemrograman:** PHP 8.3
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript
- **CSS Framework:** Bootstrap 5.3
- **Build Tool:** Vite
- **PDF Generator:** DomPDF

## Persyaratan Sistem

Pastikan perangkat sudah memiliki:
- PHP 8.3 atau versi yang sesuai.
- Composer.
- Node.js dan NPM.
- MySQL.
- Web server lokal seperti Laragon.

## Instalasi Project

### 1. Clone Repository

```bash
git clone URL_REPOSITORY
```

Masuk ke folder project:

```bash
cd company_profile
```

### 2. Install Dependency Laravel

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hri_company
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi MySQL masing-masing.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Buat Database

Buat database MySQL dengan nama:

```text
hri_company
```

### 6. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat tabel database sekaligus mengisi data awal yang disediakan melalui seeder.

### 7. Install Dependency Frontend

```bash
npm install
```

### 8. Build Asset

```bash
npm run build
```

### 9. Buat Storage Link

```bash
php artisan storage:link
```

### 10. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

Halaman administrator dapat diakses melalui:

```text
http://127.0.0.1:8000/admin/login
```

## Struktur Pengelolaan Admin

| Menu | Fungsi |
|---|---|
| Dashboard | Menampilkan ringkasan data dan aktivitas |
| Artikel | Mengelola artikel dan berita |
| Profil Perusahaan | Mengelola informasi perusahaan |
| Produk/Layanan | Mengelola produk dan layanan |
| Galeri | Mengelola dokumentasi gambar |
| Laporan | Menampilkan dan mengekspor laporan PDF |

## Catatan

- File `.env` tidak disertakan dalam repository karena berisi konfigurasi lokal.
- Gunakan `.env.example` sebagai template konfigurasi.
- Folder `vendor`, `node_modules`, dan `public/build` dapat dibuat kembali melalui proses instalasi.
- Pastikan konfigurasi database sudah benar sebelum menjalankan migration.
- Ganti kredensial administrator awal sebelum aplikasi digunakan pada lingkungan produksi.

---

**Company Profile**  
Built with Laravel.