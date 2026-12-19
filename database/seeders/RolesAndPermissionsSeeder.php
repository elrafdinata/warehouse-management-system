<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $groups = config('wms.permission_groups');
        $allPermissionNames = collect($groups)->flatten()->unique()->values();

        // Buat semua permission
        foreach ($allPermissionNames as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Buat role + assign permission
        foreach (config('wms.roles') as $roleKey => $label) {
            $role = Role::firstOrCreate(['name' => $roleKey, 'guard_name' => 'web']);
            $role->label = $label;
            // simpan label ke kolom tambahan jika tersedia
            if (\Schema::hasColumn('roles', 'label')) {
                $role->save();
            }

            $perms = config("wms.role_permissions.{$roleKey}", []);
            if (in_array('*', $perms, true)) {
                $role->syncPermissions($allPermissionNames);
            } else {
                $role->syncPermissions($perms);
            }
        }
    }
}
