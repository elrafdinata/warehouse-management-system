@php
$menu = config('menu');
$pendingApprovals = \App\Models\Approval::where('status', 'pending')->count() ?? 0;
$user = auth()->user();
@endphp

<style>:root { --sidebar-w: 256px; }</style>

<aside
    class="fixed top-0 left-0 z-40 h-screen w-[256px] flex flex-col transition-transform duration-200 lg:translate-x-0"
    :class="$store.ui.mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    style="background: var(--wms-sidebar); border-right: 1px solid var(--wms-border);"
    id="app-sidebar">

    {{-- Logo --}}
    <div class="h-[60px] flex items-center gap-2.5 px-4 shrink-0 border-b" style="border-color: var(--wms-border);">
        <div class="grid place-items-center w-9 h-9 rounded-lg shrink-0" style="background: var(--color-brand-600);">
            <span class="font-bold text-white text-base">B</span>
        </div>
        <div class="min-w-0 flex-1">
            <p class="font-bold text-sm leading-tight truncate" style="font-family:'Plus Jakarta Sans',sans-serif;">WMS Belia</p>
            <p class="text-[10px] truncate" style="color: var(--wms-text-subtle);">Enterprise WMS</p>
        </div>
        <button x-on:click="$store.ui.mobileSidebar = false" class="lg:hidden p-1" style="color:var(--wms-text-subtle);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-4 no-scrollbar">
        @foreach($menu as $section)
            <div>
                <p class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider" style="color: var(--wms-text-subtle);">{{ $section['section'] }}</p>
                <div class="space-y-0.5">
                    @foreach($section['items'] as $item)
                        @php
                        $canSee = !$user || !isset($item['permission']) || $user->can($item['permission']);
                        if (!$canSee) continue;
                        $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route']));
                        @endphp
                        <a href="{{ route($item['route']) }}" class="nav-link {{ $active ? 'active' : '' }}">
                            <x-icon :name="$item['icon']" size="18" class="shrink-0" />
                            <span class="flex-1 truncate">{{ $item['label'] }}</span>
                            @if(isset($item['badge']) && $item['badge'] === 'pending_approvals' && $pendingApprovals > 0)
                                <span class="badge badge-danger !text-[10px] !px-1.5 !py-0.5">{{ $pendingApprovals }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    {{-- Footer --}}
    <div class="shrink-0 px-3 py-3 border-t" style="border-color: var(--wms-border);">
        <div class="flex items-center justify-between text-[10px] px-2" style="color: var(--wms-text-subtle);">
            <span>v{{ config('wms.version') }}</span>
            <span class="flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full" style="background: var(--color-success-500);"></span>
                Online
            </span>
        </div>
    </div>
</aside>
