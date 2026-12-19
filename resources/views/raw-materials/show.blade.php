<x-layouts.app :title="$rawMaterial->name" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Bahan Baku', 'url' => route('raw-materials.index')], ['label' => $rawMaterial->code]]">
    <x-slot:actions>
        <a href="{{ route('raw-materials.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        @can('raw-material.update')<a href="{{ route('raw-materials.edit', $rawMaterial) }}" class="btn btn-primary btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg> Ubah</a>@endcan
    </x-slot:actions>

    @php $b = $rawMaterial->status_badge; @endphp
    <div class="card mb-4 !p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <span class="grid place-items-center w-14 h-14 rounded-xl shrink-0" style="background:var(--color-brand-50);color:var(--color-brand-600)"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 3-1 4h8L15 3"/><path d="M7 7h10l-1 14H8z"/></svg></span>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap"><span class="font-mono text-xs font-semibold" style="color:var(--wms-text-subtle)">{{ $rawMaterial->code }}</span><x-badge :data="$b" /></div>
                <h2 class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $rawMaterial->name }}</h2>
                <p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">{{ $rawMaterial->category?->name }} · {{ $rawMaterial->type ?? 'Bahan Baku' }}</p>
            </div>
            <div class="flex gap-6">
                <div class="text-right"><p class="text-xs" style="color:var(--wms-text-subtle)">Stok</p><p class="text-lg font-bold">{{ number_format($rawMaterial->total_stock, 0) }} <span class="text-xs font-normal" style="color:var(--wms-text-muted)">{{ $rawMaterial->unit?->code }}</span></p></div>
                <div class="text-right"><p class="text-xs" style="color:var(--wms-text-subtle)">Nilai</p><p class="text-lg font-bold">@if(\App\Helpers\WmsHelper::canSeeValues()) {{ \App\Helpers\WmsHelper::rp($rawMaterial->total_stock * $rawMaterial->unit_price / 1000) }}k @else — @endif</p></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Stok per Batch</h3></div>
                @if($rawMaterial->inventories->isEmpty())<x-empty-state icon="box" title="Belum ada stok" />
                @else
                    <div class="overflow-x-auto">
                        <table class="wms-table">
                            <thead><tr><th>Batch</th><th>Gudang</th><th>Rak</th><th class="text-right">Jumlah</th><th>Kedaluwarsa</th></tr></thead>
                            <tbody>
                                @foreach($rawMaterial->inventories as $inv)
                                    <tr>
                                        <td><span class="font-mono text-xs">{{ $inv->batch?->batch_number ?? '-' }}</span></td>
                                        <td><span class="text-xs">{{ $inv->warehouse?->name }}</span></td>
                                        <td><span class="text-xs" style="color:var(--wms-text-muted)">{{ $inv->rack?->code ?? '-' }}</span></td>
                                        <td class="text-right font-mono font-semibold">{{ number_format($inv->quantity, 0) }}</td>
                                        <td>@if($inv->batch?->expired_at)<span class="text-xs">{{ $inv->batch->expired_at->format('d M Y') }}</span>@else<span style="color:var(--wms-text-subtle)">-</span>@endif</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Riwayat Pergerakan</h3></div>
                @if($movements->isEmpty())<x-empty-state icon="activity" title="Belum ada pergerakan" />
                @else
                    @foreach($movements as $mov)
                        @php $isIn = $mov->type === 'in'; @endphp
                        <div class="flex items-center gap-3 px-5 py-2.5 border-t" style="border-color:var(--wms-border)">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background:{{ $isIn ? 'var(--color-success-500)' : 'var(--color-warning-500)' }}"></span>
                            <div class="flex-1 min-w-0"><p class="text-xs">{{ $mov->type_label }}</p><p class="text-[10px]" style="color:var(--wms-text-subtle)">{{ $mov->warehouse?->name }} · {{ $mov->created_at->diffForHumans() }}</p></div>
                            <span class="font-mono font-semibold text-xs" style="color:{{ $isIn ? 'var(--color-success-600)' : 'var(--color-warning-600)' }}">{{ $isIn ? '+' : '' }}{{ number_format($mov->quantity, 0) }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
        <div class="space-y-4">
            <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Informasi</h3></div><div class="card-body">
                <dl class="space-y-2.5 text-xs">
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Kode</dt><dd class="font-mono font-medium">{{ $rawMaterial->code }}</dd></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Satuan</dt><dd>{{ $rawMaterial->unit?->name ?? '-' }}</dd></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Kategori</dt><dd>{{ $rawMaterial->category?->name ?? '-' }}</dd></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Pemasok</dt><dd class="text-right">{{ $rawMaterial->defaultSupplier?->name ?? '-' }}</dd></div>
                    <div class="divider"></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Min. Stok</dt><dd class="font-semibold">{{ number_format($rawMaterial->reorder_point, 0) }}</dd></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Harga</dt><dd class="font-semibold">{{ \App\Helpers\WmsHelper::rp($rawMaterial->unit_price) }}</dd></div>
                </dl>
            </div></div>
        </div>
    </div>
</x-layouts.app>
