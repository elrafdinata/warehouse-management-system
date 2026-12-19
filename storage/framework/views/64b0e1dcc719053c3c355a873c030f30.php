<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · WMS Belia</title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/app.css')); ?>">
    <script src="<?php echo e(asset('assets/app.js')); ?>" defer></script>
</head>
<body>
    <script>
        (function(){
            var t = localStorage.getItem('wms_theme') || 'light';
            if (t === 'dark' || (t === 'system' && matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <div class="min-h-screen flex">
        
        <div class="hidden lg:flex lg:w-[52%] relative overflow-hidden flex-col justify-between p-12 xl:p-16 text-white" style="background: #0b1426;">
            
            <div class="absolute inset-0" style="background:
                radial-gradient(ellipse 60% 50% at 20% 20%, rgba(51,102,255,.45), transparent),
                radial-gradient(ellipse 50% 40% at 80% 30%, rgba(124,58,237,.3), transparent),
                radial-gradient(ellipse 40% 60% at 50% 80%, rgba(6,182,212,.2), transparent);
            "></div>
            
            <div class="absolute inset-0 opacity-[.04]" style="background-image: linear-gradient(rgba(255,255,255,.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.5) 1px, transparent 1px); background-size: 48px 48px;"></div>

            
            <div class="relative z-10 flex items-center gap-3">
                <div class="grid place-items-center w-11 h-11 rounded-xl" style="background: rgba(255,255,255,.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,.1);">
                    <span class="font-bold text-xl" style="font-family: 'Plus Jakarta Sans', sans-serif;">B</span>
                </div>
                <div>
                    <p class="font-bold text-lg" style="font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing:-.02em;">WMS Belia</p>
                    <p class="text-xs text-white/50">Enterprise Warehouse Management</p>
                </div>
            </div>

            
            <div class="relative z-10 max-w-md">
                <h1 class="text-4xl xl:text-5xl font-bold leading-[1.15] mb-5" style="font-family:'Plus Jakarta Sans',sans-serif; letter-spacing:-.03em;">
                    Pusat Kendali<br>Gudang Modern.
                </h1>
                <p class="text-white/60 text-base leading-relaxed">
                    Kelola bahan baku, penerimaan, pengeluaran, dan persetujuan bertingkat dalam satu sistem operasional yang dirancang untuk manufaktur kosmetik.
                </p>

                <div class="mt-10 flex gap-8">
                    <div>
                        <p class="text-3xl font-bold">9</p>
                        <p class="text-xs text-white/40 mt-1">Peran Akses</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold">42</p>
                        <p class="text-xs text-white/40 mt-1">Hak Akses</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold">100%</p>
                        <p class="text-xs text-white/40 mt-1">Bahasa Indonesia</p>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs text-white/30">© <?php echo e(date('Y')); ?> PT Belia Global Kosmedika</p>
        </div>

        
        <div class="flex-1 flex items-center justify-center p-6 sm:p-12" style="background: var(--wms-bg);">
            <div class="w-full max-w-[380px]">
                <div class="lg:hidden mb-8 flex items-center gap-3">
                    <div class="grid place-items-center w-10 h-10 rounded-lg" style="background: var(--color-brand-600);">
                        <span class="font-bold text-white">B</span>
                    </div>
                    <p class="font-bold text-lg" style="font-family:'Plus Jakarta Sans',sans-serif;">WMS Belia</p>
                </div>

                <h2 class="text-2xl font-bold mb-1.5" style="font-family:'Plus Jakarta Sans',sans-serif; letter-spacing:-.03em;">Masuk ke akun Anda</h2>
                <p class="text-sm mb-8" style="color: var(--wms-text-muted);">Selamat datang kembali. Silakan masuk untuk melanjutkan.</p>

                <?php if($errors->any()): ?>
                    <div class="mb-5 p-3 rounded-lg flex items-start gap-3" style="background: var(--color-danger-50); border: 1px solid var(--color-danger-200);">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0 mt-0.5" style="color: var(--color-danger-600);"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                        <p class="text-sm" style="color: var(--color-danger-700);"><?php echo e($errors->first()); ?></p>
                    </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="mb-5 p-3 rounded-lg flex items-start gap-3" style="background: var(--color-success-50); border: 1px solid var(--color-success-200);">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0 mt-0.5" style="color: var(--color-success-600);"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                        <p class="text-sm" style="color: var(--color-success-700);"><?php echo e(session('success')); ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login.post')); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="label" for="login">Nama Pengguna atau Email</label>
                        <input id="login" type="text" name="login" value="<?php echo e(old('login')); ?>" required autofocus class="input" placeholder="admin" />
                    </div>

                    <div>
                        <label class="label" for="password">Kata Sandi</label>
                        <input id="password" type="password" name="password" required class="input" placeholder="password" />
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer select-none mt-2">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded" style="accent-color: var(--color-brand-600);" />
                        <span class="text-sm" style="color: var(--wms-text-muted);">Ingat saya</span>
                    </label>

                    <button type="submit" class="btn btn-primary btn-lg w-full" style="margin-top: .5rem;">
                        Masuk
                    </button>
                </form>

                
                <div class="mt-8 p-4 rounded-xl border" style="background: var(--wms-surface); border-color: var(--wms-border);">
                    <p class="text-xs font-semibold mb-3 flex items-center gap-1.5" style="color: var(--wms-text-muted);">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                        Akun Demo
                    </p>
                    <div class="grid grid-cols-3 gap-2 text-[11px]">
                        <div class="flex justify-between"><span style="color:var(--wms-text-subtle)">Admin</span><code style="color:var(--color-brand-600)">admin</code></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-subtle)">Mgr</span><code style="color:var(--color-brand-600)">manager</code></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-subtle)">Supv</span><code style="color:var(--color-brand-600)">supervisor</code></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-subtle)">Purch</span><code style="color:var(--color-brand-600)">purchasing</code></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-subtle)">QC</span><code style="color:var(--color-brand-600)">qc</code></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-subtle)">Op</span><code style="color:var(--color-brand-600)">operator</code></div>
                    </div>
                    <p class="text-[11px] mt-2.5 pt-2.5 border-t" style="color: var(--wms-text-subtle); border-color: var(--wms-border);">Password semua akun: <code style="color:var(--color-brand-600); font-weight:600;">password</code></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\wms-belia\resources\views/auth/login.blade.php ENDPATH**/ ?>