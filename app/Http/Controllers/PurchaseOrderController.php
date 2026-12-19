<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $pos = PurchaseOrder::with(['supplier', 'purchaser', 'items'])
            ->when($request->search, fn ($q, $v) => $q->where('po_number', 'like', "%{$v}%"))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(15)->withQueryString();

        return view('purchase-orders.index', compact('pos'));
    }

    public function create()
    {
        return view('purchase-orders.create', [
            'suppliers' => Supplier::where('status', 'aktif')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'order_date' => ['required', 'date'],
            'expected_delivery_date' => ['nullable', 'date'],
            'payment_terms' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);
        $year = now()->year; $month = now()->format('m');
        $count = PurchaseOrder::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();
        $data['po_number'] = sprintf('PO-%s%02d-%04d', $year, $month, $count + 1);
        $data['purchaser_id'] = $request->user()->id;
        $data['tax_percent'] = 11.00;
        $data['status'] = 'draft';

        PurchaseOrder::create($data);
        return redirect()->route('purchase-orders.index')->with('success', 'Pesanan pembelian dibuat sebagai draf.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'purchaser', 'items.rawMaterial.unit', 'goodsReceipts', 'approval.steps']);
        return view('purchase-orders.show', compact('purchaseOrder'));
    }
}
