<x-layouts.app :title="'Profil Saya'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Profil']]">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-1">
            <div class="card !p-5">
                <div class="flex flex-col items-center text-center">
                    <span class="grid place-items-center w-20 h-20 rounded-full font-bold text-white text-2xl mb-3" style="background:linear-gradient(135deg,var(--color-brand-600),var(--color-brand-400))">{{ $user->initials }}</span>
                    <h3 class="font-bold text-base" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $user->name }}</h3>
                    <p class="text-xs" style="color:var(--wms-text-muted)">{{ $user->role_label }}</p>
                    <div class="w-full mt-4 pt-4 border-t space-y-2 text-xs" style="border-color:var(--wms-border)">
                        <div class="flex justify-between"><span style="color:var(--wms-text-muted)">Email</span><span class="text-right break-all">{{ $user->email }}</span></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-muted)">Departemen</span><span>{{ $user->department ?? '-' }}</span></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-muted)">Gudang</span><span>{{ $user->warehouse?->name ?? '-' }}</span></div>
                        <div class="flex justify-between"><span style="color:var(--wms-text-muted)">Login</span><span class="text-[10px]">{{ $user->last_login_at?->diffForHumans() ?? '-' }}</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="lg:col-span-2 space-y-4">
            <form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
                <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Informasi Profil</h3></div><div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="label">Nama Lengkap</label><input name="name" value="{{ old('name',$user->name) }}" class="input" required /></div>
                    <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email',$user->email) }}" class="input" required /></div>
                    <div><label class="label">Telepon</label><input name="phone" value="{{ old('phone',$user->phone) }}" class="input" /></div>
                    <div><label class="label">Jabatan</label><input name="position" value="{{ old('position',$user->position) }}" class="input" /></div>
                </div><div class="flex justify-end p-5 pt-0"><button class="btn btn-primary btn-sm">Simpan</button></div></div>
            </form>
            <form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
                <div class="card"><div class="card-header"><h3 class="font-semibold text-sm">Keamanan</h3><p class="text-xs mt-0.5" style="color:var(--wms-text-muted)">Ubah kata sandi</p></div><div class="card-body space-y-4 max-w-md">
                    <div><label class="label">Kata Sandi Saat Ini</label><input type="password" name="current_password" class="input" placeholder="••••••••" /></div>
                    <div><label class="label">Kata Sandi Baru</label><input type="password" name="password" class="input" placeholder="Min. 8 karakter" /></div>
                    <div><label class="label">Konfirmasi</label><input type="password" name="password_confirmation" class="input" /></div>
                </div><div class="flex justify-end p-5 pt-0"><button class="btn btn-primary btn-sm">Perbarui Kata Sandi</button></div></div>
            </form>
        </div>
    </div>
</x-layouts.app>
