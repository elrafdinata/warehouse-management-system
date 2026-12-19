<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Http\Request;

class RawMaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = RawMaterial::with(['category', 'defaultSupplier', 'unit', 'inventories'])
            ->withSum('inventories as total_stock', 'quantity')
            ->when($request->search, fn ($q, $v) => $q->where(fn ($qq) => $qq->where('name', 'like', "%{$v}%")->orWhere('code', 'like', "%{$v}%")->orWhere('barcode', 'like', "%{$v}%")))
            ->when($request->category, fn ($q, $v) => $q->where('category_id', $v))
            ->when($request->status === 'menipis', fn ($q) => $q->whereRaw('(SELECT COALESCE(SUM(quantity),0) FROM inventories WHERE inventories.raw_material_id = raw_materials.id) <= reorder_point'))
            ->latest();

        $materials = $query->paginate(15)->withQueryString();

        $summary = [
            'total' => RawMaterial::count(),
            'aktif' => RawMaterial::where('status', 'aktif')->count(),
            'menipis' => RawMaterial::whereRaw('(SELECT COALESCE(SUM(quantity),0) FROM inventories WHERE inventories.raw_material_id = raw_materials.id) <= reorder_point')->count(),
            'nonaktif' => RawMaterial::where('status', '!=', 'aktif')->count(),
        ];

        return view('raw-materials.index', [
            'materials' => $materials,
            'summary' => $summary,
            'categories' => Category::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'filters' => $request->only(['search', 'category', 'status']),
        ]);
    }

    public function create()
    {
        return view('raw-materials.create', [
            'categories' => Category::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateMaterial($request);
        $data['code'] = $data['code'] ?? ('RM-' . str_pad(RawMaterial::max('id') + 1, 5, '0', STR_PAD_LEFT));
        RawMaterial::create($data);

        return redirect()->route('raw-materials.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function show(RawMaterial $rawMaterial)
    {
        $rawMaterial->load(['category', 'defaultSupplier', 'unit', 'batches.supplier', 'inventories.warehouse', 'inventories.rack']);

        $movements = \App\Models\InventoryMovement::where('raw_material_id', $rawMaterial->id)
            ->with(['warehouse', 'user'])->latest()->limit(20)->get();

        return view('raw-materials.show', compact('rawMaterial', 'movements'));
    }

    public function edit(RawMaterial $rawMaterial)
    {
        return view('raw-materials.edit', [
            'material' => $rawMaterial,
            'categories' => Category::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, RawMaterial $rawMaterial)
    {
        $rawMaterial->update($this->validateMaterial($request, $rawMaterial->id));
        return redirect()->route('raw-materials.index')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(RawMaterial $rawMaterial)
    {
        $rawMaterial->delete();
        return redirect()->route('raw-materials.index')->with('success', 'Bahan baku berhasil dihapus.');
    }

    private function validateMaterial(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'code' => ['nullable', 'string', 'max:50', 'unique:raw_materials,code,' . $id],
            'name' => ['required', 'string', 'max:200'],
            'barcode' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'default_supplier_id' => ['nullable', 'exists:suppliers,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'type' => ['nullable', 'string', 'max:100'],
            'reorder_point' => ['required', 'numeric', 'min:0'],
            'safety_stock' => ['nullable', 'numeric', 'min:0'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'has_expiry' => ['boolean'],
            'requires_qc' => ['boolean'],
            'storage_condition' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);
    }
}
