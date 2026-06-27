<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $role = \Spatie\Permission\Models\Role::create(['name' => 'Super Admin']);
        $user = \App\Models\User::factory()->create();
        $user->assignRole($role);

        $response = $this->actingAs($user)->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $role = \Spatie\Permission\Models\Role::create(['name' => 'Super Admin']);
        $admin = \App\Models\User::factory()->create();
        $admin->assignRole($role);

        $response = $this->actingAs($admin)->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
