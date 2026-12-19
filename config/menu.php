<?php

/**
 * Struktur menu sidebar WMS Belia.
 * Setiap item: label, icon, route (nama route), permission (opsional).
 * Section: kelompok menu.
 */
return [
    [
        'section' => 'Utama',
        'items' => [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'dashboard', 'permission' => 'dashboard.view'],
        ],
    ],
    [
        'section' => 'Master Data',
        'items' => [
            ['label' => 'Bahan Baku', 'icon' => 'flask', 'route' => 'raw-materials.index', 'permission' => 'raw-material.view'],
            ['label' => 'Pemasok', 'icon' => 'truck', 'route' => 'suppliers.index', 'permission' => 'supplier.view'],
            ['label' => 'Gudang', 'icon' => 'warehouse', 'route' => 'warehouses.index', 'permission' => 'warehouse.view'],
            ['label' => 'Stok Inventaris', 'icon' => 'boxes', 'route' => 'inventories.index', 'permission' => 'inventory.view'],
        ],
    ],
    [
        'section' => 'Transaksi',
        'items' => [
            ['label' => 'Penerimaan Barang', 'icon' => 'package-check', 'route' => 'goods-receipts.index', 'permission' => 'goods-receipt.view'],
            ['label' => 'Pengeluaran Barang', 'icon' => 'package-x', 'route' => 'goods-issues.index', 'permission' => 'goods-issue.view'],
            ['label' => 'Permintaan Pembelian', 'icon' => 'clipboard-check', 'route' => 'purchase-requests.index', 'permission' => 'purchase-request.view'],
            ['label' => 'Pesanan Pembelian', 'icon' => 'file-text', 'route' => 'purchase-orders.index', 'permission' => 'purchase-order.view'],
            ['label' => 'Stock Opname', 'icon' => 'scan-line', 'route' => 'stock-opnames.index', 'permission' => 'stock-opname.view'],
        ],
    ],
    [
        'section' => 'Persetujuan',
        'items' => [
            ['label' => 'Pusat Persetujuan', 'icon' => 'shield-check', 'route' => 'approvals.index', 'permission' => 'approval.view', 'badge' => 'pending_approvals'],
        ],
    ],
    [
        'section' => 'Analitik',
        'items' => [
            ['label' => 'Laporan', 'icon' => 'bar-chart', 'route' => 'reports.index', 'permission' => 'report.view'],
            ['label' => 'Riwayat Aktivitas', 'icon' => 'activity', 'route' => 'activity-logs.index', 'permission' => 'audit.view'],
        ],
    ],
    [
        'section' => 'Sistem',
        'items' => [
            ['label' => 'Manajemen Pengguna', 'icon' => 'users', 'route' => 'users.index', 'permission' => 'user.manage'],
            ['label' => 'Peran & Hak Akses', 'icon' => 'git-branch', 'route' => 'roles.index', 'permission' => 'role.manage'],
            ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'settings.index', 'permission' => 'settings.update'],
        ],
    ],
];
