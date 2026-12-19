<footer class="px-4 sm:px-6 lg:px-8 py-4 mt-6 border-t" style="border-color: var(--wms-border);">
    <div class="max-w-[1400px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs" style="color: var(--wms-text-subtle);">
        <p>© <?php echo e(date('Y')); ?> <?php echo e(config('wms.company.name')); ?></p>
        <div class="flex items-center gap-4">
            <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full" style="background: var(--color-success-500);"></span> Operasional</span>
            <span>v<?php echo e(config('wms.version')); ?></span>
        </div>
    </div>
</footer>
<?php /**PATH C:\laragon\www\wms-belia\resources\views/partials/footer.blade.php ENDPATH**/ ?>