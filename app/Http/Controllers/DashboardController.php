<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\GoodsIssue;
use App\Models\GoodsReceipt;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // ---- KPI inti ----
        $totalMaterials = RawMaterial::count();
        $activeSuppliers = Supplier::where('status', 'aktif')->count();
        $activeWarehouses = Warehouse::where('is_active', true)->count();

        $movementsInToday = InventoryMovement::where('type', 'in')
            ->whereDate('moved_at', today())->sum('quantity');
        $movementsOutToday = InventoryMovement::where('type', 'out')
            ->whereDate('moved_at', today())->sum('quantity');

        // Stok health
        $materials = RawMaterial::with(['inventories' => fn ($q) => $q->select(['raw_material_id', 'quantity', 'reserved_quantity'])])->get();
        $stockAman = $stockMenipis = $stockHabis = 0;
        foreach ($materials as $m) {
            $total = (float) $m->inventories->sum('quantity');
            if ($total <= 0) $stockHabis++;
            elseif ($total <= (float) $m->reorder_point) $stockMenipis++;
            else $stockAman++;
        }

        // Nilai persediaan
        $inventoryValue = Inventory::query()
            ->selectRaw('SUM(quantity * unit_price) as total')->value('total') ?? 0;

        // Pending approvals untuk user ini (berdasarkan role pada current step)
        $pendingApprovals = Approval::where('status', 'pending')
            ->with(['approvable', 'requestedBy', 'steps'])
            ->latest()->limit(6)->get();

        $allPendingCount = Approval::where('status', 'pending')->count();

        // Activity timeline
        $recentActivity = \App\Models\ActivityLog::with('user')->latest()->limit(8)->get();

        // Low stock items
        $lowStock = $materials->filter(fn ($m) => $m->total_stock <= (float) $m->reorder_point && $m->total_stock > 0)
            ->sortBy(fn ($m) => $m->total_stock)->take(5)->values();
        $outOfStock = $materials->filter(fn ($m) => $m->total_stock <= 0)->take(5)->values();

        // ---- CHARTS ----
        // Pergerakan 14 hari terakhir
        $days = collect(range(13, 0))->map(fn ($d) => now()->subDays($d));
        $chartLabels = $days->map(fn ($d) => $d->format('d M'))->values();
        $chartIn = $days->map(function ($d) {
            return (float) InventoryMovement::where('type', 'in')->whereDate('moved_at', $d->toDateString())->sum('quantity');
        })->values();
        $chartOut = $days->map(function ($d) {
            return (float) InventoryMovement::where('type', 'out')->whereDate('moved_at', $d->toDateString())->sum('quantity');
        })->values();

        // Distribusi kategori material (donut)
        $categoryDist = RawMaterial::with('category')
            ->get()->groupBy(fn ($m) => $m->category?->name ?? 'Lainnya')
            ->map(fn ($g) => $g->count())->sortDesc()->take(6);

        // Top suppliers by PO count
        $topSuppliers = Supplier::whereHas('purchaseOrders')
            ->withCount('purchaseOrders')
            ->orderByDesc('purchase_orders_count')->limit(5)->get();

        // Transaksi hari ini
        $grToday = GoodsReceipt::whereDate('received_date', today())->count();
        $giToday = GoodsIssue::whereDate('issued_date', today())->count();
        $prToday = \App\Models\PurchaseRequest::whereDate('created_at', today())->count();

        return view('dashboard', compact(
            'totalMaterials', 'activeSuppliers', 'activeWarehouses',
            'movementsInToday', 'movementsOutToday',
            'stockAman', 'stockMenipis', 'stockHabis',
            'inventoryValue',
            'pendingApprovals', 'allPendingCount',
            'recentActivity',
            'lowStock', 'outOfStock',
            'chartLabels', 'chartIn', 'chartOut',
            'categoryDist',
            'topSuppliers',
            'grToday', 'giToday', 'prToday',
        ));
    }
}
