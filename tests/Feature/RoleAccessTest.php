<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_and_petugas_can_access_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/dashboard')
            ->assertOk();

        $this->actingAs(User::factory()->petugas()->create())
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_petugas_cannot_access_admin_only_pages(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)->get('/events/create')->assertForbidden();
        $this->actingAs($petugas)->get('/staff')->assertForbidden();
        $this->actingAs($petugas)->get('/reports')->assertForbidden();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
