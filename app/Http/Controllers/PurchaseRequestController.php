<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class PurchaseRequestController extends Controller
{
    private function generateNumber(string $prefix): string
    {
        $year = now()->year;
        $month = now()->format('m');
        $count = \App\Models\PurchaseRequest::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();
        return sprintf('%s-%s%02d-%04d', $prefix, $year, $month, $count + 1);
    }

    public function index(Request $request)
    {
        $prs = PurchaseRequest::with(['warehouse', 'requester', 'items.rawMaterial.unit'])
            ->when($request->search, fn ($q, $v) => $q->where('pr_number', 'like', "%{$v}%"))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(15)->withQueryString();

        return view('purchase-requests.index', compact('prs'));
    }

    public function create()
    {
        $materials = \App\Models\RawMaterial::with('unit')->orderBy('name')->get()->map(fn ($m) => [
            'id' => $m->id,
            'code' => $m->code,
            'name' => $m->name,
            'unit_price' => (float) $m->unit_price,
            'unit' => $m->unit?->code,
        ]);
        return view('purchase-requests.create', [
            'warehouses' => Warehouse::where('is_active', true)->orderBy('name')->get(),
            'materials' => $materials,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'request_date' => ['required', 'date'],
            'required_date' => ['nullable', 'date'],
            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'priority' => ['required', 'in:rendah,sedang,tinggi,urgent'],
            'purpose' => ['nullable', 'string', 'max:200'],
            'notes' => ['nullable', 'string'],
            'items' => ['nullable', 'array'],
            'items.*.material_id' => ['required', 'exists:raw_materials,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.001'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);
        $data['requester_id'] = $request->user()->id;
        $data['pr_number'] = $this->generateNumber('PR');
        $data['status'] = 'draft';
        $items = $data['items'] ?? [];
        unset($data['items']);

        $pr = PurchaseRequest::create($data);

        $total = 0;
        foreach ($items as $row) {
            $mat = \App\Models\RawMaterial::find($row['material_id']);
            PurchaseRequestItem::create([
                'purchase_request_id' => $pr->id,
                'raw_material_id' => $row['material_id'],
                'unit_id' => $mat?->unit_id,
                'quantity' => $row['quantity'],
                'unit_price' => $row['unit_price'],
            ]);
            $total += $row['quantity'] * $row['unit_price'];
        }
        $pr->update(['total_value' => $total]);

        return redirect()->route('purchase-requests.show', $pr)->with('success', 'Permintaan pembelian berhasil dibuat.');
    }

    public function show(PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->load(['warehouse', 'requester', 'items.rawMaterial.unit', 'purchaseOrders.supplier', 'approval.steps']);
        $userRole = auth()->user()->roles->first()?->name;
        $canApprove = false;
        if ($purchaseRequest->approval && $purchaseRequest->approval->status === 'pending') {
            $canApprove = $purchaseRequest->approval->steps()
                ->where('role_name', $userRole)
                ->where('action', 'pending')->exists();
        }
        return view('purchase-requests.show', compact('purchaseRequest', 'canApprove'));
    }

    public function submit(PurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'draft') {
            return back()->with('error', 'Hanya PR berstatus draf yang bisa diajukan.');
        }
        if ($purchaseRequest->items->isEmpty()) {
            return back()->with('error', 'Tambahkan minimal 1 item sebelum mengajukan.');
        }
        $purchaseRequest->update(['status' => 'pending']);
        $purchaseRequest->startApproval();

        return redirect()->route('purchase-requests.show', $purchaseRequest)
            ->with('success', 'PR berhasil diajukan untuk persetujuan.');
    }

    public function cancel(PurchaseRequest $purchaseRequest)
    {
        if (in_array($purchaseRequest->status, ['approved', 'rejected'])) {
            return back()->with('error', 'PR yang sudah diproses tidak bisa dibatalkan.');
        }
        $purchaseRequest->update(['status' => 'cancelled']);
        if ($purchaseRequest->approval) {
            $purchaseRequest->approval->update(['status' => 'rejected', 'finalized_at' => now()]);
        }
        return redirect()->route('purchase-requests.index')
            ->with('success', 'PR berhasil dibatalkan.');
    }
}
