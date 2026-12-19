<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Pemasok','breadcrumbs' => [['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Master Data'], ['label' => 'Pemasok']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Pemasok'),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Master Data'], ['label' => 'Pemasok']])]); ?>
     <?php $__env->slot('actions', null, []); ?> 
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('supplier.create')): ?><a href="<?php echo e(route('suppliers.create')); ?>" class="btn btn-primary btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Tambah</a><?php endif; ?>
     <?php $__env->endSlot(); ?>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Total</p><p class="text-xl font-bold mt-0.5" style="font-family:'Plus Jakarta Sans',sans-serif;"><?php echo e(number_format($summary['total'])); ?></p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Aktif</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-success-600);font-family:'Plus Jakarta Sans',sans-serif;"><?php echo e(number_format($summary['aktif'])); ?></p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Menunggu</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-warning-600);font-family:'Plus Jakarta Sans',sans-serif;"><?php echo e(number_format($summary['pending'])); ?></p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Blacklist</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-danger-600);font-family:'Plus Jakarta Sans',sans-serif;"><?php echo e(number_format($summary['blacklist'])); ?></p></div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 max-w-xs">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--wms-text-subtle)"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari pemasok..." class="input !pl-9 !py-2 !text-[13px]" />
                </div>
                <select name="status" class="select sm:w-36 !py-2 !text-[13px]">
                    <option value="">Semua Status</option>
                    <option value="aktif" <?php if(request('status')==='aktif'): echo 'selected'; endif; ?>>Aktif</option>
                    <option value="pending" <?php if(request('status')==='pending'): echo 'selected'; endif; ?>>Menunggu</option>
                    <option value="nonaktif" <?php if(request('status')==='nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
                    <option value="blacklist" <?php if(request('status')==='blacklist'): echo 'selected'; endif; ?>>Blacklist</option>
                </select>
                <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>
        <?php if($suppliers->isEmpty()): ?>
            <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'truck','title' => 'Belum ada pemasok']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'truck','title' => 'Belum ada pemasok']); ?>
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
                    <thead><tr><th>Kode</th><th>Nama</th><th>PIC</th><th>Kota</th><th class="text-center">Rating</th><th>Status</th><th class="text-right">Material</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $badge = $s->status_badge; ?>
                            <tr>
                                <td><span class="font-mono text-xs font-semibold"><?php echo e($s->code); ?></span></td>
                                <td><a href="<?php echo e(route('suppliers.show', $s)); ?>" class="font-medium hover:text-[var(--color-brand-600)]"><?php echo e($s->name); ?></a></td>
                                <td><span class="text-xs"><?php echo e($s->pic_name ?? '-'); ?></span></td>
                                <td><span class="text-xs" style="color:var(--wms-text-muted)"><?php echo e($s->city ?? '-'); ?></span></td>
                                <td class="text-center"><span class="text-xs" style="color:var(--color-warning-600)"><?php echo e($s->rating_stars); ?></span></td>
                                <td><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['data' => $badge]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($badge)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?></td>
                                <td class="text-right font-semibold"><?php echo e($s->raw_materials_count ?? 0); ?></td>
                                <td class="text-right">
                                    <a href="<?php echo e(route('suppliers.show', $s)); ?>" class="btn btn-ghost btn-icon !p-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('supplier.update')): ?><a href="<?php echo e(route('suppliers.edit', $s)); ?>" class="btn btn-ghost btn-icon !p-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></a><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)"><?php echo e($suppliers->withQueryString()->links()); ?></div>
        <?php endif; ?>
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
<?php /**PATH C:\laragon\www\wms-belia\resources\views/suppliers/index.blade.php ENDPATH**/ ?>