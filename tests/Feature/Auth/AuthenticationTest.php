<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = $this->createUser(UserRole::CANDIDATE, 'candidate@example.com');

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('profils.candidate'));
    }

    public function test_admins_are_redirected_to_the_admin_dashboard_after_login(): void
    {
        $admin = $this->createUser(UserRole::ADMIN, 'admin@example.com');

        $response = $this->postJson('/api/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('redirect', '/admin/dashboard');
    }

    public function test_admins_are_redirected_to_the_admin_dashboard_from_the_login_screen(): void
    {
        $admin = $this->createUser(UserRole::ADMIN, 'admin@example.com');

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = $this->createUser(UserRole::CANDIDATE, 'candidate@example.com');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = $this->createUser(UserRole::CANDIDATE, 'candidate@example.com');

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    private function createUser(UserRole $role, string $email): User
    {
        return User::create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
