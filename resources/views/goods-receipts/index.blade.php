<x-layouts.app :title="'Penerimaan Barang'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Transaksi'], ['label' => 'Penerimaan']]">
    <x-slot:actions>@can('goods-receipt.create')<a href="{{ route('goods-receipts.create') }}" class="btn btn-primary btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Baru</a>@endcan</x-slot:actions>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 max-w-xs">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--wms-text-subtle)"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor GR..." class="input !pl-9 !py-2 !text-[13px]" />
                </div>
                <select name="status" class="select sm:w-40 !py-2 !text-[13px]"><option value="">Semua Status</option>@foreach(['draft'=>'Draf','pending_qc'=>'Menunggu QC','approved'=>'Disetujui QC','rejected'=>'Ditolak QC','received'=>'Diterima','finished'=>'Selesai'] as $k=>$v)<option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>@endforeach</select>
                <button class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>
        @if($receipts->isEmpty())<x-empty-state icon="package-check" title="Belum ada penerimaan" />
        @else
            <div class="overflow-x-auto">
                <table class="wms-table">
                    <thead><tr><th>Nomor</th><th>Pemasok</th><th>Tanggal</th><th>Surat Jalan</th><th class="text-center">QC</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($receipts as $gr)
                            @php $b = $gr->status_badge; $qc = $gr->qc_status_badge; @endphp
                            <tr>
                                <td><a href="{{ route('goods-receipts.show', $gr) }}" class="font-mono text-xs font-semibold hover:text-[var(--color-brand-600)]">{{ $gr->gr_number }}</a></td>
                                <td><span class="text-sm">{{ $gr->supplier?->name }}</span></td>
                                <td><span class="text-xs" style="color:var(--wms-text-muted)">{{ $gr->received_date?->format('d M Y') }}</span></td>
                                <td><span class="text-xs font-mono" style="color:var(--wms-text-muted)">{{ $gr->delivery_note_no ?? '-' }}</span></td>
                                <td class="text-center"><x-badge :data="$qc" /></td>
                                <td><x-badge :data="$b" /></td>
                                <td class="text-right"><a href="{{ route('goods-receipts.show', $gr) }}" class="btn btn-ghost btn-icon !p-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $receipts->withQueryString()->links() }}</div>
        @endif
    </div>
</x-layouts.app>
