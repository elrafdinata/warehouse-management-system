<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
    <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Total SKU</p><p class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($totalSku) }}</p></div>
    <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Nilai Persediaan</p><p class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;">@if(\App\Helpers\WmsHelper::canSeeValues()) Rp {{ number_format($totalValue/1000000,1) }}jt @else — @endif</p></div>
</div>
<div class="card">
    <div class="card-header"><h3 class="font-semibold text-sm">Daftar Stok</h3></div>
    <div class="overflow-x-auto">
        <table class="wms-table">
            <thead><tr><th>Kode</th><th>Nama</th><th class="text-right">Stok</th><th class="text-right">Harga</th><th class="text-right">Nilai</th></tr></thead>
            <tbody>@foreach($materials as $m)<tr><td><span class="font-mono text-xs">{{ $m->code }}</span></td><td><span class="text-sm font-medium">{{ $m->name }}</span></td><td class="text-right font-mono">{{ number_format($m->total_stock ?? 0, 0) }}</td><td class="text-right">{{ \App\Helpers\WmsHelper::rp($m->unit_price) }}</td><td class="text-right font-semibold">{{ \App\Helpers\WmsHelper::rp(($m->total_stock ?? 0)*$m->unit_price) }}</td></tr>@endforeach</tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $materials->withQueryString()->links() }}</div>
</div>
