# Warehouse Management System (WMS)

Sistem informasi **manajemen gudang berbasis web** untuk membantu pengelolaan gudang bahan baku pada perusahaan manufaktur.

> **Jenis proyek:** rancang bangun sistem (proyek akademik/portofolio). Data yang dipakai adalah data contoh, bukan data perusahaan.

## Tujuan

Menggantikan pencatatan stok manual dengan sistem terpusat: persediaan tercatat, penerimaan dan pengeluaran barang terdokumentasi, serta ada alur persetujuan.

## Fitur utama

<!-- PERIKSA tiap baris terhadap kode sebelum di-commit. Hapus yang belum ada. -->
- Autentikasi pengguna (Laravel Breeze)
- Pencatatan persediaan bahan baku
- Penerimaan barang
- Pengeluaran barang
- Alur persetujuan
- Dashboard ringkasan stok

## Teknologi

Laravel 10 · PHP 8.1+ · MySQL · Blade · Tailwind CSS · Alpine.js · Vite · Laravel Breeze · Laravel Sanctum

## Menjalankan secara lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
# buat database MySQL, atur DB_* di .env, lalu:
php artisan migrate --seed
npm install && npm run dev
php artisan serve
```

## Struktur singkat

```
app/Http/Controllers   controller aplikasi
app/Models             model dan relasi
database/migrations    skema database
resources/views        tampilan Blade
routes/web.php         rute aplikasi
```

## Pengembang

Muhamad Rahel Alvizahri · [GitHub](https://github.com/elrafdinata) · [Portofolio](https://elrafdinata.github.io)
