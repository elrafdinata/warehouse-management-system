<div class="card">
    <div class="card-header"><h3 class="font-semibold text-sm">Kinerja Pemasok</h3></div>
    <div class="overflow-x-auto">
        <table class="wms-table">
            <thead><tr><th>Pemasok</th><th class="text-center">Rating</th><th class="text-right">Material</th><th class="text-right">Total PO</th><th class="text-right">Nilai</th></tr></thead>
            <tbody>@foreach($suppliers as $s)<tr><td><span class="text-sm font-medium">{{ $s->name }}</span></td><td class="text-center"><span style="color:var(--color-warning-600)">{{ $s->rating_stars }}</span></td><td class="text-right">{{ $s->raw_materials_count }}</td><td class="text-right">{{ $s->purchase_orders_count }}</td><td class="text-right font-semibold">{{ \App\Helpers\WmsHelper::rp($s->total_po_value ?? 0) }}</td></tr>@endforeach</tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $suppliers->withQueryString()->links() }}</div>
</div>
