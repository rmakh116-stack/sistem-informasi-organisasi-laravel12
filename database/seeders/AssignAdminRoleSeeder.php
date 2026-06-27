<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class AssignAdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure Admin user exists
        $user = User::where('email', env('ADMIN_EMAIL', 'admin@example.com'))
            ->orWhere('username', 'admin')
            ->first();

        if ($user) {
            // 1. Update simple FK role_id
            $superAdminRole = DB::table('roles')->where('name', 'Super Admin')->first();
            if ($superAdminRole) {
                $user->role_id = $superAdminRole->id;
                $user->save();
            }

            // 2. Update Spatie model_has_roles if table exists
            if (\Illuminate\Support\Facades\Schema::hasTable('model_has_roles')) {
                // Check if already assigned
                $exists = DB::table('model_has_roles')
                    ->where('model_type', get_class($user))
                    ->where('model_id', $user->id)
                    ->where('role_id', $superAdminRole->id ?? 1)
                    ->exists();

                if (!$exists && $superAdminRole) {
                    DB::table('model_has_roles')->insert([
                        'role_id' => $superAdminRole->id,
                        'model_type' => get_class($user),
                        'model_id' => $user->id
                    ]);
                }
            }

            // 3. Ensure permissions exist and are assigned to Super Admin
            if (
                \Illuminate\Support\Facades\Schema::hasTable('permissions') &&
                \Illuminate\Support\Facades\Schema::hasTable('role_has_permissions')
            ) {

                $perms = [
                    'manage members',
                    'create income',
                    'view reports',
                    'export reports',
                    'manage users'
                ];

                foreach ($perms as $p) {
                    $pid = DB::table('permissions')->where('name', $p)->value('id');
                    if (!$pid) {
                        $pid = DB::table('permissions')->insertGetId([
                            'name' => $p,
                            'guard_name' => 'web',
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }

                    // Assign to Super Admin
                    if ($superAdminRole) {
                        DB::table('role_has_permissions')->insertOrIgnore([
                            'permission_id' => $pid,
                            'role_id' => $superAdminRole->id
                        ]);
                    }
                }
            }
        }
    }
}
