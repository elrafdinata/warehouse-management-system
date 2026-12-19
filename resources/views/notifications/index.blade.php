<x-layouts.app :title="'Notifikasi'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Notifikasi']]">
    <x-slot:actions>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button class="btn btn-secondary btn-sm">Tandai Semua Dibaca</button>
        </form>
    </x-slot:actions>

    <div class="card">
        <div class="card-header flex items-center gap-2">
            <a href="{{ route('notifications.index') }}" class="btn btn-sm {{ request('filter') ? 'btn-ghost' : 'btn-primary' }}">Semua</a>
            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="btn btn-sm {{ request('filter') === 'unread' ? 'btn-primary' : 'btn-ghost' }}">Belum Dibaca</a>
        </div>

        @if($notifications->isEmpty())
            <x-empty-state icon="bell" title="Tidak ada notifikasi" />
        @else
            @foreach($notifications as $n)
                <div class="p-4 flex items-start gap-3 border-t {{ $n->is_read ? 'opacity-60' : '' }}" style="border-color:var(--wms-border)">
                    <span class="w-2 h-2 rounded-full mt-1.5 shrink-0" style="background: {{ $n->is_read ? 'transparent; border:1px solid var(--wms-border)' : 'var(--color-brand-500)' }}"></span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold">{{ $n->title }}</p>
                        <p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">{{ $n->message }}</p>
                        <p class="text-[10px] mt-1" style="color:var(--wms-text-subtle)">{{ $n->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$n->is_read)
                        <form method="POST" action="{{ route('notifications.read', $n) }}">
                            @csrf
                            <button class="btn btn-ghost btn-sm">Baca</button>
                        </form>
                    @endif
                </div>
            @endforeach
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)">{{ $notifications->withQueryString()->links() }}</div>
        @endif
    </div>
</x-layouts.app>
