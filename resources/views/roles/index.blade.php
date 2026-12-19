<x-layouts.app :title="'Peran & Hak Akses'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Sistem'], ['label' => 'Peran']]">
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($roles as $role)
            <a href="{{ route('roles.edit', $role) }}" class="card card-hover p-5 block">
                <div class="flex items-start justify-between mb-3">
                    <span class="grid place-items-center w-10 h-10 rounded-lg shrink-0" style="background:var(--color-brand-50);color:var(--color-brand-600)"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--wms-text-subtle)"><path d="m9 6 6 6-6 6"/></svg>
                </div>
                <h3 class="font-semibold text-sm" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $role->label ?? ucfirst($role->name) }}</h3>
                <p class="text-xs font-mono mt-0.5" style="color:var(--wms-text-subtle)">{{ $role->name }}</p>
                <p class="text-xs mt-2 leading-relaxed" style="color:var(--wms-text-muted)">{{ config('wms.role_descriptions.' . $role->name, 'Peran dengan hak akses khusus.') }}</p>
                <div class="grid grid-cols-2 gap-2 mt-4 pt-3 border-t text-center" style="border-color:var(--wms-border)">
                    <div><p class="font-bold text-sm">{{ $role->users_count }}</p><p class="text-[10px]" style="color:var(--wms-text-subtle)">Pengguna</p></div>
                    <div><p class="font-bold text-sm">{{ $role->permissions_count }}</p><p class="text-[10px]" style="color:var(--wms-text-subtle)">Akses</p></div>
                </div>
            </a>
        @endforeach
    </div>
</x-layouts.app>
