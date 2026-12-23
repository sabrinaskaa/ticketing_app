<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_registration_defaults_to_user_even_if_role_submitted(): void
    {
        $this->post('/register', [
            'name' => 'Pembeli',
            'email' => 'pembeli@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'pembeli@example.com', 'role' => 'user']);
    }

    public function test_user_cannot_enter_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }
}
