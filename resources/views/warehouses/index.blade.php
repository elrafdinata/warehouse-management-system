<x-layouts.app :title="'Gudang'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Master Data'], ['label' => 'Gudang']]">
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse($warehouses as $wh)
            @php
            $usedQty = $wh->inventories->sum('quantity');
            $util = $wh->capacity > 0 ? min(100, round(($usedQty / $wh->capacity) * 100, 1)) : 0;
            $utilColor = $util >= 85 ? 'var(--color-danger-500)' : ($util >= 60 ? 'var(--color-warning-500)' : 'var(--color-success-500)');
            @endphp
            <a href="{{ route('warehouses.show', $wh) }}" class="card card-hover p-5 block">
                <div class="flex items-start justify-between mb-4">
                    <span class="grid place-items-center w-11 h-11 rounded-xl shrink-0" style="background: var(--color-brand-50); color: var(--color-brand-600);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12M6 14h12M6 10h12"/></svg>
                    </span>
                    @if($wh->is_active)<x-badge color="success" dot>Aktif</x-badge>@else<x-badge color="neutral" dot>Nonaktif</x-badge>@endif
                </div>
                <h3 class="font-semibold text-base" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $wh->name }}</h3>
                <p class="text-xs font-mono mt-0.5" style="color: var(--wms-text-subtle);">{{ $wh->code }} · {{ $wh->type_label }}</p>
                <div class="mt-4">
                    <div class="flex justify-between text-xs mb-1.5"><span style="color:var(--wms-text-muted)">Utilisasi</span><span class="font-semibold">{{ $util }}%</span></div>
                    <div class="h-1.5 rounded-full overflow-hidden" style="background: var(--wms-surface-3);"><div class="h-full rounded-full transition-all" style="width: {{ $util }}%; background: {{ $utilColor }};"></div></div>
                </div>
                <div class="grid grid-cols-3 gap-2 mt-4 pt-4 border-t text-center" style="border-color:var(--wms-border)">
                    <div><p class="font-bold text-sm">{{ $wh->zones_count ?? 0 }}</p><p class="text-[10px]" style="color:var(--wms-text-subtle)">Zona</p></div>
                    <div><p class="font-bold text-sm">{{ $wh->racks_count ?? 0 }}</p><p class="text-[10px]" style="color:var(--wms-text-subtle)">Rak</p></div>
                    <div><p class="font-bold text-sm">{{ $wh->inventories_count ?? 0 }}</p><p class="text-[10px]" style="color:var(--wms-text-subtle)">Item</p></div>
                </div>
            </a>
        @empty
            <div class="col-span-full"><div class="card"><x-empty-state icon="warehouse" title="Belum ada gudang" /></div></div>
        @endforelse
    </div>
</x-layouts.app>
