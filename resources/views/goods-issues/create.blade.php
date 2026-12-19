<x-layouts.app :title="'Pengeluaran Baru'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Pengeluaran', 'url' => route('goods-issues.index')], ['label' => 'Baru']]">
    <x-slot:actions><a href="{{ route('goods-issues.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>
    <form method="POST" action="{{ route('goods-issues.store') }}" class="space-y-4">
        @csrf
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Informasi Pengeluaran</h3></div><div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="label">Gudang Asal *</label><select name="warehouse_id" class="select" required><option value="">- Pilih -</option>@foreach($warehouses as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach</select></div>
            <div><label class="label">Tanggal Keluar *</label><input type="date" name="issued_date" value="{{ date('Y-m-d') }}" class="input" required /></div>
            <div><label class="label">Tujuan</label><input name="destination" class="input" placeholder="Gudang Produksi" /></div>
            <div><label class="label">No. Referensi (WO)</label><input name="reference_no" class="input" placeholder="WO-XXXX" /></div>
            <div class="md:col-span-2"><label class="label">Catatan</label><textarea name="notes" rows="2" class="textarea"></textarea></div>
        </div></div>
        <div class="card !p-5"><p class="text-xs" style="color:var(--wms-text-muted)">Item material akan ditambahkan setelah dokumen disimpan sebagai draf.</p></div>
        <div class="flex justify-end gap-2 pb-4"><a href="{{ route('goods-issues.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Draf</button></div>
    </form>
</x-layouts.app>
