<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $wh = Warehouse::where('code', 'GDG-RAW')->first();

        $accounts = [
            ['name' => 'Administrator Sistem', 'username' => 'admin', 'email' => 'admin@belia.co.id', 'role' => 'administrator', 'position' => 'Administrator', 'department' => 'IT'],
            ['name' => 'Dr. Hartono Wijaya', 'username' => 'direktur', 'email' => 'direktur@belia.co.id', 'role' => 'direktur', 'position' => 'Direktur Operasional', 'department' => 'Direksi'],
            ['name' => 'Budi Santoso', 'username' => 'manager', 'email' => 'manager@belia.co.id', 'role' => 'manager', 'position' => 'Manager Gudang', 'department' => 'Warehouse'],
            ['name' => 'Siti Aminah', 'username' => 'supervisor', 'email' => 'supervisor@belia.co.id', 'role' => 'supervisor', 'position' => 'Supervisor Gudang', 'department' => 'Warehouse'],
            ['name' => 'Agus Setiawan', 'username' => 'admin_gudang', 'email' => 'admingudang@belia.co.id', 'role' => 'admin_warehouse', 'position' => 'Admin Gudang', 'department' => 'Warehouse'],
            ['name' => 'Rudi Hartono', 'username' => 'operator', 'email' => 'operator@belia.co.id', 'role' => 'operator', 'position' => 'Operator Gudang', 'department' => 'Warehouse'],
            ['name' => 'Maya Putri', 'username' => 'purchasing', 'email' => 'purchasing@belia.co.id', 'role' => 'purchasing', 'position' => 'Staff Purchasing', 'department' => 'Procurement'],
            ['name' => 'Lina Marlina', 'username' => 'qc', 'email' => 'qc@belia.co.id', 'role' => 'qc', 'position' => 'QC Inspector', 'department' => 'Quality'],
            ['name' => 'Joko Susilo', 'username' => 'auditor', 'email' => 'auditor@belia.co.id', 'role' => 'auditor', 'position' => 'Internal Auditor', 'department' => 'Audit'],
        ];

        foreach ($accounts as $a) {
            $user = User::firstOrCreate(
                ['username' => $a['username']],
                [
                    'name' => $a['name'],
                    'email' => $a['email'],
                    'phone' => '08' . rand(1000000000, 9999999999),
                    'position' => $a['position'],
                    'department' => $a['department'],
                    'warehouse_id' => $wh?->id,
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]
            );
            $user->assignRole($a['role']);
        }
    }
}
