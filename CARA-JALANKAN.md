# 🚀 WMS Belia — Cara Menjalankan

## Prasyarat (install di komputer Anda)
1. **PHP 8.3+** dengan ekstensi: mbstring, xml, sqlite3 (atau pdo_mysql), gd, bcmath, intl, curl, zip
2. **Composer** — https://getcomposer.org
3. **Node.js 20+** & **npm** — https://nodejs.org
4. **Git** (opsional)

## Langkah-langkah

```bash
# 1. Ekstrak ZIP ke folder, misal: C:\wms-belia  atau  ~/Projects/wms-belia
#    (gunakan WinRAR / 7-Zip / unzip wms-belia-source.zip -d wms-belia)

# 2. Masuk ke folder project
cd wms-belia

# 3. Install dependency PHP
composer install

# 4. Install dependency frontend
npm install

# 5. Salin file environment
cp .env.example .env
#    (di Windows: copy .env.example .env)

# 6. Generate application key
php artisan key:generate

# 7. Jalankan database migration + seed data demo
php artisan migrate:fresh --seed

# 8. Build aset frontend
npm run build

# 9. Jalankan server
php artisan serve
```

Buka browser ke: **http://localhost:8000/login**

---

## 🔑 Akun Demo (password: `password`)

| Username | Role | Cocok untuk... |
|----------|------|----------------|
| `admin` | Administrator | Test semua fitur tanpa batas |
| `direktur` | Direktur | Lihat executive dashboard & approval akhir |
| `manager` | Manager Gudang | Approval PR/PO, monitoring KPI |
| `supervisor` | Supervisor | Approval operasional harian |
| `operator` | Operator | Test batasan RBAC (tidak bisa akses settings) |
| `purchasing` | Purchasing | Buat PR & PO |
| `qc` | Quality Control | Approve/reject hasil inspeksi |
| `auditor` | Auditor | Read-only, lihat audit log |

---

## 🎨 Fitur untuk Demo

- Toggle **Dark Mode** (kanan atas, ikon matahari/bulan)
- Coba **Approval workflow** (login sebagai supervisor → buka Persetujuan → Approve dokumen)
- **Tambah Bahan Baku** (login admin → Bahan Baku → Tambah)
- Lihat **Dashboard eksekutif** dengan chart pergerakan & kesehatan stok

---

## ⚠️ Catatan

- Database default: **SQLite** (`database/database.sqlite`) — cukup untuk demo
- Untuk produksi, ganti ke MySQL di `.env`:
  ```
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_DATABASE=wms_belia
  DB_USERNAME=root
  DB_PASSWORD=
  ```
- File `vendor/` dan `node_modules/` sengaja tidak disertakan (regenerasi otomatis di langkah 3 & 4)
