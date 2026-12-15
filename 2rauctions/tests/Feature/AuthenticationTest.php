<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    // Guest tidak dapat mengakses fitur user
    public function test_guest_cannot_access_my_auctions(): void
    {
        $response = $this->get('/my-auctions');

        $response->assertRedirect(route('login'));
    }

    // User tidak dapat mengakses halaman admin
    public function test_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));
        $response->assertForbidden();
    }

    // Admin tidak dapat mengakses fitur transaksi user
    public function test_admin_cannot_access_my_auctions(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/my-auctions');

        $response->assertForbidden();
    }

    // Akun yang diblokir tidak dapat mengakses fitur user
    public function test_blocked_user_is_logged_out(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_blocked' => true,
            'blocked_at' => now(),
            'block_reason' => 'Testing blocked account',
        ]);

        $response = $this->actingAs($user)->get('/my-auctions');

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }

    // User dapat login menggunakan username
    public function test_user_can_login_with_username(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'login' => $user->username,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('auctions.index'));

        $this->assertAuthenticatedAs($user);
    }

    // Admin diarahkan ke dashboard setelah login
    public function test_admin_redirected_to_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'login' => $admin->username,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }
}
