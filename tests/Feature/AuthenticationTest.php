<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Ruta temporal para comprobar el middleware de roles.
        Route::middleware(['web', 'auth', 'role:admin'])
            ->get('/_test/admin', fn () => response('OK'));
    }

    public function test_guests_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_users_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_users_cannot_login_with_invalid_credentials(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_users_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_reception_cannot_access_admin_only_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/_test/admin')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_only_routes(): void
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => User::ROLE_ADMIN,
        ])->save();

        $this->actingAs($user)
            ->get('/_test/admin')
            ->assertOk();
    }

    public function test_dentist_cannot_access_admin_only_routes(): void
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => User::ROLE_DENTIST,
        ])->save();

        $this->actingAs($user)
            ->get('/_test/admin')
            ->assertForbidden();
    }
}
