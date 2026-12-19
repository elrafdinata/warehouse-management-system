<?php
$user = auth()->user();
$unread = $user ? $user->notifications()->where('is_read', false)->count() : 0;
$pendingApprovals = \App\Models\Approval::where('status', 'pending')->count();
?>

<header class="sticky top-0 z-20 h-[60px] flex items-center px-4 lg:px-5 shrink-0" style="background: var(--wms-surface); border-bottom: 1px solid var(--wms-border);">
    <button x-on:click="$store.ui.mobileSidebar = true" class="lg:hidden w-10 h-10 grid place-items-center rounded-lg shrink-0 -ml-2 mr-1 hover:bg-[var(--wms-surface-2)]" style="color: var(--wms-text-muted);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
    </button>

    
    <div class="hidden sm:block w-[280px] shrink-0">
        <button x-on:click="$dispatch('open-search')" class="w-full flex items-center gap-2.5 pl-3 pr-2 py-2 rounded-lg" style="background: var(--wms-surface-2); border: 1px solid transparent;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--wms-text-subtle);"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <span class="text-[13px] flex-1 text-left" style="color: var(--wms-text-subtle);">Cari bahan, pemasok, PO...</span>
            <kbd class="text-[10px] px-1.5 py-0.5 rounded hidden md:block" style="color: var(--wms-text-subtle); background: var(--wms-surface); border: 1px solid var(--wms-border);">Ctrl K</kbd>
        </button>
    </div>

    <div class="flex-1"></div>

    <div class="flex items-center gap-1 shrink-0">
        
        <div x-data="{ open: false, theme: (window.wmsCurrentTheme ? window.wmsCurrentTheme() : 'light') }" class="relative">
            <button x-on:click="open = !open" class="w-10 h-10 grid place-items-center rounded-lg hover:bg-[var(--wms-surface-2)]" style="color: var(--wms-text-muted);">
                <svg x-show="theme !== 'dark'" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                <svg x-show="theme === 'dark'" x-cloak width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            </button>
            <div x-show="open" x-transition x-cloak x-on:click.outside="open = false" class="absolute right-0 top-11 w-32 py-1 scale-in z-50" style="background: var(--wms-surface); border: 1px solid var(--wms-border); border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,.12);">
                <button x-on:click="theme = 'light'; window.wmsSetTheme('light'); open = false" class="w-full flex items-center gap-2 px-3 py-2 text-[13px] hover:bg-[var(--wms-surface-2)]">Terang</button>
                <button x-on:click="theme = 'dark'; window.wmsSetTheme('dark'); open = false" class="w-full flex items-center gap-2 px-3 py-2 text-[13px] hover:bg-[var(--wms-surface-2)]">Gelap</button>
                <button x-on:click="theme = 'system'; window.wmsSetTheme('system'); open = false" class="w-full flex items-center gap-2 px-3 py-2 text-[13px] hover:bg-[var(--wms-surface-2)]">Sistem</button>
            </div>
        </div>

        
        <div x-data="{ open: false }" class="relative">
            <button x-on:click="open = !open" class="w-10 h-10 grid place-items-center rounded-lg hover:bg-[var(--wms-surface-2)] relative" style="color: var(--wms-text-muted);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                <?php if($unread > 0): ?>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full" style="background: var(--color-danger-500);"></span>
                <?php endif; ?>
            </button>
            <div x-show="open" x-transition x-cloak x-on:click.outside="open = false" class="absolute right-0 top-11 w-80 max-w-[calc(100vw-2rem)] scale-in overflow-hidden z-50" style="background: var(--wms-surface); border: 1px solid var(--wms-border); border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,.12);">
                <div class="px-4 py-3 flex items-center justify-between" style="border-bottom: 1px solid var(--wms-border);">
                    <p class="font-semibold text-sm">Notifikasi</p>
                    <?php if($unread > 0): ?><span class="badge badge-danger"><?php echo e($unread); ?></span><?php endif; ?>
                </div>
                <div class="max-h-[300px] overflow-y-auto">
                    <?php $notifs = $user ? $user->notifications()->latest()->limit(6)->get() : collect(); ?>
                    <?php $__empty_1 = true; $__currentLoopData = $notifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e($notif->link ?? '#'); ?>" class="block px-4 py-3 hover:bg-[var(--wms-surface-2)]" style="border-bottom: 1px solid var(--wms-border);">
                            <div class="flex items-start gap-2.5">
                                <span class="w-2 h-2 rounded-full mt-1.5 shrink-0" style="background: <?php echo e($notif->is_read ? 'transparent; border:1px solid var(--wms-border)' : 'var(--color-brand-500)'); ?>;"></span>
                                <div class="min-w-0">
                                    <p class="text-[13px] font-medium truncate"><?php echo e($notif->title); ?></p>
                                    <p class="text-xs truncate" style="color: var(--wms-text-muted);"><?php echo e($notif->message); ?></p>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="px-4 py-8 text-center text-sm" style="color: var(--wms-text-muted);">Tidak ada notifikasi</div>
                    <?php endif; ?>
                </div>
                <a href="<?php echo e(route('notifications.index')); ?>" class="block text-center text-xs font-semibold py-2.5 hover:bg-[var(--wms-surface-2)]" style="border-top: 1px solid var(--wms-border); color: var(--color-brand-600);">Lihat semua</a>
            </div>
        </div>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('approval.view')): ?>
        <a href="<?php echo e(route('approvals.index')); ?>" class="w-10 h-10 grid place-items-center rounded-lg hover:bg-[var(--wms-surface-2)] relative" style="color: var(--wms-text-muted);" title="Persetujuan">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            <?php if($pendingApprovals > 0): ?>
                <span class="absolute top-1 right-1 min-w-[16px] h-4 px-1 grid place-items-center text-[9px] font-bold text-white rounded-full" style="background: var(--color-warning-500);"><?php echo e($pendingApprovals > 9 ? '9+' : $pendingApprovals); ?></span>
            <?php endif; ?>
        </a>
        <?php endif; ?>

        <div class="w-px h-7 mx-1.5" style="background: var(--wms-border);"></div>

        
        <div x-data="{ open: false }" class="relative">
            <button x-on:click="open = !open" class="flex items-center gap-2 h-10 pl-1 pr-2 rounded-lg hover:bg-[var(--wms-surface-2)]">
                <span class="w-8 h-8 rounded-full grid place-items-center text-white text-[11px] font-semibold shrink-0" style="background: var(--color-brand-600);">
                    <?php echo e($user ? $user->initials : '?'); ?>

                </span>
                <div class="hidden sm:block text-left max-w-[120px]">
                    <p class="text-[13px] font-semibold leading-tight truncate"><?php echo e($user ? $user->name : ''); ?></p>
                    <p class="text-[10px] leading-tight truncate" style="color: var(--wms-text-subtle);"><?php echo e($user ? $user->role_label : ''); ?></p>
                </div>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="hidden sm:block shrink-0" style="color: var(--wms-text-subtle);"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div x-show="open" x-transition x-cloak x-on:click.outside="open = false" class="absolute right-0 top-11 w-56 py-1 scale-in z-50" style="background: var(--wms-surface); border: 1px solid var(--wms-border); border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,.12);">
                <div class="px-3 py-2.5" style="border-bottom: 1px solid var(--wms-border);">
                    <p class="text-[13px] font-semibold truncate"><?php echo e($user ? $user->name : ''); ?></p>
                    <p class="text-[11px] truncate" style="color: var(--wms-text-subtle);"><?php echo e($user ? $user->email : ''); ?></p>
                </div>
                <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-2.5 px-3 py-2 text-[13px] hover:bg-[var(--wms-surface-2)]">Profil</a>
                <a href="<?php echo e(route('settings.index')); ?>" class="flex items-center gap-2.5 px-3 py-2 text-[13px] hover:bg-[var(--wms-surface-2)]">Pengaturan</a>
                <a href="<?php echo e(route('activity-logs.index')); ?>" class="flex items-center gap-2.5 px-3 py-2 text-[13px] hover:bg-[var(--wms-surface-2)]">Aktivitas</a>
                <div class="my-1 mx-3 h-px" style="background: var(--wms-border);"></div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] hover:bg-[var(--wms-surface-2)]" style="color: var(--color-danger-600);">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>


<div x-data="searchModal" x-cloak @open-search.window="show = true; $nextTick(() => $refs.searchInput.focus())" @keydown.escape.window="show = false" @keydown.k.window.prevent="show = true; $nextTick(() => $refs.searchInput.focus())">
    <div x-show="show" x-transition.opacity class="fixed inset-0 z-[90] flex items-start justify-center pt-[10vh] px-4" style="background: rgba(0,0,0,.5); backdrop-filter: blur(4px);" x-on:click.self="show = false">
        <div x-show="show" x-transition class="w-full max-w-xl scale-in" style="background: var(--wms-surface); border: 1px solid var(--wms-border); border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.2); overflow: hidden;">
            
            <div class="flex items-center gap-3 px-4 py-3.5" style="border-bottom: 1px solid var(--wms-border);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--wms-text-subtle);"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input x-ref="searchInput" x-model="query" @input.debounce.300ms="search()" type="text" placeholder="Cari bahan baku, pemasok, gudang, PO..." class="flex-1 bg-transparent outline-none text-sm" style="color: var(--wms-text);" />
                <button x-on:click="show = false" class="text-xs px-2 py-1 rounded" style="color: var(--wms-text-subtle); background: var(--wms-surface-2);">ESC</button>
            </div>
            
            <div class="max-h-[400px] overflow-y-auto">
                
                <template x-if="!query">
                    <div class="p-2">
                        <p class="px-3 py-1.5 text-[10px] font-semibold uppercase tracking-wider" style="color: var(--wms-text-subtle);">Navigasi Cepat</p>
                        <template x-for="item in quickLinks" :key="item.label">
                            <a :href="item.url" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[var(--wms-surface-2)]">
                                <span class="w-8 h-8 grid place-items-center rounded-lg shrink-0" :style="'background:var(--wms-surface-3);color:var(--wms-text-muted)'" x-html="item.icon"></span>
                                <span class="text-sm" x-text="item.label"></span>
                            </a>
                        </template>
                    </div>
                </template>
                
                <template x-if="query">
                    <div class="p-2">
                        <template x-if="loading">
                            <div class="px-3 py-6 text-center text-sm" style="color: var(--wms-text-muted);">Mencari...</div>
                        </template>
                        <template x-if="!loading && results.length === 0">
                            <div class="px-3 py-6 text-center text-sm" style="color: var(--wms-text-muted);">Tidak ditemukan untuk "<span x-text="query"></span>"</div>
                        </template>
                        <template x-for="group in groupedResults" :key="group.label">
                            <div>
                                <p class="px-3 py-1.5 text-[10px] font-semibold uppercase tracking-wider" style="color: var(--wms-text-subtle);" x-text="group.label"></p>
                                <template x-for="item in group.items" :key="item.id">
                                    <a :href="item.url" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[var(--wms-surface-2)]">
                                        <span class="w-8 h-8 grid place-items-center rounded-lg shrink-0" style="background: var(--wms-surface-3); color: var(--wms-text-muted);" x-html="item.icon"></span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-medium truncate" x-text="item.title"></p>
                                            <p class="text-xs truncate" style="color: var(--wms-text-subtle);" x-text="item.subtitle"></p>
                                        </div>
                                        <span class="badge badge-neutral" x-text="group.label"></span>
                                    </a>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
            
            <div class="flex items-center justify-between px-4 py-2.5 text-[11px]" style="border-top: 1px solid var(--wms-border); color: var(--wms-text-subtle);">
                <div class="flex items-center gap-3">
                    <span><kbd class="px-1 rounded" style="background:var(--wms-surface-2)">↑↓</kbd> navigasi</span>
                    <span><kbd class="px-1 rounded" style="background:var(--wms-surface-2)">↵</kbd> pilih</span>
                </div>
                <span>WMS Belia Search</span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('searchModal', () => ({
        show: false,
        query: '',
        loading: false,
        results: [],
        quickLinks: [
            { label: 'Dashboard', url: '<?php echo e(route("dashboard")); ?>', icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>' },
            { label: 'Bahan Baku', url: '<?php echo e(route("raw-materials.index")); ?>', icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 3-1 4h8L15 3"/><path d="M7 7h10l-1 14H8z"/></svg>' },
            { label: 'Pemasok', url: '<?php echo e(route("suppliers.index")); ?>', icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>' },
            { label: 'Gudang', url: '<?php echo e(route("warehouses.index")); ?>', icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35"/><path d="M6 18h12M6 14h12M6 10h12"/></svg>' },
            { label: 'Persetujuan', url: '<?php echo e(route("approvals.index")); ?>', icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>' },
            { label: 'Laporan', url: '<?php echo e(route("reports.index")); ?>', icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><rect x="7" y="11" width="3" height="6"/><rect x="12" y="7" width="3" height="10"/></svg>' },
        ],
        get groupedResults() {
            const groups = {};
            this.results.forEach(r => {
                if (!groups[r.type]) groups[r.type] = [];
                groups[r.type].push(r);
            });
            return Object.entries(groups).map(([label, items]) => ({ label, items }));
        },
        async search() {
            if (!this.query || this.query.length < 2) { this.results = []; return; }
            this.loading = true;
            try {
                const res = await fetch('/api/search?q=' + encodeURIComponent(this.query), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                this.results = await res.json();
            } catch(e) { this.results = []; }
            this.loading = false;
        }
    }));
});
</script>
<?php /**PATH C:\laragon\www\wms-belia\resources\views/partials/topbar.blade.php ENDPATH**/ ?>