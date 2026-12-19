<x-layouts.app :title="'Buat PO'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'PO', 'url' => route('purchase-orders.index')], ['label' => 'Buat']]">
    <x-slot:actions><a href="{{ route('purchase-orders.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>
    <form method="POST" action="{{ route('purchase-orders.store') }}" class="space-y-4">
        @csrf
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Informasi Pesanan</h3></div><div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="label">Pemasok *</label><select name="supplier_id" class="select" required><option value="">- Pilih -</option>@foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
            <div><label class="label">Tanggal Pesan *</label><input type="date" name="order_date" value="{{ date('Y-m-d') }}" class="input" required /></div>
            <div><label class="label">Estimasi Kirim</label><input type="date" name="expected_delivery_date" class="input" /></div>
            <div><label class="label">Termin Pembayaran</label><input name="payment_terms" class="input" placeholder="Net 30" /></div>
            <div class="md:col-span-2"><label class="label">Catatan</label><textarea name="notes" rows="2" class="textarea"></textarea></div>
        </div></div>
        <div class="card !p-5"><p class="text-xs" style="color:var(--wms-text-muted)">Item pesanan akan ditambahkan setelah PO disimpan sebagai draf.</p></div>
        <div class="flex justify-end gap-2 pb-4"><a href="{{ route('purchase-orders.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Draf</button></div>
    </form>
</x-layouts.app>
