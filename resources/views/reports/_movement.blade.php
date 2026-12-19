<div class="card">
    <div class="card-header"><h3 class="font-semibold text-sm">Riwayat Pergerakan</h3></div>
    <div class="overflow-x-auto">
        <table class="wms-table">
            <thead><tr><th>Waktu</th><th>Bahan</th><th>Tipe</th><th>Gudang</th><th class="text-right">Jumlah</th></tr></thead>
            <tbody>@foreach($movements as $mov)<tr><td><span class="text-xs" style="color:var(--wms-text-muted)">{{ $mov->moved_at?->format('d M H:i') }}</span></td><td><span class="text-sm">{{ $mov->rawMaterial?->name }}</span></td><td><span class="text-xs">{{ $mov->type_label }}</span></td><td><span class="text-xs" style="color:var(--wms-text-muted)">{{ $mov->warehouse?->name }}</span></td><td class="text-right font-mono font-semibold @if($mov->type==='in')text-[var(--color-success-600)]@else text-[var(--color-warning-600)]@endif">{{ $mov->type==='in' ? '+' : '' }}{{ number_format($mov->quantity,0) }}</td></tr>@endforeach</tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $movements->withQueryString()->links() }}</div>
</div>
