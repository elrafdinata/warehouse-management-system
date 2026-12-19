<?php

namespace App\Http\Controllers;

use App\Models\GoodsIssue;
use App\Models\GoodsReceipt;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'stock');

        $data = match ($tab) {
            'stock' => $this->stockReport($request),
            'movement' => $this->movementReport($request),
            'purchase' => $this->purchaseReport($request),
            'supplier' => $this->supplierReport($request),
            default => $this->stockReport($request),
        };

        $data['tab'] = $tab;
        $data['warehouses'] = Warehouse::orderBy('name')->get();

        return view('reports.index', $data);
    }

    private function stockReport(Request $request): array
    {
        $materials = RawMaterial::with(['category', 'unit', 'defaultSupplier'])
            ->withSum('inventories as total_stock', 'quantity')
            ->when($request->warehouse, function ($q, $w) {
                $q->whereHas('inventories', fn ($qq) => $qq->where('warehouse_id', $w));
            })->orderBy('name')->paginate(20)->withQueryString();

        $totalValue = \App\Models\Inventory::join('raw_materials', 'raw_materials.id', '=', 'inventories.raw_material_id')
            ->selectRaw('SUM(inventories.quantity * inventories.unit_price) as total')->value('total') ?? 0;

        return [
            'materials' => $materials,
            'totalValue' => $totalValue,
            'totalSku' => RawMaterial::count(),
        ];
    }

    private function movementReport(Request $request): array
    {
        $movements = InventoryMovement::with(['rawMaterial.unit', 'warehouse', 'user'])
            ->when($request->warehouse, fn ($q, $w) => $q->where('warehouse_id', $w))
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->latest('moved_at')->paginate(25)->withQueryString();

        return ['movements' => $movements];
    }

    private function purchaseReport(Request $request): array
    {
        $pos = PurchaseOrder::with(['supplier', 'items'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(15)->withQueryString();

        $prCount = PurchaseRequest::count();
        $poValue = PurchaseOrder::sum('grand_total');

        return ['pos' => $pos, 'prCount' => $prCount, 'poValue' => $poValue];
    }

    private function supplierReport(Request $request): array
    {
        $suppliers = Supplier::withCount(['rawMaterials', 'purchaseOrders'])
            ->withSum('purchaseOrders as total_po_value', 'grand_total')
            ->latest()->paginate(15)->withQueryString();

        return ['suppliers' => $suppliers];
    }
}
