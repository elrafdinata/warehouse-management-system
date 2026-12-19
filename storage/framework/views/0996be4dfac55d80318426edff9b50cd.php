<?php if($paginator->hasPages()): ?>
<nav class="flex items-center justify-between gap-3">
    <p class="text-xs" style="color:var(--wms-text-muted)"><?php echo e($paginator->firstItem() ?? 0); ?>–<?php echo e($paginator->lastItem() ?? 0); ?> / <?php echo e($paginator->total()); ?></p>
    <div class="flex items-center gap-1">
        <?php if($paginator->onFirstPage()): ?>
            <button disabled class="btn btn-ghost btn-sm !px-2 opacity-40"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 6-6 6 6 6"/></svg></button>
        <?php else: ?>
            <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="btn btn-ghost btn-sm !px-2"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 6-6 6 6 6"/></svg></a>
        <?php endif; ?>
        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(is_string($element)): ?><span class="px-2 text-xs" style="color:var(--wms-text-subtle)">...</span><?php endif; ?>
            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?><span class="btn btn-primary btn-sm !min-w-[32px]"><?php echo e($page); ?></span>
                    <?php else: ?><a href="<?php echo e($url); ?>" class="btn btn-ghost btn-sm !min-w-[32px]"><?php echo e($page); ?></a><?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if($paginator->hasMorePages()): ?><a href="<?php echo e($paginator->nextPageUrl()); ?>" class="btn btn-ghost btn-sm !px-2"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 6 6 6-6 6"/></svg></a>
        <?php else: ?><button disabled class="btn btn-ghost btn-sm !px-2 opacity-40"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 6 6 6-6 6"/></svg></button><?php endif; ?>
    </div>
</nav>
<?php endif; ?>
<?php /**PATH C:\laragon\www\wms-belia\resources\views/vendor/pagination/tailwind.blade.php ENDPATH**/ ?>