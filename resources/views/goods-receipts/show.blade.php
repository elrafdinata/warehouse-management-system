<x-layouts.app :title="$goodsReceipt->gr_number" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Penerimaan', 'url' => route('goods-receipts.index')], ['label' => $goodsReceipt->gr_number]]">
    <x-slot:actions><a href="{{ route('goods-receipts.index') }}" class="btn btn-secondary btn-sm">Kembali</a></x-slot:actions>

    @php $b = $goodsReceipt->status_badge; $qc = $goodsReceipt->qc_status_badge; @endphp
    <div class="card mb-4 !p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <span class="grid place-items-center w-14 h-14 rounded-xl shrink-0" style="background:var(--color-success-50);color:var(--color-success-600)"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 16h6M2 8l8 5 8-5M2 8v8a2 2 0 0 0 2 2h12"/></svg></span>
            <div class="flex-1"><h2 class="text-xl font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $goodsReceipt->gr_number }}</h2><p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">{{ $goodsReceipt->supplier?->name }} · {{ $goodsReceipt->received_date?->format('d F Y') }}</p></div>
            <div class="flex flex-col items-end gap-1"><x-badge :data="$b" /><x-badge :data="$qc" /></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Item Diterima</h3></div>
                <div class="overflow-x-auto">
                    <table class="wms-table">
                        <thead><tr><th>Bahan</th><th>Batch</th><th class="text-right">Qty</th><th class="text-center">QC</th><th>Kedaluwarsa</th></tr></thead>
                        <tbody>
                            @foreach($goodsReceipt->items as $item)
                                <tr><td><a href="{{ route('raw-materials.show', $item->raw_material_id) }}" class="font-medium hover:text-[var(--color-brand-600)]">{{ $item->rawMaterial?->name }}</a></td><td><span class="text-xs font-mono">{{ $item->batch_number ?? '-' }}</span></td><td class="text-right font-mono">{{ number_format($item->quantity,1) }}</td><td class="text-center">@if($item->qc_status==='approved')<x-badge color="success">Lulus</x-badge>@elseif($item->qc_status==='rejected')<x-badge color="danger">Gagal</x-badge>@else<x-badge color="warning">Pending</x-badge>@endif</td><td><span class="text-xs">{{ $item->expired_at?->format('d M Y') ?? '-' }}</span></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Detail</h3></div><div class="card-body">
            <dl class="space-y-2.5 text-xs">
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Pemasok</dt><dd class="text-right">{{ $goodsReceipt->supplier?->name }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Gudang</dt><dd>{{ $goodsReceipt->warehouse?->name }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Surat Jalan</dt><dd class="font-mono">{{ $goodsReceipt->delivery_note_no ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">PO</dt><dd>{{ $goodsReceipt->purchaseOrder?->po_number ?? '-' }}</dd></div>
            </dl>
            @if($goodsReceipt->qc_notes)<div class="mt-3 pt-3 border-t" style="border-color:var(--wms-border)"><p class="text-xs" style="color:var(--wms-text-muted)">{{ $goodsReceipt->qc_notes }}</p></div>@endif
        </div></div>
    </div>
</x-layouts.app>
