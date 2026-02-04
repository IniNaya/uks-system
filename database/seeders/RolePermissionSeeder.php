<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view students',
            'manage students',
            'view visits',
            'manage visits',
            'view rules',
            'manage rules',
            'view medicines',
            'manage medicines',
            'view users',
            'manage users',
            'view roles',
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $guru = Role::firstOrCreate(['name' => 'guru']);
        $kepsek = Role::firstOrCreate(['name' => 'kepala_sekolah']);

        // Assign all permissions to admin
        $admin->syncPermissions(Permission::all());

        // Assign permissions to guru
        $guru->syncPermissions([
            'view students',
            'view visits',
            'manage visits',
            'view rules',
            'view medicines',
            'manage medicines',
        ]);

        // Assign permissions to kepala_sekolah
        $kepsek->syncPermissions([
            'view students',
            'view visits',
            'view rules',
            'view medicines',
            'view users',
        ]);

        // Create default admin user if not exists
        $adminUser = User::where('email', 'admin@example.com')->first();
        if (!$adminUser) {
            $adminUser = User::create([
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
            ]);
        }
        $adminUser->assignRole('admin');

        // Create default guru user if not exists
        $guruUser = User::where('email', 'guru@example.com')->first();
        if (!$guruUser) {
            $guruUser = User::create([
                'name' => 'Guru UKS',
                'email' => 'guru@example.com',
                'password' => Hash::make('password'),
            ]);
        }
        $guruUser->assignRole('guru');

        // Create default kepala_sekolah user if not exists
        $kepsekUser = User::where('email', 'kepsek@example.com')->first();
        if (!$kepsekUser) {
            $kepsekUser = User::create([
                'name' => 'Kepala Sekolah',
                'email' => 'kepsek@example.com',
                'password' => Hash::make('password'),
            ]);
        }
        $kepsekUser->assignRole('kepala_sekolah');
    }
}
