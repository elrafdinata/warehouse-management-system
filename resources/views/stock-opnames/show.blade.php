<x-layouts.app :title="$stockOpname->so_number" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Stock Opname', 'url' => route('stock-opnames.index')], ['label' => $stockOpname->so_number]]">
    <x-slot:actions><a href="{{ route('stock-opnames.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>

    @php $b = $stockOpname->status_badge; $prog = $stockOpname->progress_percent; @endphp
    <div class="card mb-4 !p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-4">
            <span class="grid place-items-center w-14 h-14 rounded-xl shrink-0" style="background:var(--color-brand-50);color:var(--color-brand-600)"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2M3 12h18"/></svg></span>
            <div class="flex-1"><h2 class="text-xl font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $stockOpname->so_number }}</h2><p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">{{ $stockOpname->schedule_name ?? 'Stock Opname' }} · {{ $stockOpname->warehouse?->name }}</p></div>
            <x-badge :data="$b" />
        </div>
        <div class="flex justify-between text-xs mb-1.5"><span style="color:var(--wms-text-muted)">Progress</span><span class="font-semibold">{{ $stockOpname->checked_items }}/{{ $stockOpname->total_items }} ({{ $prog }}%)</span></div>
        <div class="h-1.5 rounded-full overflow-hidden" style="background:var(--wms-surface-3)"><div class="h-full rounded-full transition-all" style="width:{{ $prog }}%;background:var(--color-brand-500)"></div></div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="font-semibold text-sm">Item Opname</h3></div>
        @if($stockOpname->items->isEmpty())<x-empty-state icon="scan-line" title="Belum ada item" />
        @else
            <div class="overflow-x-auto">
                <table class="wms-table">
                    <thead><tr><th>Bahan</th><th class="text-right">Sistem</th><th class="text-right">Aktual</th><th class="text-right">Varians</th><th class="text-center">Status</th></tr></thead>
                    <tbody>
                        @foreach($stockOpname->items as $item)
                            <tr><td><a href="{{ route('raw-materials.show', $item->raw_material_id) }}" class="font-medium hover:text-[var(--color-brand-600)]">{{ $item->rawMaterial?->name }}</a></td><td class="text-right font-mono">{{ number_format($item->system_quantity,1) }}</td><td class="text-right font-mono">{{ $item->check_status==='checked' ? number_format($item->actual_quantity,1) : '-' }}</td><td class="text-right font-mono @if($item->variance!=0 && $item->check_status==='checked')style="color:{{ $item->variance>0 ? 'var(--color-success-600)' : 'var(--color-danger-600)' }}"@endif">{{ $item->check_status==='checked' ? number_format($item->variance,1) : '-' }}</td><td class="text-center">@if($item->check_status==='checked')<x-badge color="success">Diperiksa</x-badge>@else<x-badge color="warning">Pending</x-badge>@endif</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.app>
