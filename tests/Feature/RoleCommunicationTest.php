<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Announcement;
use App\Models\Lease;
use App\Models\MoveOutRequest;
use App\Models\Property;
use App\Models\PropertyOwner;
use App\Models\SupportTicket;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleCommunicationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a property, unit, tenant, active lease, and matching tenant login.
     *
     * @return array{0: Tenant, 1: User, 2: Unit, 3: Property}
     */
    private function activeTenancy(string $email, string $name, string $unitNumber): array
    {
        $propertyOwner = PropertyOwner::create([
            'name' => 'Owner '.$name,
            'status' => 'active',
        ]);

        $property = Property::create([
            'property_owner_id' => $propertyOwner->id,
            'name' => 'Property '.$name,
            'property_type' => 'apartment',
            'address' => '1 Test Street',
            'city' => 'Nairobi',
            'status' => 'active',
        ]);

        $unit = Unit::create([
            'property_id' => $property->id,
            'unit_number' => $unitNumber,
            'unit_type' => '1 Bedroom',
            'monthly_rent' => 20000,
            'deposit_amount' => 40000,
            'status' => 'occupied',
        ]);

        $tenant = Tenant::create([
            'name' => $name,
            'email' => $email,
            'status' => 'active',
            'unit_id' => $unit->id,
        ]);

        Lease::create([
            'tenant_id' => $tenant->id,
            'unit_id' => $unit->id,
            'start_date' => now()->subMonths(6)->toDateString(),
            'end_date' => now()->addMonths(6)->toDateString(),
            'monthly_rent' => 20000,
            'deposit_amount' => 40000,
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'email' => $email,
            'role' => User::ROLE_TENANT,
        ]);

        return [$tenant, $user, $unit, $property];
    }

    private function staff(string $role, ?string $email = null): User
    {
        return User::factory()->create([
            'email' => $email ?? $role.'@example.com',
            'role' => $role,
        ]);
    }

    public function test_tenants_only_see_their_own_move_out_requests(): void
    {
        [$tenantA, $userA, $unitA] = $this->activeTenancy('tenant-a@example.com', 'Tenant A', 'A-101');
        [$tenantB, , $unitB] = $this->activeTenancy('tenant-b@example.com', 'Tenant B', 'B-202');

        MoveOutRequest::create([
            'tenant_id' => $tenantA->id,
            'unit_id' => $unitA->id,
            'lease_id' => $tenantA->leases()->first()->id,
            'requested_move_out_date' => now()->addDays(10)->toDateString(),
            'reason' => 'Relocating',
            'status' => 'pending',
            'deposit_amount' => 40000,
        ]);

        MoveOutRequest::create([
            'tenant_id' => $tenantB->id,
            'unit_id' => $unitB->id,
            'lease_id' => $tenantB->leases()->first()->id,
            'requested_move_out_date' => now()->addDays(12)->toDateString(),
            'reason' => 'Buying a home',
            'status' => 'pending',
            'deposit_amount' => 40000,
        ]);

        $this->actingAs($userA)
            ->get(route('move-out-requests.index'))
            ->assertOk()
            ->assertSee('A-101')
            ->assertDontSee('B-202');

        $this->actingAs($userA)
            ->get(route('move-out-requests.index'))
            ->assertSee('Relocating')
            ->assertDontSee('Buying a home');
    }

    public function test_owner_can_create_move_out_on_behalf_and_tenant_cannot_create_for_another_tenancy(): void
    {
        [$tenantA, $userA, $unitA] = $this->activeTenancy('tenant-a@example.com', 'Tenant A', 'A-101');
        [, $userB] = $this->activeTenancy('tenant-b@example.com', 'Tenant B', 'B-202');

        $owner = $this->staff(User::ROLE_OWNER);

        $this->actingAs($owner)
            ->post(route('tenants.move-out.store', $tenantA), [
                'requested_move_out_date' => now()->addDays(14)->toDateString(),
                'reason' => 'Owner assisted request',
            ])
            ->assertRedirect(route('move-out-requests.index'));

        $this->assertDatabaseHas('move_out_requests', [
            'tenant_id' => $tenantA->id,
            'unit_id' => $unitA->id,
            'status' => 'pending',
        ]);

        $this->actingAs($owner)
            ->get(route('move-out-requests.index'))
            ->assertOk()
            ->assertSee('Tenant A');

        // Tenant B must not be able to file a request against Tenant A.
        $this->actingAs($userB)
            ->post(route('tenants.move-out.store', $tenantA), [
                'requested_move_out_date' => now()->addDays(20)->toDateString(),
            ])
            ->assertForbidden();

        // Tenant A may still create their own request through the same endpoint, but
        // one is already pending, so the controller rejects it without a 403.
        $this->actingAs($userA)
            ->post(route('tenants.move-out.store', $tenantA), [
                'requested_move_out_date' => now()->addDays(20)->toDateString(),
            ])
            ->assertSessionHasErrors('error');
    }

    public function test_only_admin_and_owner_can_publish_announcements_and_tenants_see_them(): void
    {
        [$tenantA, $userA] = $this->activeTenancy('tenant-a@example.com', 'Tenant A', 'A-101');
        [, $userB] = $this->activeTenancy('tenant-b@example.com', 'Tenant B', 'B-202');
        $owner = $this->staff(User::ROLE_OWNER);
        $manager = $this->staff(User::ROLE_PROPERTY_MANAGER);
        $admin = $this->staff(User::ROLE_ADMIN);

        $payload = [
            'title' => 'Water shutdown',
            'content' => 'Water will be off on Saturday.',
            'type' => 'utility',
            'target_type' => 'tenant',
            'tenant_id' => $tenantA->id,
        ];

        $this->actingAs($manager)->post(route('announcements.store'), $payload)->assertForbidden();
        $this->actingAs($admin)->post(route('announcements.store'), $payload)->assertRedirect(route('announcements.index'));
        $this->actingAs($owner)->post(route('announcements.store'), array_merge($payload, [
            'title' => 'Owner notice',
        ]))->assertRedirect(route('announcements.index'));

        $this->assertDatabaseHas('announcements', ['title' => 'Water shutdown']);
        $this->assertDatabaseHas('announcements', ['title' => 'Owner notice']);

        $this->actingAs($userA)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Water shutdown')
            ->assertSee('Owner notice');

        $this->actingAs($userB)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertDontSee('Water shutdown');
    }

    public function test_admin_and_owner_can_send_notifications_and_tenant_visibility_is_scoped(): void
    {
        [$tenantA, $userA] = $this->activeTenancy('tenant-a@example.com', 'Tenant A', 'A-101');
        [, $userB] = $this->activeTenancy('tenant-b@example.com', 'Tenant B', 'B-202');
        $owner = $this->staff(User::ROLE_OWNER);

        $payload = [
            'title' => 'Rent reminder',
            'message' => 'Rent is due on the 5th.',
            'type' => 'rent_due',
            'channel' => 'in_app',
            'tenant_id' => $tenantA->id,
        ];

        $this->actingAs($userA)->post(route('notifications.store'), $payload)->assertForbidden();
        $this->actingAs($owner)->post(route('notifications.store'), $payload)->assertRedirect(route('notifications.index'));

        $this->assertDatabaseHas('app_notifications', [
            'tenant_id' => $tenantA->id,
            'title' => 'Rent reminder',
        ]);

        // A notification addressed to a user must not leak to tenants just because
        // its tenant_id is null.
        AppNotification::create([
            'user_id' => $owner->id,
            'title' => 'Private owner alert',
            'message' => 'Owner only.',
            'type' => 'general',
            'channel' => 'in_app',
        ]);

        $this->actingAs($userA)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Rent reminder')
            ->assertDontSee('Private owner alert');

        $this->actingAs($userB)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertDontSee('Rent reminder');
    }

    public function test_support_ticket_is_an_end_to_end_conversation_between_tenant_and_owner(): void
    {
        [$tenant, $tenantUser] = $this->activeTenancy('tenant-a@example.com', 'Tenant A', 'A-101');
        $owner = $this->staff(User::ROLE_OWNER);

        $this->actingAs($tenantUser)
            ->post(route('support.store'), [
                'subject' => 'Payment not reflected',
                'category' => 'payments',
                'priority' => 'high',
                'description' => 'My M-Pesa payment is missing.',
            ])
            ->assertRedirect(route('support.index'));

        $ticket = SupportTicket::firstOrFail();

        $this->assertSame('payments', $ticket->category);
        $this->assertSame($tenantUser->id, $ticket->user_id);

        // Owner posts an internal note first, then a tenant-visible reply.
        $this->actingAs($owner)
            ->post(route('support.replies.store', $ticket), [
                'message' => 'Internal: verify the M-Pesa callback.',
                'is_internal' => true,
            ])
            ->assertRedirect(route('support.show', $ticket));

        $this->actingAs($owner)
            ->post(route('support.replies.store', $ticket), [
                'message' => 'Thanks, we are checking your payment now.',
            ])
            ->assertRedirect(route('support.show', $ticket));

        $this->actingAs($tenantUser)
            ->get(route('support.show', $ticket))
            ->assertOk()
            ->assertSee('Thanks, we are checking your payment now.')
            ->assertDontSee('Internal: verify the M-Pesa callback.');

        $this->actingAs($owner)
            ->get(route('support.show', $ticket))
            ->assertOk()
            ->assertSee('Internal: verify the M-Pesa callback.');

        $this->actingAs($tenantUser)
            ->post(route('support.replies.store', $ticket), [
                'message' => 'Here is the receipt number.',
            ])
            ->assertRedirect(route('support.show', $ticket));

        $this->assertDatabaseHas('support_ticket_messages', [
            'support_ticket_id' => $ticket->id,
            'user_id' => $tenantUser->id,
            'message' => 'Here is the receipt number.',
        ]);

        $this->assertSame('open', $ticket->fresh()->status);
    }
}
