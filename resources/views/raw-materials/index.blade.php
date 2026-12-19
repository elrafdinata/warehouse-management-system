<x-layouts.app :title="'Bahan Baku'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Master Data'], ['label' => 'Bahan Baku']]">
    <x-slot:actions>
        @can('raw-material.create')
        <a href="{{ route('raw-materials.create') }}" class="btn btn-primary btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Tambah</a>
        @endcan
    </x-slot:actions>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Total</p><p class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($summary['total']) }}</p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Aktif</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-success-600);font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($summary['aktif']) }}</p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Stok Menipis</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-warning-600);font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($summary['menipis']) }}</p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Nonaktif</p><p class="text-xl font-bold mt-0.5" style="color:var(--wms-text-subtle);font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($summary['nonaktif']) }}</p></div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 max-w-xs">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--wms-text-subtle)"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari bahan..." class="input !pl-9 !py-2 !text-[13px]" />
                </div>
                <select name="category" class="select sm:w-40 !py-2 !text-[13px]">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(($filters['category'] ?? '') == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
                <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>
        @if($materials->isEmpty())
            <x-empty-state icon="flask" title="Belum ada bahan baku" />
        @else
            <div class="overflow-x-auto">
                <table class="wms-table">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Pemasok</th><th class="text-right">Stok</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($materials as $m)
                            @php $stock = (float)($m->total_stock ?? 0); $badge = $m->status_badge; @endphp
                            <tr>
                                <td><span class="font-mono text-xs font-semibold">{{ $m->code }}</span></td>
                                <td><a href="{{ route('raw-materials.show', $m) }}" class="font-medium hover:text-[var(--color-brand-600)]">{{ $m->name }}</a></td>
                                <td><span class="text-xs" style="color:var(--wms-text-muted)">{{ $m->category?->name ?? '-' }}</span></td>
                                <td><span class="text-xs truncate max-w-[120px] inline-block" style="color:var(--wms-text-muted)">{{ $m->defaultSupplier?->name ?? '-' }}</span></td>
                                <td class="text-right font-mono font-semibold">{{ number_format($stock, 0) }} <span class="text-[10px]" style="color:var(--wms-text-subtle)">{{ $m->unit?->code }}</span></td>
                                <td><x-badge :data="$badge" /></td>
                                <td class="text-right">
                                    <a href="{{ route('raw-materials.show', $m) }}" class="btn btn-ghost btn-icon !p-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                                    @can('raw-material.update')<a href="{{ route('raw-materials.edit', $m) }}" class="btn btn-ghost btn-icon !p-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></a>@endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $materials->withQueryString()->links() }}</div>
        @endif
    </div>
</x-layouts.app>
