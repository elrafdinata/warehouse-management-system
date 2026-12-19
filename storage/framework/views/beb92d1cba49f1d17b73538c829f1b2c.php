<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Profil Saya','breadcrumbs' => [['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Profil']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Profil Saya'),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Profil']])]); ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-1">
            <div class="card !p-5">
                <div class="flex flex-col items-center text-center">
                    <span class="grid place-items-center w-20 h-20 rounded-full font-bold text-white text-2xl mb-3" style="background:linear-gradient(135deg,var(--color-brand-600),var(--color-brand-400))"><?php echo e($user->initials); ?></span>
                    <h3 class="font-bold text-base" style="font-family:'Plus Jakarta Sans',sans-serif;"><?php echo e($user->name); ?></h3>
                    <p class="text-xs" style="color:var(--wms-text-muted)"><?php echo e($user->role_label); ?></p>
                    <div class="w-full mt-4 pt-4 border-t space-y-2 text-xs" style="border-color:var(--wms-border)">
                        <div class="flex justify-between"><span style="color:var(--wms-text-muted)">Email</span><span class="text-right break-all"><?php echo e($user->email); ?></span></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-muted)">Departemen</span><span><?php echo e($user->department ?? '-'); ?></span></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-muted)">Gudang</span><span><?php echo e($user->warehouse?->name ?? '-'); ?></span></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-muted)">Login</span><span class="text-[10px]"><?php echo e($user->last_login_at?->diffForHumans() ?? '-'); ?></span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="lg:col-span-2 space-y-4">
            <form method="POST" action="<?php echo e(route('profile.update')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Informasi Profil</h3></div><div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="label">Nama Lengkap</label><input name="name" value="<?php echo e(old('name',$user->name)); ?>" class="input" required /></div>
                    <div><label class="label">Email</label><input type="email" name="email" value="<?php echo e(old('email',$user->email)); ?>" class="input" required /></div>
                    <div><label class="label">Telepon</label><input name="phone" value="<?php echo e(old('phone',$user->phone)); ?>" class="input" /></div>
                    <div><label class="label">Jabatan</label><input name="position" value="<?php echo e(old('position',$user->position)); ?>" class="input" /></div>
                </div><div class="flex justify-end p-5 pt-0"><button class="btn btn-primary btn-sm">Simpan</button></div></div>
            </form>
            <form method="POST" action="<?php echo e(route('profile.update')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Keamanan</h3><p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">Ubah kata sandi</p></div><div class="card-body space-y-4 max-w-md">
                    <div><label class="label">Kata Sandi Saat Ini</label><input type="password" name="current_password" class="input" placeholder="••••••••" /></div>
                    <div><label class="label">Kata Sandi Baru</label><input type="password" name="password" class="input" placeholder="Min. 8 karakter" /></div>
                    <div><label class="label">Konfirmasi</label><input type="password" name="password_confirmation" class="input" /></div>
                </div><div class="flex justify-end p-5 pt-0"><button class="btn btn-primary btn-sm">Perbarui Kata Sandi</button></div></div>
            </form>
        </div>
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
<?php /**PATH C:\laragon\www\wms-belia\resources\views/profile/edit.blade.php ENDPATH**/ ?>