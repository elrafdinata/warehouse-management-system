<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['color' => 'neutral', 'icon' => null, 'dot' => false, 'data' => null]));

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

foreach (array_filter((['color' => 'neutral', 'icon' => null, 'dot' => false, 'data' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
if (is_array($data)) { $color = $data['color'] ?? $color; $label = $data['label'] ?? ''; } else { $label = null; }
$colors = ['success','warning','danger','info','violet','neutral'];
$c = in_array($color, $colors) ? $color : 'neutral';
?>

<span <?php echo e($attributes->merge(['class' => 'badge badge-' . $c])); ?>>
    <?php if($dot): ?><span class="w-1.5 h-1.5 rounded-full" style="background: currentColor;"></span><?php endif; ?>
    <?php echo e($label ?? $slot); ?>

</span>
<?php /**PATH C:\laragon\www\wms-belia\resources\views/components/badge.blade.php ENDPATH**/ ?>