<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Warehouse;
use App\Models\WarehouseZone;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::withCount(['inventories', 'zones', 'racks'])
            ->with(['inventories' => fn ($q) => $q->select(['warehouse_id', 'quantity', 'unit_price'])])
            ->latest()->get();

        return view('warehouses.index', compact('warehouses'));
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->load(['zones.racks', 'inventories.rawMaterial.unit', 'inventories.batch']);
        $zones = $warehouse->zones()->withCount('racks')->get();
        $inventories = Inventory::where('warehouse_id', $warehouse->id)
            ->with(['rawMaterial.unit', 'batch', 'rack'])
            ->where('quantity', '>', 0)->paginate(20);

        return view('warehouses.show', compact('warehouse', 'zones', 'inventories'));
    }
}
