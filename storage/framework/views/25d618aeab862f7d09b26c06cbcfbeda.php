<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Persetujuan','breadcrumbs' => [['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Persetujuan']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Persetujuan'),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Persetujuan']])]); ?>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Menunggu</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-warning-600)"><?php echo e(number_format($summary['pending'])); ?></p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Mendesak</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-danger-600)"><?php echo e(number_format($summary['urgent'])); ?></p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Disetujui</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-success-600)"><?php echo e(number_format($summary['approved'])); ?></p></div>
        <div class="kpi-card !p-4"><p class="text-xs" style="color:var(--wms-text-muted)">Ditolak</p><p class="text-xl font-bold mt-0.5" style="color:var(--color-danger-600)"><?php echo e(number_format($summary['rejected'])); ?></p></div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex gap-2">
                <select name="status" class="select sm:w-36 !py-2 !text-[13px]">
                    <option value="">Semua Status</option>
                    <option value="pending" <?php if(request('status')==='pending'): echo 'selected'; endif; ?>>Menunggu</option>
                    <option value="approved" <?php if(request('status')==='approved'): echo 'selected'; endif; ?>>Disetujui</option>
                    <option value="rejected" <?php if(request('status')==='rejected'): echo 'selected'; endif; ?>>Ditolak</option>
                </select>
                <select name="priority" class="select sm:w-36 !py-2 !text-[13px]">
                    <option value="">Semua Prioritas</option>
                    <option value="urgent" <?php if(request('priority')==='urgent'): echo 'selected'; endif; ?>>Mendesak</option>
                    <option value="tinggi" <?php if(request('priority')==='tinggi'): echo 'selected'; endif; ?>>Tinggi</option>
                    <option value="sedang" <?php if(request('priority')==='sedang'): echo 'selected'; endif; ?>>Sedang</option>
                    <option value="rendah" <?php if(request('priority')==='rendah'): echo 'selected'; endif; ?>>Rendah</option>
                </select>
                <button class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>

        <?php if($approvals->isEmpty()): ?>
            <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'shield-check','title' => 'Tidak ada persetujuan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'shield-check','title' => 'Tidak ada persetujuan']); ?>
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
            <?php $__currentLoopData = $approvals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $b = $approval->status_badge;
                    $p = $approval->priority_badge;
                    $userRole = auth()->user()->roles->first() ? auth()->user()->roles->first()->name : null;
                    $canAct = false;
                    if ($approval->status === 'pending' && $userRole) {
                        $canAct = $approval->steps()->where('role_name', $userRole)->where('action', 'pending')->exists();
                    }
                ?>
                <div class="p-4 flex flex-col lg:flex-row lg:items-center gap-3 border-t" style="border-color:var(--wms-border)">
                    <span class="grid place-items-center w-10 h-10 rounded-lg shrink-0" style="background:var(--color-warning-50);color:var(--color-warning-600)">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="font-semibold text-sm"><?php echo e($approval->title); ?></p>
                            <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['data' => $p]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($p)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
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
<?php endif; ?>
                        </div>
                        <p class="text-xs mt-0.5" style="color:var(--wms-text-muted)"><?php echo e($approval->requestedBy ? $approval->requestedBy->name : '-'); ?></p>
                    </div>
                    <?php if($canAct): ?>
                        <div class="flex gap-2 shrink-0">
                            <form method="POST" action="<?php echo e(route('approvals.reject', $approval)); ?>" onsubmit="return confirm('Tolak?')">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                            <form method="POST" action="<?php echo e(route('approvals.approve', $approval)); ?>">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-success btn-sm">Setujui</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <span class="text-xs shrink-0" style="color:var(--wms-text-subtle)">Menunggu</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)"><?php echo e($approvals->withQueryString()->links()); ?></div>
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
<?php /**PATH C:\laragon\www\wms-belia\resources\views/approvals/index.blade.php ENDPATH**/ ?>