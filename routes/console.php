<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('app:admin-reset {--email=} {--password=}', function () {
    $email = $this->option('email') ?: env('ADMIN_EMAIL', 'admin@example.com');
    $password = $this->option('password') ?: env('ADMIN_PASSWORD', 'password');

    /** @var \App\Models\User $userModel */
    $userModel = app(\App\Models\User::class);

    $user = $userModel::updateOrCreate(
        ['email' => $email],
        [
            'name' => 'Admin',
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ]
    );

    $this->info('Admin account is ready.');
    $this->table(['Field','Value'], [
        ['Email', $user->email],
        ['Password', '(hidden)'],
    ]);
})->purpose('Create or reset the admin user credentials.');

