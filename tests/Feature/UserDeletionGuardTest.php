<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDeletionGuardTest extends TestCase
{
    use RefreshDatabase;

    public function test_you_cannot_delete_your_own_account(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 'active']);

        $this->actingAs($admin);

        $this->assertTrue($admin->isProtectedFromDeletion());
    }

    public function test_last_active_admin_is_protected(): void
    {
        $adminA = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 'active']);
        $adminB = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 'active']);

        $this->actingAs($adminA);

        // Two active admins -> B is deletable.
        $this->assertFalse($adminB->isProtectedFromDeletion());

        // Remove A from the active admin pool -> B becomes the last admin.
        $adminA->update(['status' => 'inactive']);

        $this->assertTrue($adminB->fresh()->isProtectedFromDeletion());
    }

    public function test_developer_counts_toward_the_last_admin_guard(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 'active']);
        $dev = User::factory()->create(['role' => User::ROLE_DEVELOPER, 'status' => 'active']);

        $this->actingAs($admin);

        // Admin + developer = two panel users -> developer is deletable.
        $this->assertFalse($dev->isProtectedFromDeletion());

        // Only the developer remains active -> protected.
        $admin->update(['status' => 'inactive']);

        $this->assertTrue($dev->fresh()->isProtectedFromDeletion());
    }

    public function test_regular_user_is_deletable(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 'active']);
        $tenant = User::factory()->create(['role' => User::ROLE_TENANT, 'status' => 'active']);

        $this->actingAs($admin);

        $this->assertFalse($tenant->isProtectedFromDeletion());
    }
}