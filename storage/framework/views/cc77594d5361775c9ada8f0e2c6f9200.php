<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Laporan','breadcrumbs' => [['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Analitik'], ['label' => 'Laporan']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Laporan'),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Analitik'], ['label' => 'Laporan']])]); ?>
    <?php $tabs = ['stock'=>'Stok','movement'=>'Pergerakan','purchase'=>'Pembelian','supplier'=>'Pemasok']; ?>
    <div class="flex items-center gap-1.5 mb-4 overflow-x-auto no-scrollbar pb-1">
        <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $tc = $tab === $k ? 'btn-primary' : 'btn-secondary'; ?>
            <a href="<?php echo e(route('reports.index', ['tab' => $k])); ?>" class="btn btn-sm <?php echo e($tc); ?> whitespace-nowrap"><?php echo e($label); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($tab === 'stock'): ?>
        <?php echo $__env->make('reports._stock', ['materials' => $materials, 'totalSku' => $totalSku, 'totalValue' => $totalValue], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($tab === 'movement'): ?>
        <?php echo $__env->make('reports._movement', ['movements' => $movements], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($tab === 'purchase'): ?>
        <?php echo $__env->make('reports._purchase', ['pos' => $pos, 'prCount' => $prCount, 'poValue' => $poValue], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($tab === 'supplier'): ?>
        <?php echo $__env->make('reports._supplier', ['suppliers' => $suppliers], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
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
<?php /**PATH C:\laragon\www\wms-belia\resources\views/reports/index.blade.php ENDPATH**/ ?>