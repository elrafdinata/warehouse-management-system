<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
    <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Total PR</p><p class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($prCount) }}</p></div>
    <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Total Nilai PO</p><p class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;">@if(\App\Helpers\WmsHelper::canSeeValues()) Rp {{ number_format($poValue/1000000,1) }}jt @else — @endif</p></div>
</div>
<div class="card">
    <div class="card-header"><h3 class="font-semibold text-sm">Pesanan Pembelian</h3></div>
    <div class="overflow-x-auto">
        <table class="wms-table">
            <thead><tr><th>Nomor</th><th>Pemasok</th><th class="text-right">Total</th><th>Status</th></tr></thead>
            <tbody>@foreach($pos as $po)@php $b=$po->status_badge; @endphp<tr><td><span class="font-mono text-xs">{{ $po->po_number }}</span></td><td><span class="text-sm">{{ $po->supplier?->name }}</span></td><td class="text-right font-semibold">{{ \App\Helpers\WmsHelper::rp($po->grand_total) }}</td><td><x-badge :data="$b" /></td></tr>@endforeach</tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $pos->withQueryString()->links() }}</div>
</div>
