<x-layouts.app :title="'Stok Inventaris'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Master Data'], ['label' => 'Stok']]">
    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 max-w-xs">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--wms-text-subtle)"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari bahan..." class="input !pl-9 !py-2 !text-[13px]" />
                </div>
                <select name="warehouse" class="select sm:w-40 !py-2 !text-[13px]"><option value="">Semua Gudang</option>@foreach($warehouses as $w)<option value="{{ $w->id }}" @selected(request('warehouse')==$w->id)>{{ $w->name }}</option>@endforeach</select>
                <button class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>
        @if($inventories->isEmpty())<x-empty-state icon="boxes" title="Belum ada stok" />
        @else
            <div class="overflow-x-auto">
                <table class="wms-table">
                    <thead><tr><th>Bahan</th><th>Gudang</th><th>Batch</th><th class="text-right">Jumlah</th><th class="text-right">Nilai</th><th>Kedaluwarsa</th></tr></thead>
                    <tbody>
                        @foreach($inventories as $inv)
                            <tr>
                                <td><a href="{{ route('raw-materials.show', $inv->raw_material_id) }}" class="font-medium hover:text-[var(--color-brand-600)]">{{ $inv->rawMaterial?->name }}</a></td>
                                <td><span class="text-xs">{{ $inv->warehouse?->name }}</span></td>
                                <td><span class="text-xs font-mono" style="color:var(--wms-text-muted)">{{ $inv->batch?->batch_number ?? '-' }}</span></td>
                                <td class="text-right font-mono font-semibold">{{ number_format($inv->quantity, 0) }}</td>
                                <td class="text-right">{{ \App\Helpers\WmsHelper::rp($inv->quantity * $inv->unit_price) }}</td>
                                <td>@if($inv->batch?->expired_at)<span class="text-xs">{{ $inv->batch->expired_at->format('d M Y') }}</span>@else<span style="color:var(--wms-text-subtle)">-</span>@endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $inventories->links() }}</div>
        @endif
    </div>
</x-layouts.app>
