<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_deactivate_staff_from_edit_form(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->petugas()->create([
            'name' => 'Petugas Satu',
            'email' => 'petugas.satu@example.com',
        ]);

        $this->actingAs($admin)->put("/staff/{$staff->id}", [
            'name' => $staff->name,
            'email' => $staff->email,
            'is_active' => 0,
        ])->assertRedirect();

        $this->assertFalse($staff->fresh()->is_active);
    }

    public function test_admin_can_reactivate_staff_from_edit_form(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->inactive()->petugas()->create();

        $this->actingAs($admin)->put("/staff/{$staff->id}", [
            'name' => $staff->name,
            'email' => $staff->email,
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertTrue($staff->fresh()->is_active);
    }

    public function test_staff_email_is_normalized_before_unique_validation(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->petugas()->create([
            'email' => 'petugas.aktif@example.com',
        ]);

        $this->actingAs($admin)->post('/staff', [
            'name' => 'Petugas Duplikat',
            'email' => 'PETUGAS.AKTIF@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', [
            'email' => 'petugas.aktif@example.com',
            'name' => 'Petugas Duplikat',
        ]);
    }

    public function test_staff_email_is_stored_in_lowercase(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->petugas()->create();

        $this->actingAs($admin)->put("/staff/{$staff->id}", [
            'name' => $staff->name,
            'email' => 'PETUGAS.BARU@EXAMPLE.COM',
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertSame('petugas.baru@example.com', $staff->fresh()->email);
    }
}
