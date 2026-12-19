<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\GoodsIssue;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = [];
        $user = $request->user();

        // Bahan Baku
        $materials = RawMaterial::where('name', 'like', "%{$q}%")
            ->orWhere('code', 'like', "%{$q}%")
            ->limit(5)->get();
        foreach ($materials as $m) {
            $results[] = [
                'id' => 'mat-' . $m->id,
                'type' => 'Bahan Baku',
                'title' => $m->name,
                'subtitle' => $m->code,
                'url' => route('raw-materials.show', $m),
                'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 3-1 4h8L15 3"/><path d="M7 7h10l-1 14H8z"/></svg>',
            ];
        }

        // Pemasok
        $suppliers = Supplier::where('name', 'like', "%{$q}%")
            ->orWhere('code', 'like', "%{$q}%")
            ->limit(5)->get();
        foreach ($suppliers as $s) {
            $results[] = [
                'id' => 'sup-' . $s->id,
                'type' => 'Pemasok',
                'title' => $s->name,
                'subtitle' => $s->code . ' · ' . ($s->city ?? '-'),
                'url' => route('suppliers.show', $s),
                'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>',
            ];
        }

        // Gudang
        $warehouses = Warehouse::where('name', 'like', "%{$q}%")
            ->orWhere('code', 'like', "%{$q}%")
            ->limit(3)->get();
        foreach ($warehouses as $w) {
            $results[] = [
                'id' => 'wh-' . $w->id,
                'type' => 'Gudang',
                'title' => $w->name,
                'subtitle' => $w->code,
                'url' => route('warehouses.show', $w),
                'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35"/><path d="M6 18h12"/></svg>',
            ];
        }

        // Purchase Request
        $prs = PurchaseRequest::where('pr_number', 'like', "%{$q}%")
            ->limit(3)->get();
        foreach ($prs as $pr) {
            $results[] = [
                'id' => 'pr-' . $pr->id,
                'type' => 'Permintaan',
                'title' => $pr->pr_number,
                'subtitle' => $pr->requester?->name ?? '-',
                'url' => route('purchase-requests.show', $pr),
                'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
            ];
        }

        // Purchase Order
        $pos = PurchaseOrder::where('po_number', 'like', "%{$q}%")
            ->limit(3)->get();
        foreach ($pos as $po) {
            $results[] = [
                'id' => 'po-' . $po->id,
                'type' => 'Pesanan',
                'title' => $po->po_number,
                'subtitle' => $po->supplier?->name ?? '-',
                'url' => route('purchase-orders.show', $po),
                'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>',
            ];
        }

        return response()->json($results);
    }
}
