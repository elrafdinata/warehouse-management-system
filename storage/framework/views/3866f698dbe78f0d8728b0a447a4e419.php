<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $rawMaterial->name,'breadcrumbs' => [['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Bahan Baku', 'url' => route('raw-materials.index')], ['label' => $rawMaterial->code]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rawMaterial->name),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Bahan Baku', 'url' => route('raw-materials.index')], ['label' => $rawMaterial->code]])]); ?>
     <?php $__env->slot('actions', null, []); ?> 
        <a href="<?php echo e(route('raw-materials.index')); ?>" class="btn btn-secondary btn-sm">Kembali</a>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('raw-material.update')): ?><a href="<?php echo e(route('raw-materials.edit', $rawMaterial)); ?>" class="btn btn-primary btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg> Ubah</a><?php endif; ?>
     <?php $__env->endSlot(); ?>

    <?php $b = $rawMaterial->status_badge; ?>
    <div class="card mb-4 !p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <span class="grid place-items-center w-14 h-14 rounded-xl shrink-0" style="background:var(--color-brand-50);color:var(--color-brand-600)"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 3-1 4h8L15 3"/><path d="M7 7h10l-1 14H8z"/></svg></span>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap"><span class="font-mono text-xs font-semibold" style="color:var(--wms-text-subtle)"><?php echo e($rawMaterial->code); ?></span><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['data' => $b]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($b)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?></div>
                <h2 class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;"><?php echo e($rawMaterial->name); ?></h2>
                <p class="text-xs mt-0.5" style="color:var(--wms-text-muted)"><?php echo e($rawMaterial->category?->name); ?> · <?php echo e($rawMaterial->type ?? 'Bahan Baku'); ?></p>
            </div>
            <div class="flex gap-6">
                <div class="text-right"><p class="text-xs" style="color:var(--wms-text-subtle)">Stok</p><p class="text-lg font-bold"><?php echo e(number_format($rawMaterial->total_stock, 0)); ?> <span class="text-xs font-normal" style="color:var(--wms-text-muted)"><?php echo e($rawMaterial->unit?->code); ?></span></p></div>
                <div class="text-right"><p class="text-xs" style="color:var(--wms-text-subtle)">Nilai</p><p class="text-lg font-bold"><?php if(\App\Helpers\WmsHelper::canSeeValues()): ?> <?php echo e(\App\Helpers\WmsHelper::rp($rawMaterial->total_stock * $rawMaterial->unit_price / 1000)); ?>k <?php else: ?> — <?php endif; ?></p></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Stok per Batch</h3></div>
                <?php if($rawMaterial->inventories->isEmpty()): ?><?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'box','title' => 'Belum ada stok']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'box','title' => 'Belum ada stok']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="wms-table">
                            <thead><tr><th>Batch</th><th>Gudang</th><th>Rak</th><th class="text-right">Jumlah</th><th>Kedaluwarsa</th></tr></thead>
                            <tbody>
                                <?php $__currentLoopData = $rawMaterial->inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><span class="font-mono text-xs"><?php echo e($inv->batch?->batch_number ?? '-'); ?></span></td>
                                        <td><span class="text-xs"><?php echo e($inv->warehouse?->name); ?></span></td>
                                        <td><span class="text-xs" style="color:var(--wms-text-muted)"><?php echo e($inv->rack?->code ?? '-'); ?></span></td>
                                        <td class="text-right font-mono font-semibold"><?php echo e(number_format($inv->quantity, 0)); ?></td>
                                        <td><?php if($inv->batch?->expired_at): ?><span class="text-xs"><?php echo e($inv->batch->expired_at->format('d M Y')); ?></span><?php else: ?><span style="color:var(--wms-text-subtle)">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Riwayat Pergerakan</h3></div>
                <?php if($movements->isEmpty()): ?><?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'activity','title' => 'Belum ada pergerakan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'activity','title' => 'Belum ada pergerakan']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
                <?php else: ?>
                    <?php $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $isIn = $mov->type === 'in'; ?>
                        <div class="flex items-center gap-3 px-5 py-2.5 border-t" style="border-color:var(--wms-border)">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background:<?php echo e($isIn ? 'var(--color-success-500)' : 'var(--color-warning-500)'); ?>"></span>
                            <div class="flex-1 min-w-0"><p class="text-xs"><?php echo e($mov->type_label); ?></p><p class="text-[10px]" style="color:var(--wms-text-subtle)"><?php echo e($mov->warehouse?->name); ?> · <?php echo e($mov->created_at->diffForHumans()); ?></p></div>
                            <span class="font-mono font-semibold text-xs" style="color:<?php echo e($isIn ? 'var(--color-success-600)' : 'var(--color-warning-600)'); ?>"><?php echo e($isIn ? '+' : ''); ?><?php echo e(number_format($mov->quantity, 0)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="space-y-4">
            <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Informasi</h3></div><div class="card-body">
                <dl class="space-y-2.5 text-xs">
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Kode</dt><dd class="font-mono font-medium"><?php echo e($rawMaterial->code); ?></dd></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Satuan</dt><dd><?php echo e($rawMaterial->unit?->name ?? '-'); ?></dd></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Kategori</dt><dd><?php echo e($rawMaterial->category?->name ?? '-'); ?></dd></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Pemasok</dt><dd class="text-right"><?php echo e($rawMaterial->defaultSupplier?->name ?? '-'); ?></dd></div>
                    <div class="divider"></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Min. Stok</dt><dd class="font-semibold"><?php echo e(number_format($rawMaterial->reorder_point, 0)); ?></dd></div>
                    <div class="flex justify-between"><dt style="color:var(--wms-text-muted)">Harga</dt><dd class="font-semibold"><?php echo e(\App\Helpers\WmsHelper::rp($rawMaterial->unit_price)); ?></dd></div>
                </dl>
            </div></div>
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
<?php /**PATH C:\laragon\www\wms-belia\resources\views/raw-materials/show.blade.php ENDPATH**/ ?>