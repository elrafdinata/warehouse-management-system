<x-layouts.app :title="'Penerimaan Baru'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Penerimaan', 'url' => route('goods-receipts.index')], ['label' => 'Baru']]">
    <x-slot:actions><a href="{{ route('goods-receipts.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>
    <form method="POST" action="{{ route('goods-receipts.store') }}" class="space-y-4">
        @csrf
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Informasi Penerimaan</h3></div><div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="label">Pemasok *</label><select name="supplier_id" class="select" required><option value="">- Pilih -</option>@foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
            <div><label class="label">Gudang *</label><select name="warehouse_id" class="select" required><option value="">- Pilih -</option>@foreach($warehouses as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach</select></div>
            <div><label class="label">Tanggal Terima *</label><input type="date" name="received_date" value="{{ date('Y-m-d') }}" class="input" required /></div>
            <div><label class="label">No. Surat Jalan</label><input name="delivery_note_no" class="input" placeholder="SJ-XXXX" /></div>
        </div></div>
        <div class="card !p-5"><p class="text-xs" style="color:var(--wms-text-muted)">Item material akan ditambahkan setelah penerimaan disimpan sebagai draf.</p></div>
        <div class="flex justify-end gap-2 pb-4"><a href="{{ route('goods-receipts.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Draf</button></div>
    </form>
</x-layouts.app>
