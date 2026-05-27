# CATAT — Aplikasi Pencatatan Keuangan

Aplikasi pencatatan pemasukan & pengeluaran berbasis web menggunakan **CodeIgniter 4** dan **Tailwind CSS**.

## Fitur
- Catat transaksi pemasukan & pengeluaran
- Kategori kustom per user
- Dashboard ringkasan keuangan bulanan
- Laporan tahunan & bulanan dengan grafik
- Export transaksi ke CSV
- Autentikasi (register, login, lupa password)
- Tampilan responsif (mobile & desktop)

## Teknologi
- PHP 8.1+ / CodeIgniter 4
- MySQL / MariaDB
- Tailwind CSS (CDN)
- Chart.js, Flatpickr, Feather Icons

## Instalasi Lokal

### 1. Clone & install dependensi
```bash
git clone https://github.com/username/project-catatan.git
cd project-catatan
composer install
```

### 2. Konfigurasi environment
```bash
cp .env.example .env
# Edit .env: isi database, baseURL, dll
```

### 3. Generate encryption key
```bash
php spark key:generate
```

### 4. Buat database & jalankan migrasi
```bash
# Buat database di MySQL terlebih dahulu
php spark migrate
php spark db:seed InitialDataSeeder   # (opsional) data awal kategori
```

### 5. Jalankan server lokal
```bash
php spark serve
# Akses: http://localhost:8080
```

## Deploy ke Shared Hosting

1. Upload semua file **kecuali** `vendor/` ke hosting
2. Jalankan `composer install --no-dev` di server (atau upload `vendor/` dari lokal)
3. Pastikan `public/` adalah **document root** (atau buat `.htaccess` redirect)
4. Buat file `.env` di server (jangan upload dari lokal)
5. Set `CI_ENVIRONMENT = production` dan `app.forceGlobalSecureRequests = true` di `.env`
6. Pastikan folder `writable/` punya permission **755** atau **775**

## Keamanan
- File `.env` **tidak** masuk Git (sudah ada di `.gitignore`)
- Pastikan `encryption.key` sudah di-generate sebelum production
- Aktifkan `cookie.secure = true` di `.env` jika menggunakan HTTPS

## Struktur Folder
```
app/
├── Controllers/   # AuthController, TransactionController, dll
├── Models/        # TransactionModel, CategoryModel, dll
├── Views/         # layouts/, auth/, transactions/, dll
├── Config/        # Routes.php, Filters.php, dll
└── Filters/       # AuthFilter.php
public/            # Document root — index.php & assets
writable/          # Cache, session, logs (tidak di-commit)
```

## Lisensi
MIT
