<x-layouts.app :title="'Permintaan Pembelian'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Transaksi'], ['label' => 'PR']]">
    <x-slot:actions>@can('purchase-request.create')<a href="{{ route('purchase-requests.create') }}" class="btn btn-primary btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Buat PR</a>@endcan</x-slot:actions>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 max-w-xs">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--wms-text-subtle)"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor PR..." class="input !pl-9 !py-2 !text-[13px]" />
                </div>
                <select name="status" class="select sm:w-40 !py-2 !text-[13px]"><option value="">Semua Status</option>@foreach(['draft'=>'Draf','pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','cancelled'=>'Dibatalkan'] as $k=>$v)<option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>@endforeach</select>
                <button class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>
        @if($prs->isEmpty())<x-empty-state icon="clipboard-check" title="Belum ada PR" />
        @else
            <div class="overflow-x-auto">
                <table class="wms-table">
                    <thead><tr><th>Nomor</th><th>Tanggal</th><th>Peminta</th><th class="text-center">Prioritas</th><th class="text-right">Nilai</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($prs as $pr)
                            @php $b = $pr->status_badge; @endphp
                            <tr>
                                <td><a href="{{ route('purchase-requests.show', $pr) }}" class="font-mono text-xs font-semibold hover:text-[var(--color-brand-600)]">{{ $pr->pr_number }}</a></td>
                                <td><span class="text-xs" style="color:var(--wms-text-muted)">{{ $pr->request_date?->format('d M Y') }}</span></td>
                                <td><span class="text-sm">{{ $pr->requester?->name }}</span></td>
                                <td class="text-center">@if($pr->priority==='urgent')<x-badge color="danger">Mendesak</x-badge>@elseif($pr->priority==='tinggi')<x-badge color="warning">Tinggi</x-badge>@elseif($pr->priority==='sedang')<x-badge color="info">Sedang</x-badge>@else<x-badge color="neutral">Rendah</x-badge>@endif</td>
                                <td class="text-right font-semibold">{{ \App\Helpers\WmsHelper::rp($pr->total_value) }}</td>
                                <td><x-badge :data="$b" /></td>
                                <td class="text-right"><a href="{{ route('purchase-requests.show', $pr) }}" class="btn btn-ghost btn-icon !p-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $prs->withQueryString()->links() }}</div>
        @endif
    </div>
</x-layouts.app>
