<x-layouts.app :title="$goodsIssue->gi_number" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Pengeluaran', 'url' => route('goods-issues.index')], ['label' => $goodsIssue->gi_number]]">
    <x-slot:actions><a href="{{ route('goods-issues.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>

    @php $b = $goodsIssue->status_badge; @endphp
    <div class="card mb-4 !p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <span class="grid place-items-center w-14 h-14 rounded-xl shrink-0" style="background:var(--color-warning-50);color:var(--color-warning-600)"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 16h6M2 8l8 5 8-5M2 8v8a2 2 0 0 0 2 2h12"/></svg></span>
            <div class="flex-1"><h2 class="text-xl font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $goodsIssue->gi_number }}</h2><p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">Tujuan: {{ $goodsIssue->destination ?? '-' }}</p></div>
            <x-badge :data="$b" />
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Item Dikeluarkan</h3></div>
                <div class="overflow-x-auto">
                    <table class="wms-table">
                        <thead><tr><th>Bahan</th><th>Batch</th><th class="text-right">Qty</th><th class="text-right">Nilai</th></tr></thead>
                        <tbody>@foreach($goodsIssue->items as $item)<tr><td><a href="{{ route('raw-materials.show', $item->raw_material_id) }}" class="font-medium hover:text-[var(--color-brand-600)]">{{ $item->rawMaterial?->name }}</a></td><td><span class="text-xs font-mono" style="color:var(--wms-text-muted)">{{ $item->batch?->batch_number ?? '-' }}</span></td><td class="text-right font-mono">{{ number_format($item->quantity,1) }}</td><td class="text-right font-semibold">{{ \App\Helpers\WmsHelper::rp($item->quantity * $item->unit_price) }}</td></tr>@endforeach</tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Detail</h3></div><div class="card-body">
            <dl class="space-y-2.5 text-xs">
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Gudang</dt><dd>{{ $goodsIssue->warehouse?->name }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Tujuan</dt><dd class="text-right">{{ $goodsIssue->destination ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Referensi</dt><dd class="font-mono">{{ $goodsIssue->reference_no ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Tanggal</dt><dd>{{ $goodsIssue->issued_date?->format('d M Y') }}</dd></div>
            </dl>
            @if($goodsIssue->notes)<div class="mt-3 pt-3 border-t" style="border-color:var(--wms-border)"><p class="text-xs" style="color:var(--wms-text-muted)">{{ $goodsIssue->notes }}</p></div>@endif
        </div></div>
    </div>
</x-layouts.app>
