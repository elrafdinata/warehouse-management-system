<x-layouts.app :title="'Ubah Pemasok'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Pemasok', 'url' => route('suppliers.index')], ['label' => $supplier->name]]">
    <x-slot:actions><a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>
    <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="space-y-4">
        @csrf @method('PUT')
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Informasi Perusahaan</h3></div><div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="label">Nama Pemasok *</label><input name="name" value="{{ old('name',$supplier->name) }}" class="input" required /></div>
            <div><label class="label">Nama Legal</label><input name="legal_name" value="{{ old('legal_name',$supplier->legal_name) }}" class="input" /></div>
            <div><label class="label">NPWP</label><input name="npwp" value="{{ old('npwp',$supplier->npwp) }}" class="input" /></div>
            <div><label class="label">Kota</label><input name="city" value="{{ old('city',$supplier->city) }}" class="input" /></div>
            <div class="md:col-span-2"><label class="label">Alamat</label><textarea name="address" rows="2" class="textarea">{{ old('address',$supplier->address) }}</textarea></div>
        </div></div>
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Kontak & Komersial</h3></div><div class="card-body grid grid-cols-1 md:grid-cols-3 gap-4">
            <div><label class="label">Nama PIC</label><input name="pic_name" value="{{ old('pic_name',$supplier->pic_name) }}" class="input" /></div>
            <div><label class="label">Telepon</label><input name="pic_phone" value="{{ old('pic_phone',$supplier->pic_phone) }}" class="input" /></div>
            <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email',$supplier->email) }}" class="input" /></div>
            <div><label class="label">Termin</label><input name="payment_terms" value="{{ old('payment_terms',$supplier->payment_terms) }}" class="input" /></div>
            <div><label class="label">Lead Time (hari)</label><input type="number" step="0.1" name="lead_time_days" value="{{ old('lead_time_days',$supplier->lead_time_days) }}" class="input" /></div>
            <div><label class="label">Rating</label><input type="number" step="0.01" min="0" max="5" name="rating" value="{{ old('rating',$supplier->rating) }}" class="input" /></div>
            <div><label class="label">Status</label><select name="status" class="select">@php $cs=old('status',$supplier->status);@endphp<option value="aktif" @selected($cs==='aktif')>Aktif</option><option value="pending" @selected($cs==='pending')>Menunggu</option><option value="nonaktif" @selected($cs==='nonaktif')>Nonaktif</option><option value="blacklist" @selected($cs==='blacklist')>Blacklist</option></select></div>
        </div></div>
        <div class="flex justify-end gap-2 pb-4"><a href="{{ route('suppliers.show',$supplier) }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Perbarui</button></div>
    </form>
</x-layouts.app>
