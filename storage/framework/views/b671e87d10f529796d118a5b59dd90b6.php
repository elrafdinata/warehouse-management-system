<?php
$user = auth()->user();
$hour = now()->hour;
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
$pendingTrend = $allPendingCount > 0 ? 'perlu' : null;
?>

<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Dashboard','breadcrumbs' => [['label' => 'Dashboard']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Dashboard'),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Dashboard']])]); ?>

    
    <div class="card mb-5 overflow-hidden relative" style="border: none; background: linear-gradient(135deg, #0b1426 0%, #1a2b4a 100%);">
        <div class="absolute inset-0" style="background: radial-gradient(ellipse 50% 60% at 80% 0%, rgba(51,102,255,.4), transparent), radial-gradient(ellipse 40% 50% at 20% 100%, rgba(124,58,237,.2), transparent);"></div>
        <div class="relative p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="flex items-center gap-4">
                <span class="grid place-items-center w-14 h-14 rounded-2xl shrink-0 text-white font-bold text-lg" style="background: rgba(255,255,255,.1); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,.15);"><?php echo e($user->initials); ?></span>
                <div>
                    <p class="text-sm text-white/60"><?php echo e($greeting); ?></p>
                    <h2 class="text-2xl font-bold text-white" style="font-family:'Plus Jakarta Sans',sans-serif;"><?php echo e($user->name); ?></h2>
                    <div class="flex items-center gap-3 mt-1.5 text-xs text-white/50">
                        <span><?php echo e(now()->translatedFormat('l, d F Y')); ?></span>
                        <span>·</span>
                        <span><?php echo e(now()->format('H:i')); ?> WIB</span>
                        <span>·</span>
                        <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full" style="background: var(--color-success-400);"></span> Operasional</span>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('raw-material.create')): ?>
                <a href="<?php echo e(route('raw-materials.create')); ?>" class="btn btn-primary btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Tambah Bahan</a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('goods-receipt.create')): ?>
                <a href="<?php echo e(route('goods-receipts.create')); ?>" class="btn btn-sm text-white" style="background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15); backdrop-filter: blur(12px);">Barang Masuk</a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('purchase-request.create')): ?>
                <a href="<?php echo e(route('purchase-requests.create')); ?>" class="btn btn-sm text-white" style="background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15); backdrop-filter: blur(12px);">Buat PR</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        
        <div class="kpi-card">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs font-medium" style="color: var(--wms-text-muted);">Total Bahan Baku</p>
                    <p class="text-2xl font-bold mt-1" style="font-family:'Plus Jakarta Sans',sans-serif;"><?php echo e(number_format($totalMaterials)); ?></p>
                </div>
                <span class="grid place-items-center w-10 h-10 rounded-xl shrink-0" style="background: var(--color-brand-50); color: var(--color-brand-600);"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 3-1 4h8L15 3"/><path d="M7 7h10l-1 14H8z"/></svg></span>
            </div>
            <div class="flex items-center gap-1.5 text-xs">
                <span class="font-semibold" style="color: var(--color-success-600);">+3.2%</span>
                <span style="color: var(--wms-text-subtle);">bulan ini</span>
            </div>
        </div>
        
        <div class="kpi-card">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs font-medium" style="color: var(--wms-text-muted);">Pemasok Aktif</p>
                    <p class="text-2xl font-bold mt-1" style="font-family:'Plus Jakarta Sans',sans-serif;"><?php echo e(number_format($activeSuppliers)); ?></p>
                </div>
                <span class="grid place-items-center w-10 h-10 rounded-xl shrink-0" style="background: var(--color-success-50); color: var(--color-success-600);"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></span>
            </div>
            <div class="flex items-center gap-1.5 text-xs">
                <span class="font-semibold" style="color: var(--color-success-600);">+1.8%</span>
                <span style="color: var(--wms-text-subtle);">vs bulan lalu</span>
            </div>
        </div>
        
        <div class="kpi-card">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs font-medium" style="color: var(--wms-text-muted);">Nilai Persediaan</p>
                    <p class="text-2xl font-bold mt-1" style="font-family:'Plus Jakarta Sans',sans-serif;"><?php if(\App\Helpers\WmsHelper::canSeeValues()): ?> Rp <?php echo e(number_format($inventoryValue/1000000,1)); ?>jt <?php else: ?> — <?php endif; ?></p>
                </div>
                <span class="grid place-items-center w-10 h-10 rounded-xl shrink-0" style="background: #f3eeff; color: var(--color-violet-600);"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg></span>
            </div>
            <div class="flex items-center gap-1.5 text-xs">
                <span class="font-semibold" style="color: var(--color-success-600);">+5.1%</span>
                <span style="color: var(--wms-text-subtle);">vs bulan lalu</span>
            </div>
        </div>
        
        <div class="kpi-card">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs font-medium" style="color: var(--wms-text-muted);">Menunggu Persetujuan</p>
                    <p class="text-2xl font-bold mt-1" style="font-family:'Plus Jakarta Sans',sans-serif; <?php echo e($allPendingCount > 0 ? 'color: var(--color-warning-600);' : ''); ?>"><?php echo e(number_format($allPendingCount)); ?></p>
                </div>
                <span class="grid place-items-center w-10 h-10 rounded-xl shrink-0" style="background: var(--color-warning-50); color: var(--color-warning-600);"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="10"/></svg></span>
            </div>
            <a href="<?php echo e(route('approvals.index')); ?>" class="text-xs font-semibold" style="color: var(--color-brand-600);">Lihat detail →</a>
        </div>
    </div>

    
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-5">
        <div class="xl:col-span-2 card">
            <div class="card-header flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-sm">Pergerakan Barang</h3>
                    <p class="text-xs mt-0.5" style="color: var(--wms-text-muted);">14 hari terakhir</p>
                </div>
                <div class="flex items-center gap-3 text-[11px]">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-sm" style="background: var(--color-brand-500);"></span> Masuk</span>
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-sm" style="background: var(--color-warning-500);"></span> Keluar</span>
                </div>
            </div>
            <div class="p-4">
                <div id="movementChart" style="min-height: 260px;"></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="font-semibold text-sm">Kesehatan Stok</h3>
                <p class="text-xs mt-0.5" style="color: var(--wms-text-muted);">Distribusi material</p>
            </div>
            <div class="p-4">
                <div id="stockHealthChart" style="min-height: 180px;"></div>
                <div class="space-y-2 mt-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full" style="background:#10b981;"></span> Aman</span>
                        <span class="font-semibold"><?php echo e($stockAman); ?></span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full" style="background:#f59e0b;"></span> Menipis</span>
                        <span class="font-semibold"><?php echo e($stockMenipis); ?></span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full" style="background:#f04438;"></span> Habis</span>
                        <span class="font-semibold"><?php echo e($stockHabis); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-5">
        <div class="xl:col-span-2 card">
            <div class="card-header flex items-center justify-between">
                <h3 class="font-semibold text-sm">Antrian Persetujuan</h3>
                <a href="<?php echo e(route('approvals.index')); ?>" class="text-xs font-semibold" style="color: var(--color-brand-600);">Lihat semua →</a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $pendingApprovals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $pColor = $approval->priority_badge['color']; $pLabel = $approval->priority_badge['label']; ?>
                <div class="flex items-center gap-3 px-5 py-3 border-t" style="border-color: var(--wms-border);">
                    <span class="grid place-items-center w-9 h-9 rounded-lg shrink-0" style="background: var(--color-warning-50); color: var(--color-warning-600);"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg></span>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-medium truncate"><?php echo e($approval->title); ?></p>
                        <p class="text-[11px]" style="color: var(--wms-text-subtle);"><?php echo e($approval->requestedBy?->name); ?> · <?php echo e($approval->created_at->diffForHumans()); ?></p>
                    </div>
                    <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['color' => $pColor]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pColor)]); ?><?php echo e($pLabel); ?> <?php echo $__env->renderComponent(); ?>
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
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-8 text-center">
                    <p class="text-sm" style="color: var(--wms-text-muted);">Tidak ada persetujuan tertunda</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h3 class="font-semibold text-sm">Peringatan Stok</h3>
                <?php $alertCount = $lowStock->count() + $outOfStock->count(); ?>
                <span class="badge badge-danger"><?php echo e($alertCount); ?></span>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $outOfStock->concat($lowStock)->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $isOut = $m->total_stock <= 0; ?>
                <div class="flex items-center gap-3 px-5 py-2.5 border-t" style="border-color: var(--wms-border);">
                    <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background: <?php echo e($isOut ? 'var(--color-danger-500)' : 'var(--color-warning-500)'); ?>;"></span>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-medium truncate"><?php echo e($m->name); ?></p>
                        <p class="text-[11px]" style="color: var(--wms-text-subtle);"><?php echo e($m->code); ?></p>
                    </div>
                    <span class="text-[13px] font-semibold" style="color: <?php echo e($isOut ? 'var(--color-danger-600)' : 'var(--color-warning-600)'); ?>;"><?php echo e(number_format($m->total_stock, 0)); ?> <?php echo e($m->unit?->code); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-8 text-center">
                    <p class="text-sm" style="color: var(--wms-text-muted);">Semua stok aman</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="xl:col-span-2 card">
            <div class="card-header flex items-center justify-between">
                <h3 class="font-semibold text-sm">Aktivitas Terbaru</h3>
                <a href="<?php echo e(route('activity-logs.index')); ?>" class="text-xs font-semibold" style="color: var(--color-brand-600);">Lihat semua</a>
            </div>
            <div class="p-4 space-y-1">
                <?php $__empty_1 = true; $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                    $actColor = $log->action_badge['color'];
                    $cKey = $actColor === 'neutral' ? 'brand' : $actColor;
                    ?>
                    <div class="flex items-start gap-3 py-2">
                        <span class="w-2 h-2 rounded-full mt-1.5 shrink-0" style="background: var(--color-<?php echo e($cKey); ?>-500);"></span>
                        <div class="flex-1 min-w-0">
                            <p class="text-[13px]"><?php echo e($log->description); ?></p>
                            <p class="text-[11px]" style="color: var(--wms-text-subtle);"><?php echo e($log->created_at->diffForHumans()); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm py-4 text-center" style="color: var(--wms-text-muted);">Belum ada aktivitas</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="space-y-4">
            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Transaksi Hari Ini</h3></div>
                <div class="p-4 space-y-3">
                    <div class="flex items-center justify-between p-3 rounded-lg" style="background: var(--wms-surface-2);">
                        <span class="text-[13px]">Penerimaan</span>
                        <span class="font-bold text-base"><?php echo e($grToday); ?></span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-lg" style="background: var(--wms-surface-2);">
                        <span class="text-[13px]">Pengeluaran</span>
                        <span class="font-bold text-base"><?php echo e($giToday); ?></span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-lg" style="background: var(--wms-surface-2);">
                        <span class="text-[13px]">Permintaan Pembelian</span>
                        <span class="font-bold text-base"><?php echo e($prToday); ?></span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="font-semibold text-sm">Pemasok Teratas</h3></div>
                <div class="p-4 space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $topSuppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center gap-3">
                            <span class="grid place-items-center w-7 h-7 rounded-lg shrink-0 text-[11px] font-bold text-white" style="background: var(--color-brand-600);"><?php echo e($loop->index + 1); ?></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-[13px] font-medium truncate"><?php echo e($s->name); ?></p>
                                <p class="text-[11px]" style="color: var(--wms-text-subtle);"><?php echo e($s->purchase_orders_count); ?> PO</p>
                            </div>
                            <span class="text-[11px]" style="color: var(--color-warning-600);"><?php echo e($s->rating_stars); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-center py-3" style="color: var(--wms-text-muted);">Belum ada data</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    <script>
        var isDark = document.documentElement.classList.contains('dark');
        var gridColor = isDark ? '#1e293b' : '#e4e8ef';
        var labelColor = isDark ? '#8b94a5' : '#5a6478';

        new ApexCharts(document.querySelector('#movementChart'), {
            chart: { type: 'bar', height: 260, toolbar: { show: false }, fontFamily: 'Inter, sans-serif', background: 'transparent', stacked: false },
            series: [
                { name: 'Masuk', data: <?php echo json_encode($chartIn, 15, 512) ?>, color: '#3366ff' },
                { name: 'Keluar', data: <?php echo json_encode($chartOut, 15, 512) ?>, color: '#ff910a' }
            ],
            xaxis: { categories: <?php echo json_encode($chartLabels, 15, 512) ?>, labels: { style: { colors: labelColor, fontSize: '11px' } }, axisBorder: { show: false }, axisTicks: { show: false } },
            yaxis: { labels: { style: { colors: labelColor } } },
            grid: { borderColor: gridColor, strokeDashArray: 4, padding: { top: -10, bottom: -10 } },
            plotOptions: { bar: { borderRadius: 4, columnWidth: '45%' } },
            dataLabels: { enabled: false },
            legend: { show: false },
            tooltip: { theme: isDark ? 'dark' : 'light' }
        }).render();

        new ApexCharts(document.querySelector('#stockHealthChart'), {
            chart: { type: 'donut', height: 180, fontFamily: 'Inter, sans-serif', background: 'transparent' },
            series: [<?php echo json_encode($stockAman, 15, 512) ?>, <?php echo json_encode($stockMenipis, 15, 512) ?>, <?php echo json_encode($stockHabis, 15, 512) ?>],
            labels: ['Aman', 'Menipis', 'Habis'],
            colors: ['#10b981', '#ff910a', '#f04438'],
            legend: { show: false },
            dataLabels: { enabled: false },
            plotOptions: { pie: { donut: { size: '72%', labels: { show: true, value: { show: true, color: labelColor }, total: { show: true, color: labelColor, fontSize: '18px', fontWeight: 700, fontFamily: 'Plus Jakarta Sans' } } } } },
            stroke: { width: 0 },
            tooltip: { theme: isDark ? 'dark' : 'light' }
        }).render();
    </script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH C:\laragon\www\wms-belia\resources\views/dashboard.blade.php ENDPATH**/ ?>