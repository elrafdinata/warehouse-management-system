<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Riwayat Aktivitas','breadcrumbs' => [['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Analitik'], ['label' => 'Aktivitas']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Riwayat Aktivitas'),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Analitik'], ['label' => 'Aktivitas']])]); ?>
    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 max-w-xs">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--wms-text-subtle)"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari aktivitas..." class="input !pl-9 !py-2 !text-[13px]" />
                </div>
                <select name="action" class="select sm:w-36 !py-2 !text-[13px]"><option value="">Semua Aksi</option><?php $__currentLoopData = ['login'=>'Masuk','logout'=>'Keluar','create'=>'Tambah','update'=>'Ubah','delete'=>'Hapus','approve'=>'Setujui','reject'=>'Tolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('action')===$k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                <button class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>
        <?php if($logs->isEmpty()): ?><?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'activity','title' => 'Belum ada aktivitas']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'activity','title' => 'Belum ada aktivitas']); ?>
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
                    <thead><tr><th>Waktu</th><th>Pengguna</th><th class="text-center">Aksi</th><th>Deskripsi</th><th>IP</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $b = $log->action_badge; $cKey = $b['color'] === 'neutral' ? 'brand' : $b['color']; ?>
                            <tr>
                                <td><span class="text-xs" style="color:var(--wms-text-muted)"><?php echo e($log->created_at?->format('d M H:i')); ?></span></td>
                                <td><div class="flex items-center gap-2"><span class="grid place-items-center w-6 h-6 rounded-full text-white text-[9px] font-semibold shrink-0" style="background:var(--color-brand-600)"><?php echo e(collect(explode(' ', $log->user_name ?? '?'))->take(2)->map(fn($w)=>mb_substr($w,0,1))->implode('')); ?></span><span class="text-xs font-medium"><?php echo e($log->user_name ?? 'System'); ?></span></div></td>
                                <td class="text-center"><span class="badge badge-<?php echo e($cKey); ?>"><?php echo e($log->action_label); ?></span></td>
                                <td><span class="text-xs"><?php echo e($log->description); ?></span></td>
                                <td><span class="text-xs font-mono" style="color:var(--wms-text-subtle)"><?php echo e($log->ip_address); ?></span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t" style="border-color:var(--wms-border)"><?php echo e($logs->withQueryString()->links()); ?></div>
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
<?php /**PATH C:\laragon\www\wms-belia\resources\views/activity-logs/index.blade.php ENDPATH**/ ?>