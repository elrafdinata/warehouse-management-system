<x-layouts.app :title="($role->label ?? ucfirst($role->name))" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Peran', 'url' => route('roles.index')], ['label' => $role->name]]">
    <x-slot:actions><a href="{{ route('roles.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>

    <form method="POST" action="{{ route('roles.update', $role) }}" class="space-y-4">
        @csrf @method('PUT')
        <div class="card !p-5">
            <div class="flex items-center gap-3">
                <span class="grid place-items-center w-11 h-11 rounded-xl shrink-0" style="background:var(--color-brand-50);color:var(--color-brand-600)"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span>
                <div><h2 class="font-bold text-lg" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $role->label ?? ucfirst($role->name) }}</h2><p class="text-xs" style="color:var(--wms-text-muted)">{{ $role->permissions_count }} hak akses · {{ $role->users_count }} pengguna</p></div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="font-semibold text-sm">Matriks Hak Akses</h3><p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">Centang izin untuk role ini</p></div>
            <div class="card-body">
                @php $groups = config('wms.permission_groups'); $rolePerms = $role->permissions->pluck('name')->toArray(); @endphp
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5">
                    @foreach($groups as $groupName => $perms)
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider mb-2" style="color:var(--wms-text-subtle)">{{ $groupName }}</p>
                            <div class="space-y-1">@foreach($perms as $perm)<label class="flex items-center gap-2.5 cursor-pointer p-1.5 rounded hover:bg-[var(--wms-surface-2)]"><input type="checkbox" name="permissions[]" value="{{ $perm }}" {{ in_array($perm,$rolePerms) ? 'checked' : '' }} class="w-4 h-4 rounded" style="accent-color:var(--color-brand-600)" /><span class="text-xs font-mono">{{ $perm }}</span></label>@endforeach</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @if($users->isNotEmpty())
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Pengguna dengan Peran Ini</h3></div>
            @foreach($users as $u)<div class="flex items-center gap-3 px-5 py-2.5 border-t" style="border-color:var(--wms-border)"><span class="grid place-items-center w-8 h-8 rounded-full text-white text-[10px] font-semibold shrink-0" style="background:var(--color-brand-600)">{{ $u->initials }}</span><div class="flex-1"><p class="text-sm font-medium">{{ $u->name }}</p><p class="text-[10px]" style="color:var(--wms-text-subtle)">{{ $u->email }}</p></div>@if($u->is_active)<x-badge color="success" dot>Aktif</x-badge>@endif</div>@endforeach
        </div>
        @endif
        <div class="flex justify-end gap-2 pb-4"><a href="{{ route('roles.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Hak Akses</button></div>
    </form>
</x-layouts.app>
