<x-layouts.app :title="'Tambah Pemasok'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Pemasok', 'url' => route('suppliers.index')], ['label' => 'Tambah']]">
    <x-slot:actions><a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>
    <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4">
        @csrf
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Informasi Perusahaan</h3></div><div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="label">Nama Pemasok *</label><input name="name" value="{{ old('name') }}" class="input" required placeholder="PT Kimia Nusantara" /></div>
            <div><label class="label">Nama Legal</label><input name="legal_name" value="{{ old('legal_name') }}" class="input" /></div>
            <div><label class="label">NPWP</label><input name="npwp" value="{{ old('npwp') }}" class="input" /></div>
            <div><label class="label">Kota</label><input name="city" value="{{ old('city') }}" class="input" /></div>
            <div class="md:col-span-2"><label class="label">Alamat</label><textarea name="address" rows="2" class="textarea">{{ old('address') }}</textarea></div>
        </div></div>
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Kontak & Komersial</h3></div><div class="card-body grid grid-cols-1 md:grid-cols-3 gap-4">
            <div><label class="label">Nama PIC</label><input name="pic_name" value="{{ old('pic_name') }}" class="input" /></div>
            <div><label class="label">Telepon</label><input name="pic_phone" value="{{ old('pic_phone') }}" class="input" /></div>
            <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="input" /></div>
            <div><label class="label">Termin</label><input name="payment_terms" value="{{ old('payment_terms','Net 30') }}" class="input" /></div>
            <div><label class="label">Lead Time (hari)</label><input type="number" step="0.1" name="lead_time_days" value="{{ old('lead_time_days',7) }}" class="input" /></div>
            <div><label class="label">Rating (0-5)</label><input type="number" step="0.01" min="0" max="5" name="rating" value="{{ old('rating',3) }}" class="input" /></div>
            <div><label class="label">Status</label><select name="status" class="select">@php $os=old('status','aktif');@endphp<option value="aktif" @selected($os==='aktif')>Aktif</option><option value="pending" @selected($os==='pending')>Menunggu</option><option value="nonaktif" @selected($os==='nonaktif')>Nonaktif</option><option value="blacklist" @selected($os==='blacklist')>Blacklist</option></select></div>
        </div></div>
        <div class="flex justify-end gap-2 pb-4"><a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
</x-layouts.app>
