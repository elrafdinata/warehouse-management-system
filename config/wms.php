<?php

return [
    'company' => [
        'name' => 'PT Belia Global Kosmedika',
        'short_name' => 'WMS Belia',
        'tagline' => 'Enterprise Warehouse Management System',
        'industry' => 'Manufaktur Kosmetik — Produksi Filling',
    ],

    // Versi aplikasi (untuk sidebar & footer)
    'version' => '1.0.0',
    'build' => '2026.07',

    // Role key => label Indonesia
    'roles' => [
        'administrator' => 'Administrator',
        'direktur' => 'Direktur / General Manager',
        'manager' => 'Manager Gudang',
        'supervisor' => 'Supervisor Gudang',
        'admin_warehouse' => 'Admin Gudang',
        'operator' => 'Operator Gudang',
        'purchasing' => 'Purchasing',
        'qc' => 'Quality Control',
        'auditor' => 'Auditor',
    ],

    // Deskripsi tiap role untuk User Management
    'role_descriptions' => [
        'administrator' => 'Akses penuh seluruh sistem, pengaturan, user, role, backup, dan audit log.',
        'direktur' => 'Persetujuan akhir, ringkasan eksekutif, laporan menyeluruh.',
        'manager' => 'Menyetujui PR/PO/Adjustment/Opname, monitoring KPI gudang.',
        'supervisor' => 'Validasi penerimaan, pengeluaran, stok; bawahan operator.',
        'admin_warehouse' => 'Input master data, supplier, material, transaksi. Tidak menyetujui.',
        'operator' => 'Scan barcode, barang masuk/keluar, stock opname harian.',
        'purchasing' => 'Membuat PR & PO, mengelola pemasok, persetujuan sesuai level.',
        'qc' => 'Inspeksi barang masuk, approve/reject QC, input hasil inspeksi.',
        'auditor' => 'Hanya baca — melihat seluruh histori dan audit log.',
    ],

    // Grup permission untuk UI Role Management
    'permission_groups' => [
        'Dashboard' => ['dashboard.view', 'dashboard.executive'],
        'Bahan Baku' => ['raw-material.view', 'raw-material.create', 'raw-material.update', 'raw-material.delete'],
        'Pemasok' => ['supplier.view', 'supplier.create', 'supplier.update', 'supplier.delete'],
        'Gudang' => ['warehouse.view', 'warehouse.create', 'warehouse.update', 'warehouse.delete'],
        'Stok' => ['inventory.view', 'inventory.adjust'],
        'Penerimaan' => ['goods-receipt.view', 'goods-receipt.create', 'goods-receipt.approve'],
        'Pengeluaran' => ['goods-issue.view', 'goods-issue.create', 'goods-issue.approve'],
        'Permintaan Pembelian' => ['purchase-request.view', 'purchase-request.create', 'purchase-request.approve'],
        'Pesanan Pembelian' => ['purchase-order.view', 'purchase-order.create', 'purchase-order.approve'],
        'Stock Opname' => ['stock-opname.view', 'stock-opname.create', 'stock-opname.approve'],
        'Persetujuan' => ['approval.view', 'approval.approve', 'approval.reject'],
        'Laporan' => ['report.view', 'report.export', 'report.print'],
        'Pengguna' => ['user.manage', 'role.manage'],
        'Audit' => ['audit.view'],
        'Pengaturan' => ['settings.update', 'backup.manage'],
    ],

    // Mapping role => permission (digunakan seeder)
    'role_permissions' => [
        'administrator' => ['*'],
        'direktur' => ['dashboard.view', 'dashboard.executive', 'approval.view', 'approval.approve', 'approval.reject',
                       'report.view', 'report.export', 'report.print', 'purchase-request.approve',
                       'purchase-order.approve', 'goods-issue.approve', 'audit.view', 'warehouse.view',
                       'raw-material.view', 'supplier.view', 'inventory.view'],
        'manager' => ['dashboard.view', 'raw-material.view', 'supplier.view', 'warehouse.view',
                      'inventory.view', 'goods-receipt.view', 'goods-issue.view', 'goods-issue.approve',
                      'purchase-request.view', 'purchase-request.approve', 'purchase-order.view',
                      'purchase-order.approve', 'stock-opname.view', 'stock-opname.approve',
                      'inventory.adjust', 'approval.view', 'approval.approve', 'approval.reject',
                      'report.view', 'report.export'],
        'supervisor' => ['dashboard.view', 'raw-material.view', 'supplier.view', 'warehouse.view',
                         'inventory.view', 'goods-receipt.view', 'goods-receipt.create', 'goods-receipt.approve',
                         'goods-issue.view', 'goods-issue.create', 'stock-opname.view', 'stock-opname.create',
                         'approval.view', 'approval.approve'],
        'admin_warehouse' => ['dashboard.view', 'raw-material.view', 'raw-material.create', 'raw-material.update',
                              'supplier.view', 'supplier.create', 'supplier.update', 'warehouse.view',
                              'inventory.view', 'goods-receipt.view', 'goods-receipt.create', 'goods-issue.view',
                              'goods-issue.create', 'stock-opname.view', 'stock-opname.create',
                              'purchase-request.view', 'purchase-request.create', 'report.view'],
        'operator' => ['dashboard.view', 'raw-material.view', 'warehouse.view', 'inventory.view',
                       'goods-receipt.view', 'goods-receipt.create', 'goods-issue.view', 'goods-issue.create',
                       'stock-opname.view', 'stock-opname.create'],
        'purchasing' => ['dashboard.view', 'raw-material.view', 'supplier.view', 'supplier.create', 'supplier.update',
                         'purchase-request.view', 'purchase-request.create', 'purchase-request.approve',
                         'purchase-order.view', 'purchase-order.create', 'goods-receipt.view', 'report.view'],
        'qc' => ['dashboard.view', 'raw-material.view', 'goods-receipt.view', 'goods-receipt.approve',
                 'inventory.view', 'report.view'],
        'auditor' => ['dashboard.view', 'raw-material.view', 'supplier.view', 'warehouse.view', 'inventory.view',
                      'goods-receipt.view', 'goods-issue.view', 'purchase-request.view', 'purchase-order.view',
                      'stock-opname.view', 'approval.view', 'audit.view', 'report.view', 'report.export', 'report.print'],
    ],

    // Accent colors untuk Settings tema
    'accent_colors' => [
        'blue' => '#2563EB',
        'emerald' => '#10B981',
        'violet' => '#7C3AED',
        'amber' => '#F59E0B',
        'rose' => '#F43F5E',
    ],
];
