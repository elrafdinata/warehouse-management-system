<x-layouts.app :title="$warehouse->name" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Gudang', 'url' => route('warehouses.index')], ['label' => $warehouse->code]]">
    <x-slot:actions><a href="{{ route('warehouses.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>

    <div class="card mb-4 !p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <span class="grid place-items-center w-14 h-14 rounded-xl shrink-0" style="background:var(--color-brand-50);color:var(--color-brand-600)"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12M6 14h12"/></svg></span>
            <div class="flex-1">
                <div class="flex items-center gap-2"><span class="font-mono text-xs font-semibold" style="color:var(--wms-text-subtle)">{{ $warehouse->code }}</span><x-badge color="info">{{ $warehouse->type_label }}</x-badge></div>
                <h2 class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $warehouse->name }}</h2>
                <p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">Manager: {{ $warehouse->manager ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-1 space-y-4">
            <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Zona</h3></div><div class="card-body">
                @if($zones->isEmpty())<p class="text-xs text-center py-3" style="color:var(--wms-text-muted)">Belum ada zona</p>
                @else
                    <div class="space-y-2">@foreach($zones as $zone)<div class="flex items-center justify-between p-2.5 rounded-lg" style="background:var(--wms-surface-2)"><div><p class="text-xs font-medium">{{ $zone->name }}</p><p class="text-[10px] font-mono" style="color:var(--wms-text-subtle)">{{ $zone->code }}</p></div><x-badge color="neutral">{{ $zone->racks_count }} rak</x-badge></div>@endforeach</div>
                @endif
            </div></div>
        </div>
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Inventaris di Gudang Ini</h3></div>
                @if($inventories->isEmpty())<x-empty-state icon="box" title="Belum ada inventaris" />
                @else
                    <div class="overflow-x-auto">
                        <table class="wms-table">
                            <thead><tr><th>Bahan</th><th>Batch</th><th>Rak</th><th class="text-right">Jumlah</th></tr></thead>
                            <tbody>
                                @foreach($inventories as $inv)
                                    <tr><td><a href="{{ route('raw-materials.show', $inv->raw_material_id) }}" class="font-medium hover:text-[var(--color-brand-600)]">{{ $inv->rawMaterial?->name }}</a></td><td><span class="text-xs font-mono" style="color:var(--wms-text-muted)">{{ $inv->batch?->batch_number ?? '-' }}</span></td><td><span class="text-xs">{{ $inv->rack?->code ?? '-' }}</span></td><td class="text-right font-mono font-semibold">{{ number_format($inv->quantity, 0) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $inventories->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
