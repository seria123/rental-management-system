<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationRoleAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_pending_account_and_redirects_to_the_pending_page(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'New Registrant',
            'email' => 'new.registrant@example.com',
            'phone' => '1234567890',
            'account_type' => 'tenant',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => 'on',
        ]);

        $response->assertRedirect(route('role.pending'));

        $user = User::where('email', 'new.registrant@example.com')->firstOrFail();

        $this->assertSame(User::ROLE_PENDING, $user->role);
        $this->assertTrue($user->isPending());

        // Pending users cannot reach application pages, even while logged in.
        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('role.pending'));

        $this->actingAs($user)
            ->get(route('properties.index'))
            ->assertRedirect(route('role.pending'));

        $this->actingAs($user)
            ->get(route('role.pending'))
            ->assertOk()
            ->assertSee('Awaiting role assignment');
    }

    public function test_pending_user_login_lands_on_the_pending_page(): void
    {
        User::factory()->create([
            'email' => 'pending@example.com',
            'password' => 'password',
            'role' => User::ROLE_PENDING,
        ]);

        $this->post(route('login'), [
            'email' => 'pending@example.com',
            'password' => 'password',
        ])->assertRedirect('/pending-role');
    }

    public function test_admin_can_see_registered_credentials_in_the_admin_panel(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $registrant = User::factory()->create([
            'name' => 'Registered Person',
            'email' => 'registered@example.com',
            'role' => User::ROLE_PENDING,
        ]);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('registered@example.com')
            ->assertSee('Pending Approval');

        $this->actingAs($admin)
            ->get('/admin/users/'.$registrant->id)
            ->assertOk()
            ->assertSee('Registration credentials')
            ->assertSee('registered@example.com')
            ->assertSee('Pending Approval');
    }

    public function test_assigning_a_role_unlocks_the_matching_workspace_and_notifies_the_user(): void
    {
        $user = User::factory()->create([
            'email' => 'new.owner@example.com',
            'role' => User::ROLE_PENDING,
        ]);

        $user->assignRole(User::ROLE_OWNER);

        $this->assertSame(User::ROLE_OWNER, $user->fresh()->role);
        $this->assertSame('active', $user->fresh()->status);

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $user->id,
            'title' => 'Account role assigned',
        ]);

        $this->actingAs($user->fresh())
            ->get(route('owner.dashboard'))
            ->assertOk();
    }

    public function test_assigning_the_tenant_role_provisions_a_tenant_profile_so_the_portal_opens(): void
    {
        $user = User::factory()->create([
            'name' => 'Tenant Person',
            'email' => 'new.tenant@example.com',
            'role' => User::ROLE_PENDING,
        ]);

        $user->assignRole(User::ROLE_TENANT);

        $this->assertDatabaseHas('tenants', [
            'email' => 'new.tenant@example.com',
            'name' => 'Tenant Person',
        ]);

        $this->assertNotNull(Tenant::where('email', 'new.tenant@example.com')->first());

        $this->actingAs($user->fresh())
            ->get(route('portal.dashboard'))
            ->assertOk();
    }
}
