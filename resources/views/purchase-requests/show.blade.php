<x-layouts.app :title="$purchaseRequest->pr_number" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Permintaan Pembelian', 'url' => route('purchase-requests.index')], ['label' => $purchaseRequest->pr_number]]">
    <x-slot:actions>
        <a href="{{ route('purchase-requests.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" size="16" /> Kembali</a>
        <button class="btn btn-outline" onclick="window.print()"><x-icon name="print" size="16" /> Cetak</button>
    </x-slot:actions>

    @php $b = $purchaseRequest->status_badge; @endphp
    <x-card :padding="false" :hover="false" class="mb-5">
        <div class="card-body flex flex-col sm:flex-row sm:items-center gap-4">
            <span class="grid place-items-center w-14 h-14 rounded-2xl shrink-0" style="background: linear-gradient(135deg, color-mix(in srgb, var(--color-brand-600) 16%, transparent), color-mix(in srgb, var(--color-brand-500) 8%, transparent)); color: var(--color-brand-600);"><x-icon name="clipboard-check" size="28" /></span>
            <div class="flex-1">
                <h2 class="font-display text-2xl font-bold">{{ $purchaseRequest->pr_number }}</h2>
                <p class="text-sm text-muted">Diajukan oleh {{ $purchaseRequest->requester?->name }} - {{ $purchaseRequest->request_date?->format('d F Y') }}</p>
            </div>
            <x-badge :data="$b" />
        </div>
    </x-card>

    {{-- Action bar based on status --}}
    @if($purchaseRequest->status === 'draft')
        <x-card class="mb-5" :hover="false" style="background: linear-gradient(135deg, color-mix(in srgb, var(--color-warning-500) 8%, transparent), color-mix(in srgb, var(--color-warning-500) 3%, transparent)); border-color: color-mix(in srgb, var(--color-warning-500) 25%, var(--wms-border));">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <x-icon name="info" size="22" style="color: var(--color-warning-600);" />
                    <div>
                        <p class="font-semibold text-sm">PR ini masih berupa draf</p>
                        <p class="text-xs text-muted">Ajukan untuk persetujuan setelah item lengkap</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('purchase-requests.cancel', $purchaseRequest) }}" onsubmit="return confirm('Batalkan PR ini?')">
                        @csrf
                        <button class="btn btn-ghost btn-sm">Batalkan</button>
                    </form>
                    <form method="POST" action="{{ route('purchase-requests.submit', $purchaseRequest) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm"><x-icon name="arrow-up-right" size="14" /> Ajukan Persetujuan</button>
                    </form>
                </div>
            </div>
        </x-card>
    @elseif($canApprove)
        <x-card class="mb-5" :hover="false" style="background: linear-gradient(135deg, color-mix(in srgb, var(--color-brand-500) 8%, transparent), color-mix(in srgb, var(--color-brand-500) 3%, transparent)); border-color: color-mix(in srgb, var(--color-brand-500) 25%, var(--wms-border));">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <x-icon name="shield-check" size="22" style="color: var(--color-brand-600);" />
                    <div>
                        <p class="font-semibold text-sm">Menunggu persetujuan Anda</p>
                        <p class="text-xs text-muted">Tinjau item, lalu setujui atau tolak</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('approvals.reject', $purchaseRequest->approval) }}" onsubmit="return confirm('Tolak PR ini?')">
                        @csrf
                        <textarea name="comment" class="hidden"></textarea>
                        <button class="btn btn-danger btn-sm"><x-icon name="x" size="14" /> Tolak</button>
                    </form>
                    <form method="POST" action="{{ route('approvals.approve', $purchaseRequest->approval) }}">
                        @csrf
                        <textarea name="comment" class="hidden"></textarea>
                        <button class="btn btn-success btn-sm"><x-icon name="check" size="14" /> Setujui</button>
                    </form>
                </div>
            </div>
        </x-card>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 space-y-5">
            <x-card title="Item Diminta" icon="flask" :padding="false">
                @if($purchaseRequest->items->isEmpty())
                    <x-empty-state icon="flask" title="Belum ada item" description="PR ini belum memiliki item." />
                @else
                    <div class="overflow-x-auto">
                        <table class="wms-table">
                            <thead>
                                <tr>
                                    <th>Bahan</th>
                                    <th class="text-right">Jumlah</th>
                                    <th class="text-right">Harga</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchaseRequest->items as $item)
                                    <tr>
                                        <td>
                                            <a href="{{ route('raw-materials.show', $item->raw_material_id) }}" class="font-medium hover:text-[color:var(--color-brand-600)]">{{ $item->rawMaterial?->name }}</a>
                                            <p class="text-xs text-subtle font-mono">{{ $item->rawMaterial?->code }}</p>
                                        </td>
                                        <td class="text-right font-mono">{{ number_format($item->quantity, 1) }} {{ $item->unit?->code }}</td>
                                        <td class="text-right">{{ \App\Helpers\WmsHelper::rp($item->unit_price) }}</td>
                                        <td class="text-right font-semibold">{{ \App\Helpers\WmsHelper::rp($item->line_total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right font-semibold">Total</td>
                                    <td class="text-right font-display font-bold text-base">{{ \App\Helpers\WmsHelper::rp($purchaseRequest->total_value) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </x-card>

            @if($purchaseRequest->approval)
                @php $appr = $purchaseRequest->approval; @endphp
                <x-card title="Alur Persetujuan" icon="shield-check" :hover="false">
                    <div class="space-y-3">
                        @foreach($appr->steps as $step)
                            @php
                            $sb = $step->action_badge;
                            $iconNm = $step->action === 'approved' ? 'check' : ($step->action === 'rejected' ? 'x' : 'clock');
                            $stepColor = $sb['color'] === 'neutral' ? 'brand' : $sb['color'];
                            @endphp
                            <div class="flex items-center gap-3">
                                <span class="grid place-items-center w-9 h-9 rounded-full shrink-0" style="background: color-mix(in srgb, var(--color-{{ $stepColor }}-500) 14%, transparent); color: var(--color-{{ $stepColor }}-600);">
                                    <x-icon :name="$iconNm" size="16" />
                                </span>
                                <div class="flex-1">
                                    <p class="text-sm font-medium">{{ $step->label }}</p>
                                    <p class="text-xs text-subtle">
                                        {{ $step->approver?->name ?? 'Menunggu' }}
                                        @if($step->acted_at) - {{ $step->acted_at->diffForHumans() }} @endif
                                        @if($step->comment) - "{{ $step->comment }}" @endif
                                    </p>
                                </div>
                                <x-badge :data="$sb" />
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @endif
        </div>

        <div class="space-y-5">
            <x-card title="Detail" icon="info" :hover="false">
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-muted">Nomor</dt><dd class="font-mono font-medium">{{ $purchaseRequest->pr_number }}</dd></div>
                    <div class="flex justify-between"><dt class="text-muted">Tanggal</dt><dd>{{ $purchaseRequest->request_date?->format('d M Y') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-muted">Dibutuhkan</dt><dd>{{ $purchaseRequest->required_date?->format('d M Y') ?? '-' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-muted">Gudang</dt><dd>{{ $purchaseRequest->warehouse?->name ?? '-' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-muted">Prioritas</dt><dd>{{ ucfirst($purchaseRequest->priority) }}</dd></div>
                    @if($purchaseRequest->purpose)
                    <div class="flex justify-between"><dt class="text-muted">Keperluan</dt><dd class="text-right">{{ $purchaseRequest->purpose }}</dd></div>
                    @endif
                    <hr class="divider" />
                    <div class="flex justify-between"><dt class="text-muted font-medium">Total Nilai</dt><dd class="font-bold">{{ \App\Helpers\WmsHelper::rp($purchaseRequest->total_value) }}</dd></div>
                </dl>
            </x-card>
            @if($purchaseRequest->notes)
            <x-card title="Catatan" icon="file-text" :hover="false">
                <p class="text-sm text-muted">{{ $purchaseRequest->notes }}</p>
            </x-card>
            @endif
        </div>
    </div>
</x-layouts.app>
