<x-layouts.app :title="'Stock Opname'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Transaksi'], ['label' => 'Opname']]">
    <div class="card">
        @if($opnames->isEmpty())<x-empty-state icon="scan-line" title="Belum ada stock opname" />
        @else
            <div class="overflow-x-auto">
                <table class="wms-table">
                    <thead><tr><th>Nomor</th><th>Jadwal</th><th>Gudang</th><th class="text-center">Progress</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($opnames as $so)
                            @php $b = $so->status_badge; $prog = $so->progress_percent; @endphp
                            <tr>
                                <td><a href="{{ route('stock-opnames.show', $so) }}" class="font-mono text-xs font-semibold hover:text-[var(--color-brand-600)]">{{ $so->so_number }}</a></td>
                                <td><span class="text-sm">{{ $so->schedule_name ?? '-' }}</span></td>
                                <td><span class="text-xs">{{ $so->warehouse?->name }}</span></td>
                                <td class="text-center"><div class="flex items-center gap-2 justify-center"><div class="w-16 h-1.5 rounded-full overflow-hidden" style="background:var(--wms-surface-3)"><div class="h-full rounded-full" style="width:{{ $prog }}%;background:var(--color-brand-500)"></div></div><span class="text-xs font-semibold">{{ $prog }}%</span></div></td>
                                <td><x-badge :data="$b" /></td>
                                <td class="text-right"><a href="{{ route('stock-opnames.show', $so) }}" class="btn btn-ghost btn-icon !p-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $opnames->withQueryString()->links() }}</div>
        @endif
    </div>
</x-layouts.app>
