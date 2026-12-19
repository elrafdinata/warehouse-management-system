<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $inventories = Inventory::with(['rawMaterial.category', 'rawMaterial.unit', 'warehouse', 'batch', 'rack'])
            ->where('quantity', '>', 0)
            ->when($request->warehouse, fn ($q, $v) => $q->where('warehouse_id', $v))
            ->when($request->search, function ($q, $v) {
                $q->whereHas('rawMaterial', fn ($qq) => $qq->where('name', 'like', "%{$v}%")->orWhere('code', 'like', "%{$v}%"));
            })
            ->orderByDesc('quantity')->paginate(20)->withQueryString();

        return view('inventories.index', [
            'inventories' => $inventories,
            'warehouses' => Warehouse::orderBy('name')->get(),
        ]);
    }
}
