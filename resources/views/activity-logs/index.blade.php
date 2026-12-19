<x-layouts.app :title="'Riwayat Aktivitas'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Analitik'], ['label' => 'Aktivitas']]">
    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 max-w-xs">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--wms-text-subtle)"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aktivitas..." class="input !pl-9 !py-2 !text-[13px]" />
                </div>
                <select name="action" class="select sm:w-36 !py-2 !text-[13px]"><option value="">Semua Aksi</option>@foreach(['login'=>'Masuk','logout'=>'Keluar','create'=>'Tambah','update'=>'Ubah','delete'=>'Hapus','approve'=>'Setujui','reject'=>'Tolak'] as $k=>$v)<option value="{{ $k }}" @selected(request('action')===$k)>{{ $v }}</option>@endforeach</select>
                <button class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>
        @if($logs->isEmpty())<x-empty-state icon="activity" title="Belum ada aktivitas" />
        @else
            <div class="overflow-x-auto">
                <table class="wms-table">
                    <thead><tr><th>Waktu</th><th>Pengguna</th><th class="text-center">Aksi</th><th>Deskripsi</th><th>IP</th></tr></thead>
                    <tbody>
                        @foreach($logs as $log)
                            @php $b = $log->action_badge; $cKey = $b['color'] === 'neutral' ? 'brand' : $b['color']; @endphp
                            <tr>
                                <td><span class="text-xs" style="color:var(--wms-text-muted)">{{ $log->created_at?->format('d M H:i') }}</span></td>
                                <td><div class="flex items-center gap-2"><span class="grid place-items-center w-6 h-6 rounded-full text-white text-[9px] font-semibold shrink-0" style="background:var(--color-brand-600)">{{ collect(explode(' ', $log->user_name ?? '?'))->take(2)->map(fn($w)=>mb_substr($w,0,1))->implode('') }}</span><span class="text-xs font-medium">{{ $log->user_name ?? 'System' }}</span></div></td>
                                <td class="text-center"><span class="badge badge-{{ $cKey }}">{{ $log->action_label }}</span></td>
                                <td><span class="text-xs">{{ $log->description }}</span></td>
                                <td><span class="text-xs font-mono" style="color:var(--wms-text-subtle)">{{ $log->ip_address }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $logs->withQueryString()->links() }}</div>
        @endif
    </div>
</x-layouts.app>
