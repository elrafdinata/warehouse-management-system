<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class GoodsReceiptController extends Controller
{
    public function index(Request $request)
    {
        $receipts = GoodsReceipt::with(['supplier', 'warehouse', 'purchaseOrder', 'receiver'])
            ->when($request->search, fn ($q, $v) => $q->where('gr_number', 'like', "%{$v}%")->orWhere('delivery_note_no', 'like', "%{$v}%"))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(15)->withQueryString();

        return view('goods-receipts.index', compact('receipts'));
    }

    public function create()
    {
        return view('goods-receipts.create', [
            'suppliers' => Supplier::where('status', 'aktif')->orderBy('name')->get(),
            'warehouses' => Warehouse::where('is_active', true)->orderBy('name')->get(),
            'purchaseOrders' => PurchaseOrder::whereIn('status', ['approved', 'sent', 'partial'])->orderByDesc('id')->limit(20)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'received_date' => ['required', 'date'],
            'delivery_note_no' => ['nullable', 'string', 'max:100'],
        ]);
        $year = now()->year; $month = now()->format('m');
        $count = GoodsReceipt::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();
        $data['gr_number'] = sprintf('GR-%s%02d-%04d', $year, $month, $count + 1);
        $data['received_by'] = $request->user()->id;
        $data['status'] = 'draft';
        $data['qc_status'] = 'pending';

        GoodsReceipt::create($data);
        return redirect()->route('goods-receipts.index')->with('success', 'Penerimaan barang dibuat sebagai draf.');
    }

    public function show(GoodsReceipt $goodsReceipt)
    {
        $goodsReceipt->load(['supplier', 'warehouse', 'purchaseOrder', 'receiver', 'items.rawMaterial.unit', 'items.rack']);
        return view('goods-receipts.show', compact('goodsReceipt'));
    }
}
