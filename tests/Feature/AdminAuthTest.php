<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_dashboard_to_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Login Admin');
    }

    public function test_login_requires_valid_email_and_password(): void
    {
        $response = $this->post(route('login.submit'), [
            'email' => 'not-an-email',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'admin@gioigroup.com',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'admin@gioigroup.com',
            'password' => 'wrongpass',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertFalse(session()->has('admin_user'));
    }

    public function test_admin_can_login_access_dashboard_and_logout(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@gioigroup.com',
            'password' => Hash::make('secret123'),
        ]);

        $loginResponse = $this->post(route('login.submit'), [
            'email' => 'admin@gioigroup.com',
            'password' => 'secret123',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertEquals($user->id, session('admin_user.id'));

        $dashboardResponse = $this->get(route('admin.dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Dashboard Administrator');

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertFalse(session()->has('admin_user'));

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
