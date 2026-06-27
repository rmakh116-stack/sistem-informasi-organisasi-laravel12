<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SeparateAdminRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure 'Super Admin' and 'Admin' roles exist (from previous steps)
        $superRole = Role::where('name', 'Super Admin')->first();
        $adminRole = Role::where('name', 'Admin')->first();

        // 2. Find the user 'admin' (who is currently Super Admin) and DOWNGRADE them to 'Admin'
        $adminUser = User::where('email', env('ADMIN_EMAIL', 'admin@example.com'))
            ->orWhere('username', 'admin')
            ->first();

        if ($adminUser && $adminRole) {
            // Remove Super Admin, assign Admin
            $adminUser->syncRoles([$adminRole]);
            $adminUser->save();
        }

        // 3. Create a NEW user 'superadmin' who will be the actual Super Admin
        $superUser = User::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'nama' => 'Super Administrator',
                'email' => 'superadmin@example.com',
                'password' => Hash::make('password'), // Consider changing or prompting
                'email_verified_at' => now(),
            ]
        );

        if ($superUser && $superRole) {
            $superUser->syncRoles([$superRole]);
            $superUser->save();
        }

        $this->command->info("User 'admin' downgraded to 'Admin' role.");
        $this->command->info("User 'superadmin' created/ensured with 'Super Admin' role. Password: password");
    }
}
