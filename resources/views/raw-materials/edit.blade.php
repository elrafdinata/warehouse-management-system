<x-layouts.app :title="'Ubah Bahan Baku'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Bahan Baku', 'url' => route('raw-materials.index')], ['label' => $material->name]]">
    <x-slot:actions><a href="{{ route('raw-materials.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>

    <form method="POST" action="{{ route('raw-materials.update', $material) }}" class="space-y-4">
        @csrf @method('PUT')
        <div class="card">
            <div class="card-header"><h3 class="font-semibold text-sm">Informasi Dasar</h3></div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><label class="label">Kode Bahan</label><input name="code" value="{{ old('code', $material->code) }}" class="input" /></div>
                <div><label class="label">Nama Bahan *</label><input name="name" value="{{ old('name', $material->name) }}" class="input" required /></div>
                <div><label class="label">Barcode</label><input name="barcode" value="{{ old('barcode', $material->barcode) }}" class="input" /></div>
                <div><label class="label">Jenis Bahan</label><input name="type" value="{{ old('type', $material->type) }}" class="input" /></div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="font-semibold text-sm">Klasifikasi</h3></div>
            <div class="card-body grid grid-cols-1 md:grid-cols-3 gap-4">
                <div><label class="label">Kategori</label><select name="category_id" class="select"><option value="">- Pilih -</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$material->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
                <div><label class="label">Pemasok Utama</label><select name="default_supplier_id" class="select"><option value="">- Pilih -</option>@foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('default_supplier_id',$material->default_supplier_id)==$s->id)>{{ $s->name }}</option>@endforeach</select></div>
                <div><label class="label">Satuan</label><select name="unit_id" class="select"><option value="">- Pilih -</option>@foreach($units as $u)<option value="{{ $u->id }}" @selected(old('unit_id',$material->unit_id)==$u->id)>{{ $u->name }} ({{ $u->code }})</option>@endforeach</select></div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="font-semibold text-sm">Stok & Harga</h3></div>
            <div class="card-body grid grid-cols-1 md:grid-cols-3 gap-4">
                <div><label class="label">Titik Pesan Ulang *</label><input type="number" step="0.001" name="reorder_point" value="{{ old('reorder_point', $material->reorder_point) }}" class="input" required /></div>
                <div><label class="label">Stok Pengaman</label><input type="number" step="0.001" name="safety_stock" value="{{ old('safety_stock', $material->safety_stock) }}" class="input" /></div>
                <div><label class="label">Harga Satuan (Rp) *</label><input type="number" step="0.01" name="unit_price" value="{{ old('unit_price', $material->unit_price) }}" class="input" required /></div>
                <div><label class="label">Kondisi Simpan</label><input name="storage_condition" value="{{ old('storage_condition', $material->storage_condition) }}" class="input" /></div>
                <div><label class="label">Status</label><select name="status" class="select">@php $cs = old('status', $material->status); @endphp<option value="aktif" @selected($cs==='aktif')>Aktif</option><option value="nonaktif" @selected($cs==='nonaktif')>Nonaktif</option></select></div>
            </div>
            <div class="card-body pt-0 grid grid-cols-2 gap-4">
                <label class="flex items-center gap-2 cursor-pointer p-3 rounded-lg" style="background:var(--wms-surface-2)"><input type="checkbox" name="has_expiry" value="1" @checked(old('has_expiry',$material->has_expiry)) class="w-4 h-4" style="accent-color:var(--color-brand-600)" /><span class="text-xs">Memiliki Kedaluwarsa</span></label>
                <label class="flex items-center gap-2 cursor-pointer p-3 rounded-lg" style="background:var(--wms-surface-2)"><input type="checkbox" name="requires_qc" value="1" @checked(old('requires_qc',$material->requires_qc)) class="w-4 h-4" style="accent-color:var(--color-brand-600)" /><span class="text-xs">Wajib QC</span></label>
            </div>
        </div>
        <div class="flex justify-end gap-2 pb-4"><a href="{{ route('raw-materials.show', $material) }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Perbarui</button></div>
    </form>
</x-layouts.app>
