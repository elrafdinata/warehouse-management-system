<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Pengaturan','breadcrumbs' => [['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Sistem'], ['label' => 'Pengaturan']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Pengaturan'),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Sistem'], ['label' => 'Pengaturan']])]); ?>
<div x-data="{ tab: 'tampilan' }" class="grid grid-cols-1 lg:grid-cols-4 gap-4">
    
    <div class="lg:col-span-1">
        <div class="card !p-2 space-y-0.5">
            <button x-on:click="tab='tampilan'" class="nav-link w-full text-left" :class="tab==='tampilan' ? 'active' : ''"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2"/></svg> Tampilan</button>
            <button x-on:click="tab='perusahaan'" class="nav-link w-full text-left" :class="tab==='perusahaan' ? 'active' : ''"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg> Perusahaan</button>
            <button x-on:click="tab='notifikasi'" class="nav-link w-full text-left" :class="tab==='notifikasi' ? 'active' : ''"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg> Notifikasi</button>
            <button x-on:click="tab='keamanan'" class="nav-link w-full text-left" :class="tab==='keamanan' ? 'active' : ''"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg> Keamanan</button>
            <button x-on:click="tab='sistem'" class="nav-link w-full text-left" :class="tab==='sistem' ? 'active' : ''"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><rect x="2" y="3" width="20" height="8" rx="2"/><rect x="2" y="13" width="20" height="8" rx="2"/><path d="M6 7h.01M6 17h.01"/></svg> Sistem</button>
        </div>
    </div>

    <div class="lg:col-span-3 space-y-4">
        
        <div x-show="tab==='tampilan'" class="card">
            <div class="card-header"><h3 class="font-semibold text-sm">Tampilan</h3></div>
            <div class="card-body space-y-5">
                <div>
                    <p class="label">Tema</p>
                    <div class="grid grid-cols-3 gap-3">
                        <button type="button" onclick="window.wmsSetTheme('light')" class="p-4 rounded-xl text-center border transition-colors hover:border-[var(--color-brand-400)]" style="background:var(--wms-surface-2);border-color:var(--wms-border)"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mx-auto mb-2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2"/></svg><span class="text-xs font-medium">Terang</span></button>
                        <button type="button" onclick="window.wmsSetTheme('dark')" class="p-4 rounded-xl text-center border transition-colors hover:border-[var(--color-brand-400)]" style="background:var(--wms-surface-2);border-color:var(--wms-border)"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mx-auto mb-2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg><span class="text-xs font-medium">Gelap</span></button>
                        <button type="button" onclick="window.wmsSetTheme('system')" class="p-4 rounded-xl text-center border transition-colors hover:border-[var(--color-brand-400)]" style="background:var(--wms-surface-2);border-color:var(--wms-border)"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mx-auto mb-2"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3"/></svg><span class="text-xs font-medium">Sistem</span></button>
                    </div>
                </div>
                <div>
                    <p class="label">Warna Aksen</p>
                    <div class="flex gap-3">
                        <?php $accents = ['blue'=>'#3366ff','emerald'=>'#10b981','violet'=>'#7c3aed','amber'=>'#f59e0b','rose'=>'#f43f5e']; ?>
                        <?php $__currentLoopData = $accents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" onclick="document.documentElement.style.setProperty('--color-brand-600','<?php echo e($color); ?>');localStorage.setItem('wms_accent','<?php echo e($color); ?>');" class="w-9 h-9 rounded-full border-2 border-white transition-transform hover:scale-110" style="background:<?php echo e($color); ?>;box-shadow:0 2px 8px rgba(0,0,0,.15)" title="<?php echo e(ucfirst($name)); ?>"></button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>

        
        <div x-show="tab==='perusahaan'" x-cloak class="card">
            <div class="card-header"><h3 class="font-semibold text-sm">Informasi Perusahaan</h3></div>
            <div class="card-body">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-xs" style="color:var(--wms-text-muted)">Nama Perusahaan</dt><dd class="font-medium mt-0.5"><?php echo e(config('wms.company.name')); ?></dd></div>
                    <div><dt class="text-xs" style="color:var(--wms-text-muted)">Nama Singkat</dt><dd class="font-medium mt-0.5"><?php echo e(config('wms.company.short_name')); ?></dd></div>
                    <div><dt class="text-xs" style="color:var(--wms-text-muted)">Industri</dt><dd class="font-medium mt-0.5"><?php echo e(config('wms.company.industry')); ?></dd></div>
                    <div><dt class="text-xs" style="color:var(--wms-text-muted)">Versi Sistem</dt><dd class="font-medium mt-0.5"><?php echo e(config('wms.version')); ?></dd></div>
                </dl>
            </div>
        </div>

        
        <div x-show="tab==='notifikasi'" x-cloak class="card">
            <div class="card-header"><h3 class="font-semibold text-sm">Preferensi Notifikasi</h3></div>
            <div class="card-body space-y-3">
                <label class="flex items-center justify-between p-3 rounded-lg" style="background:var(--wms-surface-2)"><span class="text-sm">Notifikasi Persetujuan</span><input type="checkbox" checked class="w-4 h-4" style="accent-color:var(--color-brand-600)"></label>
                <label class="flex items-center justify-between p-3 rounded-lg" style="background:var(--wms-surface-2)"><span class="text-sm">Peringatan Stok Menipis</span><input type="checkbox" checked class="w-4 h-4" style="accent-color:var(--color-brand-600)"></label>
                <label class="flex items-center justify-between p-3 rounded-lg" style="background:var(--wms-surface-2)"><span class="text-sm">Material Kedaluwarsa</span><input type="checkbox" checked class="w-4 h-4" style="accent-color:var(--color-brand-600)"></label>
                <label class="flex items-center justify-between p-3 rounded-lg" style="background:var(--wms-surface-2)"><span class="text-sm">Aktivitas Pengguna</span><input type="checkbox" class="w-4 h-4" style="accent-color:var(--color-brand-600)"></label>
            </div>
        </div>

        
        <div x-show="tab==='keamanan'" x-cloak class="card">
            <div class="card-header"><h3 class="font-semibold text-sm">Keamanan</h3></div>
            <div class="card-body space-y-3">
                <label class="flex items-center justify-between p-3 rounded-lg" style="background:var(--wms-surface-2)"><span class="text-sm">Verifikasi Dua Faktor (2FA)</span><input type="checkbox" class="w-4 h-4" style="accent-color:var(--color-brand-600)"></label>
                <label class="flex items-center justify-between p-3 rounded-lg" style="background:var(--wms-surface-2)"><span class="text-sm">Notifikasi Login Baru</span><input type="checkbox" checked class="w-4 h-4" style="accent-color:var(--color-brand-600)"></label>
                <label class="flex items-center justify-between p-3 rounded-lg" style="background:var(--wms-surface-2)"><span class="text-sm">Blokir Login Setelah 5x Gagal</span><input type="checkbox" checked class="w-4 h-4" style="accent-color:var(--color-brand-600)"></label>
                <div class="p-3 rounded-lg" style="background:var(--wms-surface-2)">
                    <p class="text-xs" style="color:var(--wms-text-muted)">Durasi Sesi</p>
                    <select class="select mt-1 sm:w-48"><option>30 menit</option><option>1 jam</option><option selected>2 jam</option><option>8 jam</option><option>24 jam</option></select>
                </div>
            </div>
        </div>

        
        <div x-show="tab==='sistem'" x-cloak class="card">
            <div class="card-header"><h3 class="font-semibold text-sm">Status Sistem</h3></div>
            <div class="card-body grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="p-3 rounded-lg text-center" style="background:var(--wms-surface-2)"><div class="w-2 h-2 rounded-full mx-auto mb-1.5" style="background:var(--color-success-500)"></div><p class="text-xs" style="color:var(--wms-text-muted)">Database</p><p class="text-sm font-semibold">Online</p></div>
                <div class="p-3 rounded-lg text-center" style="background:var(--wms-surface-2)"><div class="w-2 h-2 rounded-full mx-auto mb-1.5" style="background:var(--color-success-500)"></div><p class="text-xs" style="color:var(--wms-text-muted)">Storage</p><p class="text-sm font-semibold">Tersedia</p></div>
                <div class="p-3 rounded-lg text-center" style="background:var(--wms-surface-2)"><div class="w-2 h-2 rounded-full mx-auto mb-1.5" style="background:var(--color-success-500)"></div><p class="text-xs" style="color:var(--wms-text-muted)">Queue</p><p class="text-sm font-semibold">Aktif</p></div>
                <div class="p-3 rounded-lg text-center" style="background:var(--wms-surface-2)"><div class="w-2 h-2 rounded-full mx-auto mb-1.5" style="background:var(--color-success-500)"></div><p class="text-xs" style="color:var(--wms-text-muted)">Cache</p><p class="text-sm font-semibold">Terisi</p></div>
            </div>
        </div>
    </div>
</div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\wms-belia\resources\views/settings/index.blade.php ENDPATH**/ ?>