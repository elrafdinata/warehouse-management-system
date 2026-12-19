<x-layouts.app :title="'Persetujuan'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Persetujuan']]">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Menunggu</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-warning-600)">{{ number_format($summary['pending']) }}</p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Mendesak</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-danger-600)">{{ number_format($summary['urgent']) }}</p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Disetujui</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-success-600)">{{ number_format($summary['approved']) }}</p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Ditolak</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-danger-600)">{{ number_format($summary['rejected']) }}</p></div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex gap-2">
                <select name="status" class="select sm:w-36 !py-2 !text-[13px]">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected(request('status')==='pending')>Menunggu</option>
                    <option value="approved" @selected(request('status')==='approved')>Disetujui</option>
                    <option value="rejected" @selected(request('status')==='rejected')>Ditolak</option>
                </select>
                <select name="priority" class="select sm:w-36 !py-2 !text-[13px]">
                    <option value="">Semua Prioritas</option>
                    <option value="urgent" @selected(request('priority')==='urgent')>Mendesak</option>
                    <option value="tinggi" @selected(request('priority')==='tinggi')>Tinggi</option>
                    <option value="sedang" @selected(request('priority')==='sedang')>Sedang</option>
                    <option value="rendah" @selected(request('priority')==='rendah')>Rendah</option>
                </select>
                <button class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>

        @if($approvals->isEmpty())
            <x-empty-state icon="shield-check" title="Tidak ada persetujuan" />
        @else
            @foreach($approvals as $approval)
                @php
                    $b = $approval->status_badge;
                    $p = $approval->priority_badge;
                    $userRole = auth()->user()->roles->first() ? auth()->user()->roles->first()->name : null;
                    $canAct = false;
                    if ($approval->status === 'pending' && $userRole) {
                        $canAct = $approval->steps()->where('role_name', $userRole)->where('action', 'pending')->exists();
                    }
                @endphp
                <div class="p-4 flex flex-col lg:flex-row lg:items-center gap-3 border-t" style="border-color:var(--wms-border)">
                    <span class="grid place-items-center w-10 h-10 rounded-lg shrink-0" style="background:var(--color-warning-50);color:var(--color-warning-600)">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="font-semibold text-sm">{{ $approval->title }}</p>
                            <x-badge :data="$p" />
                            <x-badge :data="$b" />
                        </div>
                        <p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">{{ $approval->requestedBy ? $approval->requestedBy->name : '-' }}</p>
                    </div>
                    @if($canAct)
                        <div class="flex gap-2 shrink-0">
                            <form method="POST" action="{{ route('approvals.reject', $approval) }}" onsubmit="return confirm('Tolak?')">
                                @csrf
                                <button class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                            <form method="POST" action="{{ route('approvals.approve', $approval) }}">
                                @csrf
                                <button class="btn btn-success btn-sm">Setujui</button>
                            </form>
                        </div>
                    @else
                        <span class="text-xs shrink-0" style="color:var(--wms-text-subtle)">Menunggu</span>
                    @endif
                </div>
            @endforeach
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $approvals->withQueryString()->links() }}</div>
        @endif
    </div>
</x-layouts.app>
