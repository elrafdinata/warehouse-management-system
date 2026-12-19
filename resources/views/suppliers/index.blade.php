<x-layouts.app :title="'Pemasok'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Master Data'], ['label' => 'Pemasok']]">
    <x-slot:actions>
        @can('supplier.create')<a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Tambah</a>@endcan
    </x-slot:actions>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Total</p><p class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($summary['total']) }}</p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Aktif</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-success-600);font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($summary['aktif']) }}</p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Menunggu</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-warning-600);font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($summary['pending']) }}</p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Blacklist</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-danger-600);font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($summary['blacklist']) }}</p></div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 max-w-xs">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--wms-text-subtle)"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pemasok..." class="input !pl-9 !py-2 !text-[13px]" />
                </div>
                <select name="status" class="select sm:w-36 !py-2 !text-[13px]">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected(request('status')==='aktif')>Aktif</option>
                    <option value="pending" @selected(request('status')==='pending')>Menunggu</option>
                    <option value="nonaktif" @selected(request('status')==='nonaktif')>Nonaktif</option>
                    <option value="blacklist" @selected(request('status')==='blacklist')>Blacklist</option>
                </select>
                <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>
        @if($suppliers->isEmpty())
            <x-empty-state icon="truck" title="Belum ada pemasok" />
        @else
            <div class="overflow-x-auto">
                <table class="wms-table">
                    <thead><tr><th>Kode</th><th>Nama</th><th>PIC</th><th>Kota</th><th class="text-center">Rating</th><th>Status</th><th class="text-right">Material</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($suppliers as $s)
                            @php $badge = $s->status_badge; @endphp
                            <tr>
                                <td><span class="font-mono text-xs font-semibold">{{ $s->code }}</span></td>
                                <td><a href="{{ route('suppliers.show', $s) }}" class="font-medium hover:text-[var(--color-brand-600)]">{{ $s->name }}</a></td>
                                <td><span class="text-xs">{{ $s->pic_name ?? '-' }}</span></td>
                                <td><span class="text-xs" style="color:var(--wms-text-muted)">{{ $s->city ?? '-' }}</span></td>
                                <td class="text-center"><span class="text-xs" style="color:var(--color-warning-600)">{{ $s->rating_stars }}</span></td>
                                <td><x-badge :data="$badge" /></td>
                                <td class="text-right font-semibold">{{ $s->raw_materials_count ?? 0 }}</td>
                                <td class="text-right">
                                    <a href="{{ route('suppliers.show', $s) }}" class="btn btn-ghost btn-icon !p-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                                    @can('supplier.update')<a href="{{ route('suppliers.edit', $s) }}" class="btn btn-ghost btn-icon !p-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></a>@endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $suppliers->withQueryString()->links() }}</div>
        @endif
    </div>
</x-layouts.app>
