# 🖥️ WMS Belia — Setup di Laragon (Panduan Lengkap)

Laragon = environment lokal untuk Windows yang sudah include **PHP, MySQL, Apache/Nginx, Composer** sekaligus. Cocok banget untuk Laravel.

---

## 📥 Langkah 1: Install Laragon (jika belum)

1. Download dari **https://laragon.org/download/**
2. Pilih **Laragon Full** (sudah include PHP 8.x, MySQL, Apache, Composer, Node.js, Redis)
3. Install di `C:\laragon\` (default)
4. Buka Laragon → klik **Start All**

> Setelah Laragon jalan, otomatis tersedia:
> - MySQL di port 3306 (user: `root`, password: **kosong**)
> - PHP bisa dipanggil dari terminal
> - Virtual host `.test` otomatis (cth: `wms-belia.test`)

---

## 📂 Langkah 2: Letakkan Project di Laragon

1. Ekstrak file `wms-belia-source.zip`
2. Pindahkan folder hasil ekstrak ke:
   ```
   C:\laragon\www\wms-belia\
   ```
   (folder `www` adalah document root Laragon)

Struktur akhir:
```
C:\laragon\www\wms-belia\
├── app\
├── database\
├── resources\
├── composer.json
├── .env.example.laragon   ← saya sediakan
└── ...
```

---

## ⚙️ Langkah 3: Setup Environment (.env)

Buka terminal Laragon (klik **Terminal** di aplikasi Laragon, atau buka Command Prompt):

```bash
cd C:\laragon\www\wms-belia

# Salin .env khusus Laragon (pakai MySQL)
copy .env.example.laragon .env
# (di PowerShell: Copy-Item .env.example.laragon .env)

# Generate application key
php artisan key:generate
```

> File `.env.example.laragon` sudah saya setting pakai MySQL Laragon (user: root, password kosong, db: wms_belia).

---

## 🗄️ Langkah 4: Buat Database MySQL

Ada 2 cara:

### Cara A — Lewat Terminal (HeidiSQL / MySQL CLI)
```bash
mysql -u root -e "CREATE DATABASE wms_belia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Cara B — Lewat HeidiSQL (GUI bawaan Laragon)
1. Klik **Database** → **HeidiSQL** di Laragon
2. Klik **New** → Session name: `Laragon` → buka
3. Klik kanan di panel kiri → **Create new** → **Database**
4. Nama: `wms_belia` → Charset: `utf8mb4_unicode_ci` → OK

---

## 📦 Langkah 5: Install Dependency

**PENTING:** Jalankan di terminal Laragon (atau pastikan PHP & Composer ada di PATH)

```bash
cd C:\laragon\www\wms-belia

# Install dependency PHP (Laravel + Spatie dll)
composer install

# Install dependency frontend
npm install

# Build aset Tailwind & JS
npm run build
```

> ⏱️ `composer install` & `npm install` butuh internet, biasanya 3-10 menit tergantung koneksi.

---

## 🚀 Langkah 6: Migrasi Database + Isi Data Demo

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat **44 tabel** di database `wms_belia`
- Mengisi data demo: 9 user, 21 bahan baku, 8 supplier, 4 gudang, 10 PR, 6 PO, 12 approval, dll

---

## 🌐 Langkah 7: Akses Aplikasi

Pastikan **Apache** & **MySQL** di Laragon sedang running (tombol hijau).

### Pilihan A — Lewat Virtual Host `.test` (rekomendasi, otomatis)
Buka browser → kunjungi:
```
http://wms-belia.test
```
(Laragon otomatis redirect ke project Anda, asalkan folder namanya `wms-belia`)

> Jika `.test` tidak jalan, pastikan fitur virtual host aktif:
> Laragon → Menu (ikon hamburger) → Preferences → tab **General** → centang **Auto virtual hosts**
> Lalu restart Apache.

### Pilihan B — Lewat localhost + port (fallback)
```bash
php artisan serve
```
Lalu buka: `http://localhost:8000`

---

## 🔑 Login

| Username | Password | Keterangan |
|----------|----------|------------|
| `admin` | `password` | Akses penuh |
| `manager` | `password` | Approval & KPI |
| `supervisor` | `password` | Approval harian |
| `purchasing` | `password` | PR & PO |
| `operator` | `password` | Barang masuk/keluar |
| `auditor` | `password` | Read-only |

Buka semua daftar akun di halaman login (panel "Akun Demo").

---

## 🛠️ Troubleshooting Umum

### ❌ "composer tidak dikenali"
- Buka terminal dari aplikasi Laragon (bukan CMD biasa)
- Atau tambahkan path Composer ke Environment Variable Windows

### ❌ "php artisan migrate" error `Access denied for user 'root'`
- Cek password MySQL di `.env` (Laragon default: kosong)
- Atau buka MySQL di Laragon → set password, lalu update `DB_PASSWORD=` di `.env`

### ❌ Halaman blank / 500 error
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan key:generate
```

### ❌ Chart tidak muncul di dashboard
- Pastikan ada koneksi internet (ApexCharts di-load via CDN)
- Atau cek console browser (F12) untuk error

### ❌ "No application encryption key has been specified"
```bash
php artisan key:generate
```

### ❌ `wms-belia.test` tidak bisa dibuka
1. Laragon → Preferences → Services & Ports → pastikan **Apache** aktif
2. General → centang **Auto virtual hosts** + set address `C:\laragon\www`
3. Restart All

### ❌ npm install lambat / error
```bash
# Coba hapus cache dulu
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
```

---

## ✅ Checklist Akhir

- [ ] Laragon terinstall & running (Apache + MySQL hijau)
- [ ] Folder project di `C:\laragon\www\wms-belia\`
- [ ] `.env` sudah ada (hasil copy dari `.env.example.laragon`)
- [ ] `php artisan key:generate` sudah dijalankan
- [ ] Database `wms_belia` sudah dibuat di MySQL
- [ ] `composer install` & `npm install` sudah selesai
- [ ] `npm run build` sudah dijalankan
- [ ] `php artisan migrate:fresh --seed` berhasil
- [ ] Buka `http://wms-belia.test` → halaman login muncul
- [ ] Login dengan `admin` / `password` → dashboard tampil

---

## 📞 Bila Masih Bermasalah

Kirim screenshot error ke saya, sebutkan:
1. Langkah mana yang gagal
2. Pesan error lengkap
3. Versi PHP (`php -v`) & versi Laragon
