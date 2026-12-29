<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\BeautyFlySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BeautyFlySeeder::class);
    }

    public function test_moderator_can_access_only_the_granted_server_side_permissions(): void
    {
        $moderator = User::create([
            'name' => 'Booking Moderator',
            'email' => 'moderator@example.com',
            'password' => 'a-strong-test-password',
            'role' => 'moderator',
            'is_active' => true,
            'permissions' => ['bookings'],
        ]);

        $this->actingAs($moderator)
            ->get(route('admin.bookings.index'))
            ->assertOk();

        $this->actingAs($moderator)
            ->get(route('admin.services.index'))
            ->assertForbidden();

        $this->actingAs($moderator)
            ->get(route('admin.clients.index'))
            ->assertForbidden();
    }

    public function test_inactive_admin_cannot_access_the_admin_panel(): void
    {
        $admin = User::create([
            'name' => 'Inactive Admin',
            'email' => 'inactive@example.com',
            'password' => 'a-strong-test-password',
            'role' => 'admin',
            'is_active' => false,
            'permissions' => [],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
