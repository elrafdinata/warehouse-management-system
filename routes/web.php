<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoodsIssueController;
use App\Http\Controllers\GoodsReceiptController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

// ===== AUTH =====
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== APP =====
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));

    // Global Search API
    Route::get('api/search', [\App\Http\Controllers\SearchController::class, 'search'])->name('api.search');

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');

    // Master Data
    Route::middleware('permission:raw-material.view')->group(function () {
        Route::resource('raw-materials', RawMaterialController::class)->parameters(['raw-materials' => 'rawMaterial']);
    });
    Route::middleware('permission:supplier.view')->group(function () {
        Route::resource('suppliers', SupplierController::class);
    });
    Route::middleware('permission:warehouse.view')->group(function () {
        Route::resource('warehouses', WarehouseController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
    });
    Route::get('inventories', [InventoryController::class, 'index'])->middleware('permission:inventory.view')->name('inventories.index');

    // Transaksi
    Route::middleware('permission:goods-receipt.view')->group(function () {
        Route::resource('goods-receipts', GoodsReceiptController::class)->except(['edit', 'update', 'destroy']);
    });
    Route::middleware('permission:goods-issue.view')->group(function () {
        Route::resource('goods-issues', GoodsIssueController::class)->except(['edit', 'update', 'destroy']);
    });
    Route::middleware('permission:purchase-request.view')->group(function () {
        Route::resource('purchase-requests', PurchaseRequestController::class)->except(['edit', 'update', 'destroy']);
        Route::post('purchase-requests/{purchaseRequest}/submit', [PurchaseRequestController::class, 'submit'])->name('purchase-requests.submit');
        Route::post('purchase-requests/{purchaseRequest}/cancel', [PurchaseRequestController::class, 'cancel'])->name('purchase-requests.cancel');
    });
    Route::middleware('permission:purchase-order.view')->group(function () {
        Route::resource('purchase-orders', PurchaseOrderController::class)->except(['edit', 'update', 'destroy']);
    });
    Route::middleware('permission:stock-opname.view')->group(function () {
        Route::resource('stock-opnames', StockOpnameController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
    });

    // Persetujuan
    Route::middleware('permission:approval.view')->group(function () {
        Route::get('approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::post('approvals/{approval}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('approvals/{approval}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');
    });

    // Analitik
    Route::get('reports', [ReportController::class, 'index'])->middleware('permission:report.view')->name('reports.index');
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:audit.view')->name('activity-logs.index');

    // Notifikasi (semua user authenticated)
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    // Sistem
    Route::get('users', [UserController::class, 'index'])->middleware('permission:user.manage')->name('users.index');
    Route::resource('roles', RoleController::class)->except(['show', 'create', 'store', 'destroy'])->middleware('permission:role.manage');
    Route::get('settings', [SettingsController::class, 'index'])->middleware('permission:settings.update')->name('settings.index');

    // Profil
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
});
