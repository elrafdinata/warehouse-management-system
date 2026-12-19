<x-layouts.app :title="'Manajemen Pengguna'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Sistem'], ['label' => 'Pengguna']]">
    <x-slot:actions>
        <a href="#" class="btn btn-primary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Tambah
        </a>
    </x-slot:actions>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 max-w-xs">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--wms-text-subtle)"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengguna..." class="input !pl-9 !py-2 !text-[13px]" />
                </div>
                <select name="role" class="select sm:w-40 !py-2 !text-[13px]">
                    <option value="">Semua Peran</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" @selected(request('role') === $r->name)>{{ $r->label ?? ucfirst($r->name) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="wms-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Peran</th>
                        <th>Departemen</th>
                        <th>Gudang</th>
                        <th>Login Terakhir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="grid place-items-center w-8 h-8 rounded-full text-white text-[10px] font-semibold shrink-0" style="background:var(--color-brand-600)">{{ $u->initials }}</span>
                                    <div>
                                        <p class="text-sm font-medium">{{ $u->name }}</p>
                                        <p class="text-[10px]" style="color:var(--wms-text-subtle)">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td><x-badge color="info">{{ $u->role_label }}</x-badge></td>
                            <td><span class="text-xs">{{ $u->department ?? '-' }}</span></td>
                            <td><span class="text-xs" style="color:var(--wms-text-muted)">{{ $u->warehouse ? $u->warehouse->name : '-' }}</span></td>
                            <td><span class="text-xs" style="color:var(--wms-text-subtle)">{{ $u->last_login_at ? $u->last_login_at->diffForHumans() : 'Belum' }}</span></td>
                            <td>
                                @if($u->is_active)
                                    <x-badge color="success" dot>Aktif</x-badge>
                                @else
                                    <x-badge color="neutral" dot>Nonaktif</x-badge>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $users->withQueryString()->links() }}</div>
    </div>
</x-layouts.app>
