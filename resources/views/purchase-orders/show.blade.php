<x-layouts.app :title="$purchaseOrder->po_number" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'PO', 'url' => route('purchase-orders.index')], ['label' => $purchaseOrder->po_number]]">
    <x-slot:actions><a href="{{ route('purchase-orders.index') }}" class="btn btn-secondary btn-sm">Kembali</a><button onclick="window.print()" class="btn btn-outline btn-sm">Cetak</button></x-slot:actions>

    @php $b = $purchaseOrder->status_badge; @endphp
    <div class="card mb-4 !p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <span class="grid place-items-center w-14 h-14 rounded-xl shrink-0" style="background:var(--color-success-50);color:var(--color-success-600)"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span>
            <div class="flex-1"><h2 class="text-xl font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $purchaseOrder->po_number }}</h2><p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">{{ $purchaseOrder->supplier?->name }} · {{ $purchaseOrder->order_date?->format('d F Y') }}</p></div>
            <x-badge :data="$b" />
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Item Pesanan</h3></div>
                <div class="overflow-x-auto">
                    <table class="wms-table">
                        <thead><tr><th>Bahan</th><th class="text-right">Qty</th><th class="text-right">Harga</th><th class="text-right">Total</th></tr></thead>
                        <tbody>@foreach($purchaseOrder->items as $item)<tr><td><a href="{{ route('raw-materials.show', $item->raw_material_id) }}" class="font-medium hover:text-[var(--color-brand-600)]">{{ $item->rawMaterial?->name }}</a></td><td class="text-right font-mono">{{ number_format($item->quantity,1) }}</td><td class="text-right">{{ \App\Helpers\WmsHelper::rp($item->unit_price) }}</td><td class="text-right font-semibold">{{ \App\Helpers\WmsHelper::rp($item->line_total) }}</td></tr>@endforeach</tbody>
                    </table>
                </div>
                <div class="p-5 border-t space-y-1.5 text-sm" style="border-color:var(--wms-border)">
                    <div class="flex justify-between"><span style="color:var(--wms-text-muted)">Subtotal</span><span>{{ \App\Helpers\WmsHelper::rp($purchaseOrder->subtotal) }}</span></div>
                    @if($purchaseOrder->discount>0)<div class="flex justify-between"><span style="color:var(--wms-text-muted)">Diskon</span><span>- {{ \App\Helpers\WmsHelper::rp($purchaseOrder->discount) }}</span></div>@endif
                    <div class="flex justify-between"><span style="color:var(--wms-text-muted)">PPN ({{ $purchaseOrder->tax_percent }}%)</span><span>{{ \App\Helpers\WmsHelper::rp($purchaseOrder->tax_amount) }}</span></div>
                    <div class="flex justify-between pt-2 border-t" style="border-color:var(--wms-border)"><span class="font-semibold">Grand Total</span><span class="font-bold text-base">{{ \App\Helpers\WmsHelper::rp($purchaseOrder->grand_total) }}</span></div>
                </div>
            </div>
        </div>
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Detail</h3></div><div class="card-body">
            <dl class="space-y-2.5 text-xs">
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Nomor</dt><dd class="font-mono">{{ $purchaseOrder->po_number }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Pemasok</dt><dd class="text-right">{{ $purchaseOrder->supplier?->name }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Tanggal</dt><dd>{{ $purchaseOrder->order_date?->format('d M Y') }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Estimasi</dt><dd>{{ $purchaseOrder->expected_delivery_date?->format('d M Y') ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Termin</dt><dd>{{ $purchaseOrder->payment_terms ?? '-' }}</dd></div>
            </dl>
        </div></div>
    </div>
</x-layouts.app>
