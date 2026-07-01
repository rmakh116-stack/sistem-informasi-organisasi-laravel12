<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD', 'password');
        //dd
        User::updateOrCreate(
            ['email' => $email], // kunci unik untuk mencegah duplikat
            [
                'nama' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}