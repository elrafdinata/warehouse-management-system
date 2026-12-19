<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null, 'breadcrumbs' => []]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title' => null, 'breadcrumbs' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#3366ff">
    <title><?php echo e(($title ? $title . ' · ' : '')); ?><?php echo e(config('wms.company.short_name')); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/app.css')); ?>">
    <script src="<?php echo e(asset('assets/app.js')); ?>" defer></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</head>
<body class="min-h-screen" x-data x-cloak>
    <script>
        (function(){
            var t = localStorage.getItem('wms_theme') || 'light';
            var dark = t === 'dark' || (t === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
            if (dark) document.documentElement.classList.add('dark');
        })();
    </script>
    <?php $flashData = session()->only(['success', 'error', 'warning', 'info']); ?>
    <script>window.__flash = <?php echo json_encode($flashData, 15, 512) ?>;</script>

    <div class="min-h-screen flex">
        <?php echo $__env->make('partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div x-show="$store.ui.mobileSidebar" x-cloak x-transition.opacity x-on:click="$store.ui.mobileSidebar = false" class="fixed inset-0 z-30 lg:hidden" style="background: rgba(0,0,0,.4);"></div>

        <div class="flex-1 flex flex-col min-w-0 lg:pl-[256px]">
            <?php echo $__env->make('partials.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-5">
                <div class="max-w-[1400px] mx-auto">
                    <?php if($breadcrumbs): ?>
                        <?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => $breadcrumbs]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($breadcrumbs)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $attributes = $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $component = $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>
                    <?php endif; ?>
                    <?php $pageTitle = $title ?? null; $pageActions = $actions ?? null; ?>
                    <?php if($pageTitle): ?>
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <h1 class="text-xl font-bold" style="font-family:'Plus Jakarta Sans',sans-serif; letter-spacing:-.03em;"><?php echo e($pageTitle); ?></h1>
                            <?php if($pageActions): ?>
                                <div class="flex items-center gap-2 flex-wrap"><?php echo e($pageActions); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo e($slot); ?>

                </div>
            </main>

            <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    
    <div x-data="toastHost" class="fixed top-4 right-4 z-[100] flex flex-col gap-2 w-[340px] max-w-[calc(100vw-2rem)]">
        <template x-for="t in items" :key="t.id">
            <div class="surface p-3.5 flex items-start gap-3 scale-in" style="box-shadow: 0 12px 32px rgba(0,0,0,.1);">
                <span class="grid place-items-center w-8 h-8 rounded-lg shrink-0" :style="'background:' + ({success:'rgba(22,179,100,.1)',warning:'rgba(255,145,10,.1)',danger:'rgba(240,68,56,.1)',info:'rgba(51,102,255,.1)'}[t.type] || 'rgba(0,0,0,.05)') + ';color:' + ({success:'#099254',warning:'#fb720c',danger:'#b42318',info:'#1a3fe0'}[t.type] || '#5a6478')">
                    <svg x-show="t.type==='success'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m20 6-11 11-5-5"/></svg>
                    <svg x-show="t.type==='warning'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 9v4M12 17h.01"/><path d="m10.3 3.9-8.1 14a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3l-8.1-14a2 2 0 0 0-3.4 0Z"/></svg>
                    <svg x-show="t.type==='danger'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6M9 9l6 6"/></svg>
                    <svg x-show="t.type==='info'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="9"/><path d="M12 16v-4M12 8h.01"/></svg>
                </span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold" x-text="t.title"></p>
                    <p class="text-xs mt-0.5" style="color:var(--wms-text-muted);" x-text="t.message"></p>
                </div>
                <button x-on:click="dismiss(t.id)" class="shrink-0" style="color:var(--wms-text-subtle);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
        </template>
    </div>

    
    <div x-data="confirmDelete" x-cloak>
        <div x-show="show" x-transition.opacity class="fixed inset-0 z-[110] grid place-items-center p-4" style="background: rgba(0,0,0,.5); backdrop-filter: blur(4px);">
            <div x-show="show" x-transition.scale class="surface w-full max-w-sm p-6 scale-in">
                <div class="flex items-start gap-4">
                    <span class="grid place-items-center w-11 h-11 rounded-xl shrink-0" style="background: var(--color-danger-50); color: var(--color-danger-600);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m10.3 3.9-8.1 14a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3l-8.1-14a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></svg>
                    </span>
                    <div>
                        <h3 class="font-semibold text-base" style="font-family:'Plus Jakarta Sans',sans-serif;">Konfirmasi Hapus</h3>
                        <p class="text-sm mt-1" style="color:var(--wms-text-muted);">Yakin ingin menghapus? Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-5">
                    <button class="btn btn-secondary" x-on:click="show = false">Batal</button>
                    <button class="btn btn-danger"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <style>[x-cloak]{display:none!important}</style>
</body>
</html>
<?php /**PATH C:\laragon\www\wms-belia\resources\views/components/layouts/app.blade.php ENDPATH**/ ?>