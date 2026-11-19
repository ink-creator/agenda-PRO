<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_users_are_logged_out_when_accessing_protected_pages(): void
    {
        $user = User::factory()->create(['active' => false]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', 'Sua conta ainda não foi ativada pelo administrador.');
        $this->assertGuest();
    }

    public function test_regular_users_cannot_access_user_management(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get('/admin/users');

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error', 'Acesso negado. Área exclusiva do administrador.');
    }

    public function test_admin_can_view_and_toggle_user_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['active' => false]);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertOk();
        $response->assertSee($user->email);

        $response = $this->actingAs($admin)
            ->patch(route('admin.users.toggle', $user));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertTrue($user->fresh()->active);
    }

    public function test_admin_cannot_deactivate_their_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->patch(route('admin.users.toggle', $admin));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->active);
    }
}
