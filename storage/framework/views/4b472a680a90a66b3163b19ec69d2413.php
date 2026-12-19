<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['items' => []]));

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

foreach (array_filter((['items' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<nav class="flex items-center gap-1.5 text-xs mb-4" aria-label="Breadcrumb">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
        $isLast = $i === array_key_last($items);
        $label = is_array($item) ? ($item['label'] ?? '') : $item;
        $url = is_array($item) ? ($item['url'] ?? null) : null;
        ?>
        <?php if($i > 0): ?>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0" style="color: var(--wms-text-subtle);"><path d="m9 6 6 6-6 6"/></svg>
        <?php endif; ?>
        <?php if($url && !$isLast): ?>
            <a href="<?php echo e($url); ?>" style="color: var(--wms-text-muted);" class="hover:text-[var(--color-brand-600)] transition-colors"><?php echo e($label); ?></a>
        <?php else: ?>
            <span class="<?php echo e($isLast ? 'font-semibold' : ''); ?>" style="color: <?php echo e($isLast ? 'var(--wms-text)' : 'var(--wms-text-muted)'); ?>;"><?php echo e($label); ?></span>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>
<?php /**PATH C:\laragon\www\wms-belia\resources\views/components/breadcrumb.blade.php ENDPATH**/ ?>