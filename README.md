# WMS Belia — Enterprise Warehouse Management System

**Warehouse Management System Raw Material Produksi Filling — PT Belia Global Kosmedika**

Dibangun dengan Laravel 12, PHP 8.4, TailwindCSS v4, Alpine.js, ApexCharts.

---

## Cara Menjalankan

```bash
# 1. Install dependency
composer install
npm install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 3. Database (SQLite sudah dikonfigurasi, atau ganti ke MySQL di .env)
php artisan migrate:fresh --seed

# 4. Build assets
npm run build       # produksi
# atau
npm run dev         # development (hot reload)

# 5. Jalankan server
php artisan serve
```

Buka **http://localhost:8000/login**

---

## Akun Demo

Semua kata sandi: `password`

| Username | Role | Akses |
|----------|------|-------|
| `admin` | Administrator | Akses penuh seluruh sistem |
| `direktur` | Direktur | Approval akhir, laporan eksekutif |
| `manager` | Manager Gudang | Approval PR/PO/Adjustment, KPI |
| `supervisor` | Supervisor | Validasi operasional, approval |
| `admin_gudang` | Admin Gudang | Input master data & transaksi |
| `operator` | Operator | Scan barang, barang masuk/keluar |
| `purchasing` | Purchasing | PR, PO, supplier |
| `qc` | Quality Control | Inspeksi barang masuk |
| `auditor` | Auditor | Read-only, audit log |

---

## Fitur Utama yang Berfungsi

### ✅ Dashboard Eksekutif
- Hero greeting dengan jam real-time
- 4 KPI cards (Total Bahan, Pemasok, Nilai Persediaan, Pending Approval)
- Chart pergerakan barang 14 hari (ApexCharts)
- Donut chart kesehatan stok
- Antrian persetujuan dengan stepper workflow
- Peringatan stok menipis & habis
- Timeline aktivitas terbaru
- Top suppliers & transaksi hari ini

### ✅ RBAC (Role-Based Access Control)
- 9 role dengan permission granular (42 permission)
- Middleware `permission:` di setiap route
- Sidebar menyesuaikan menu berdasarkan role
- Administrator memiliki akses penuh via Gate::before

### ✅ Workflow Approval Bertingkat
- Purchase Request: Operator → Supervisor → Manager → Direktur
- Purchase Order: Purchasing → Manager → Direktur
- Goods Issue: Operator → Supervisor → Manager
- Stepper visual di setiap dokumen
- Approval/reject dengan komentar + audit trail

### ✅ Modul Master Data
- **Bahan Baku** (CRUD lengkap): 20 material kosmetik realistis
- **Pemasok** (CRUD lengkap): 8 supplier dengan rating
- **Gudang**: 4 gudang dengan zona, rak, visualisasi utilisasi
- **Stok Inventaris**: per material × gudang × batch

### ✅ Modul Transaksi
- **Purchase Request** (PR): dengan priority, timeline, approval
- **Purchase Order** (PO): dengan PPN, diskon, grand total
- **Penerimaan Barang** (Goods Receipt): QC status, batch tracking
- **Pengeluaran Barang** (Goods Issue): tujuan produksi
- **Stock Opname**: progress tracking, variance

### ✅ Sistem
- **Activity Log**: audit trail semua aktivitas (40+ log)
- **Notifikasi**: read/unread, mark all read
- **User Management**: daftar user per role
- **Role Management**: matrix permission dengan checkbox
- **Settings**: theme toggle (light/dark/system), accent colors
- **Profile**: edit profil & ubah password
- **Reports**: 4 tab (Stok, Pergerakan, Pembelian, Pemasok)

### ✅ Design System
- Light & Dark Mode (class-based, persist di localStorage)
- Komponen reusable: Button, Card, Badge, StatCard, EmptyState, Breadcrumb, PageHeader, Icon (70+ SVG)
- Inter & Plus Jakarta Sans font
- Tailwind v4 CSS-first dengan design tokens
- Responsive (mobile, tablet, desktop)
- Soft shadow, rounded corners, micro-interactions

---

## Struktur Project

```
app/
├── Http/Controllers/     # 18 controller (MVC)
├── Models/               # 27 model dengan relasi
├── Traits/Approvable.php # Trait workflow approval
└── Providers/            # Gate super-admin

database/
├── migrations/           # 9 file migration (skema lengkap)
└── seeders/              # 4 seeder (RBAC, master, user, transaksi)

resources/
├── css/app.css           # Design system (Tailwind v4)
├── js/app.js             # Alpine.js + theme manager
└── views/
    ├── components/       # 8 komponen Blade reusable
    ├── partials/         # Sidebar, Topbar, Footer, Flash
    ├── auth/             # Login page (split layout)
    ├── dashboard.blade.php
    ├── raw-materials/    # index, create, edit, show
    ├── suppliers/        # index, create, edit, show
    ├── warehouses/       # index, show
    ├── inventories/      # index
    ├── goods-receipts/   # index, create, show
    ├── goods-issues/     # index, create, show
    ├── purchase-requests/# index, create, show
    ├── purchase-orders/  # index, create, show
    ├── stock-opnames/    # index, show
    ├── approvals/        # index (dengan approve/reject)
    ├── reports/          # index + 4 partial tab
    ├── activity-logs/    # index
    ├── notifications/    # index
    ├── users/            # index
    ├── roles/            # index, edit
    ├── settings/         # index
    └── profile/          # edit

config/
├── wms.php               # Konfigurasi company, roles, permissions, menu
└── menu.php              # Struktur menu sidebar
```

---

## Data Demo

- 9 User (1 per role)
- 20 Bahan Baku (Vitamin E, Glycerin, Stearic Acid, dll.)
- 8 Pemasok (PT Kimia Nusantara, PT Aroma Indonesia, dll.)
- 4 Gudang + 8 Zona + 40 Rak
- 37 Inventaris dengan batch & expired date
- 10 PR, 6 PO, 3 GR, 6 GI, 1 Stock Opname
- 12 Approval dengan workflow bertingkat
- 40 Activity Log
- 45 Notifikasi

---

## Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 12, PHP 8.4 |
| Database | SQLite (dev) / MySQL 8+ (prod) |
| Frontend | Blade, TailwindCSS v4, Alpine.js |
| Charts | ApexCharts |
| RBAC | Spatie Laravel Permission |
| Icons | Custom SVG component (Lucide-style) |
| Build | Vite 7 |
