<x-layouts.app :title="$supplier->name" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Pemasok', 'url' => route('suppliers.index')], ['label' => $supplier->code]]">
    <x-slot:actions>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        @can('supplier.update')<a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-primary btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg> Ubah</a>@endcan
    </x-slot:actions>

    @php $b = $supplier->status_badge; @endphp
    <div class="card mb-4 !p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <span class="grid place-items-center w-14 h-14 rounded-xl shrink-0" style="background:var(--color-success-50);color:var(--color-success-600)"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg></span>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2"><span class="font-mono text-xs font-semibold" style="color:var(--wms-text-subtle)">{{ $supplier->code }}</span><x-badge :data="$b" /></div>
                <h2 class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $supplier->name }}</h2>
                <p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">{{ $supplier->legal_name ?? $supplier->city ?? '' }}</p>
            </div>
            <div class="text-right"><p class="text-xs" style="color:var(--wms-text-subtle)">Rating</p><p class="text-2xl font-bold" style="color:var(--color-warning-600);font-family:'Plus Jakarta Sans',sans-serif;">{{ number_format($supplier->rating, 1) }}</p></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Material Disuplai</h3></div>
                @if($supplier->rawMaterials->isEmpty())<x-empty-state icon="flask" title="Belum ada material" />
                @else
                    @foreach($supplier->rawMaterials as $m)
                        <div class="flex items-center justify-between px-5 py-2.5 border-t" style="border-color:var(--wms-border)">
                            <div><p class="text-sm font-medium">{{ $m->name }}</p><p class="text-[10px] font-mono" style="color:var(--wms-text-subtle)">{{ $m->code }}</p></div>
                            <span class="text-xs">{{ \App\Helpers\WmsHelper::rp($m->unit_price) }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Riwayat PO</h3></div>
                @if($supplier->purchaseOrders->isEmpty())<x-empty-state icon="file-text" title="Belum ada PO" />
                @else
                    <div class="overflow-x-auto">
                        <table class="wms-table">
                            <thead><tr><th>Nomor PO</th><th>Tanggal</th><th class="text-right">Total</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($supplier->purchaseOrders as $po)
                                    @php $pb = $po->status_badge; @endphp
                                    <tr><td><a href="{{ route('purchase-orders.show', $po) }}" class="font-mono text-xs font-semibold hover:text-[var(--color-brand-600)]">{{ $po->po_number }}</a></td><td><span class="text-xs">{{ $po->order_date?->format('d M Y') }}</span></td><td class="text-right font-semibold">{{ \App\Helpers\WmsHelper::rp($po->grand_total) }}</td><td><x-badge :data="$pb" /></td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
        <div class="space-y-4">
            <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Kontak</h3></div><div class="card-body">
                <dl class="space-y-2.5 text-xs">
                    <div><dt style="color:var(--wms-text-muted)">PIC</dt><dd class="mt-0.5">{{ $supplier->pic_name ?? '-' }}</dd></div>
                    <div><dt style="color:var(--wms-text-muted)">Telepon</dt><dd class="mt-0.5">{{ $supplier->pic_phone ?? '-' }}</dd></div>
                    <div><dt style="color:var(--wms-text-muted)">Email</dt><dd class="mt-0.5 break-all">{{ $supplier->email ?? '-' }}</dd></div>
                    <div class="divider"></div>
                    <div><dt style="color:var(--wms-text-muted)">Alamat</dt><dd class="mt-0.5">{{ $supplier->address ?? '-' }}, {{ $supplier->city ?? '' }}</dd></div>
                    <div class="divider"></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Termin</dt><dd>{{ $supplier->payment_terms ?? '-' }}</dd></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Lead Time</dt><dd>{{ $supplier->lead_time_days }} hari</dd></div>
                </dl>
            </div></div>
        </div>
    </div>
</x-layouts.app>
