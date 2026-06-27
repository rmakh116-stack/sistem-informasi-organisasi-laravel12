<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset legacy FK based roles if necessary, but we focus on Spatie now.
        // We will adhere strictly to the diagram: Super Admin vs Admin.

        // 1. Create Permissions
        // Define all permissions needed based on routes and diagram functionalities
        $permissions = [
            'view dashboard',
            'manage members',     // Kelola Anggota & Kepengurusan
            'manage cash',        // Kelola Uang Kas
            'manage users',       // Kelola Pengguna (Super Admin only)
            'export reports',     // Legacy, kept for compatibility if needed
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // 2. Create Roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        // 3. Assign Permissions to Roles (Diagram Logic)

        // Super Admin: All Access
        $superAdmin->givePermissionTo(Permission::all());

        // Admin: Everything EXCEPT 'manage users'
        // Diagram: Login, Dashboard, Kelola Anggota, Kelola Uang Kas, Kepengurusan
        $adminPermissions = [
            'view dashboard',
            'manage members',
            'manage cash',
            'export reports', // Assuming export is part of managing cash/reporting
        ];
        $admin->syncPermissions($adminPermissions);

        // 4. Assign Roles to actual Users
        // Find existing Admin user (admin@example.com) and make them Super Admin
        $superUser = User::where('email', env('ADMIN_EMAIL', 'admin@example.com'))
            ->orWhere('username', 'admin')
            ->first();

        if ($superUser) {
            // Assign Spatie Role
            $superUser->assignRole($superAdmin);

            // Also update legacy role_id for safety (double binding)
            $legacyRoleId = DB::table('roles')->where('name', 'Super Admin')->value('id');
            if ($legacyRoleId) {
                $superUser->role_id = $legacyRoleId;
                $superUser->saveQuietly();
            }
        }
    }
}
