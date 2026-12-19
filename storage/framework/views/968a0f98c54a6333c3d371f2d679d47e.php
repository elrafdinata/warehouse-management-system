<?php
$menu = config('menu');
$pendingApprovals = \App\Models\Approval::where('status', 'pending')->count() ?? 0;
$user = auth()->user();
?>

<style>:root { --sidebar-w: 256px; }</style>

<aside
    class="fixed top-0 left-0 z-40 h-screen w-[256px] flex flex-col transition-transform duration-200 lg:translate-x-0"
    :class="$store.ui.mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    style="background: var(--wms-sidebar); border-right: 1px solid var(--wms-border);"
    id="app-sidebar">

    
    <div class="h-[60px] flex items-center gap-2.5 px-4 shrink-0 border-b" style="border-color: var(--wms-border);">
        <div class="grid place-items-center w-9 h-9 rounded-lg shrink-0" style="background: var(--color-brand-600);">
            <span class="font-bold text-white text-base">B</span>
        </div>
        <div class="min-w-0 flex-1">
            <p class="font-bold text-sm leading-tight truncate" style="font-family:'Plus Jakarta Sans',sans-serif;">WMS Belia</p>
            <p class="text-[10px] truncate" style="color: var(--wms-text-subtle);">Enterprise WMS</p>
        </div>
        <button x-on:click="$store.ui.mobileSidebar = false" class="lg:hidden p-1" style="color:var(--wms-text-subtle);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>

    
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-4 no-scrollbar">
        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <p class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider" style="color: var(--wms-text-subtle);"><?php echo e($section['section']); ?></p>
                <div class="space-y-0.5">
                    <?php $__currentLoopData = $section['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                        $canSee = !$user || !isset($item['permission']) || $user->can($item['permission']);
                        if (!$canSee) continue;
                        $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route']));
                        ?>
                        <a href="<?php echo e(route($item['route'])); ?>" class="nav-link <?php echo e($active ? 'active' : ''); ?>">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $item['icon'],'size' => '18','class' => 'shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['icon']),'size' => '18','class' => 'shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                            <span class="flex-1 truncate"><?php echo e($item['label']); ?></span>
                            <?php if(isset($item['badge']) && $item['badge'] === 'pending_approvals' && $pendingApprovals > 0): ?>
                                <span class="badge badge-danger !text-[10px] !px-1.5 !py-0.5"><?php echo e($pendingApprovals); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    
    <div class="shrink-0 px-3 py-3 border-t" style="border-color: var(--wms-border);">
        <div class="flex items-center justify-between text-[10px] px-2" style="color: var(--wms-text-subtle);">
            <span>v<?php echo e(config('wms.version')); ?></span>
            <span class="flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full" style="background: var(--color-success-500);"></span>
                Online
            </span>
        </div>
    </div>
</aside>
<?php /**PATH C:\laragon\www\wms-belia\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>