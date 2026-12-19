<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use Illuminate\Http\Request;

class StockOpnameController extends Controller
{
    public function index(Request $request)
    {
        $opnames = StockOpname::with(['warehouse', 'conductor'])
            ->when($request->search, fn ($q, $v) => $q->where('so_number', 'like', "%{$v}%"))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(15)->withQueryString();

        return view('stock-opnames.index', compact('opnames'));
    }

    public function show(StockOpname $stockOpname)
    {
        $stockOpname->load(['warehouse', 'conductor', 'items.rawMaterial.unit', 'items.batch', 'approval.steps']);
        return view('stock-opnames.show', compact('stockOpname'));
    }
}
