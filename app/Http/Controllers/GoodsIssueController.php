<?php

namespace App\Http\Controllers;

use App\Models\GoodsIssue;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class GoodsIssueController extends Controller
{
    public function index(Request $request)
    {
        $issues = GoodsIssue::with(['warehouse', 'issuer', 'items.rawMaterial.unit'])
            ->when($request->search, fn ($q, $v) => $q->where('gi_number', 'like', "%{$v}%")->orWhere('reference_no', 'like', "%{$v}%"))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(15)->withQueryString();

        return view('goods-issues.index', compact('issues'));
    }

    public function create()
    {
        return view('goods-issues.create', [
            'warehouses' => Warehouse::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'issued_date' => ['required', 'date'],
            'destination' => ['nullable', 'string', 'max:200'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);
        $year = now()->year; $month = now()->format('m');
        $count = GoodsIssue::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();
        $data['gi_number'] = sprintf('GI-%s%02d-%04d', $year, $month, $count + 1);
        $data['issued_by'] = $request->user()->id;
        $data['purpose'] = 'produksi';
        $data['status'] = 'draft';

        GoodsIssue::create($data);
        return redirect()->route('goods-issues.index')->with('success', 'Pengeluaran barang dibuat sebagai draf.');
    }

    public function show(GoodsIssue $goodsIssue)
    {
        $goodsIssue->load(['warehouse', 'issuer', 'items.rawMaterial.unit', 'items.batch']);
        return view('goods-issues.show', compact('goodsIssue'));
    }
}
