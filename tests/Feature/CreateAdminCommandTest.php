<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_command_creates_an_admin(): void
    {
        $this->artisan('admin:create', [
            '--name' => 'Admin Satu',
            '--email' => 'admin@satu.test',
            '--password' => 'password123',
        ])->assertSuccessful();

        $user = User::query()->where('email', 'admin@satu.test')->firstOrFail();

        $this->assertSame(UserRole::Admin, $user->role);
        $this->assertTrue($user->is_active);
    }
}
