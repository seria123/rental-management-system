<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_can_view_notifications_targeted_to_their_tenant_or_user(): void
    {
        $tenant = Tenant::create([
            'name' => 'Portal Tenant',
            'email' => 'portal@example.com',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'email' => 'portal@example.com',
            'role' => User::ROLE_TENANT,
        ]);

        AppNotification::create([
            'tenant_id' => $tenant->id,
            'title' => 'Tenant Notice',
            'message' => 'Visible to the tenant.',
            'type' => 'info',
            'channel' => 'in_app',
        ]);

        AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Direct Notice',
            'message' => 'Visible to the user.',
            'type' => 'info',
            'channel' => 'in_app',
        ]);

        AppNotification::create([
            'title' => 'Broadcast Notice',
            'message' => 'Visible to everyone.',
            'type' => 'info',
            'channel' => 'in_app',
        ]);

        AppNotification::create([
            'tenant_id' => Tenant::create([
                'name' => 'Other Tenant',
                'email' => 'other@example.com',
                'status' => 'active',
            ])->id,
            'title' => 'Other Notice',
            'message' => 'Should not be visible.',
            'type' => 'info',
            'channel' => 'in_app',
        ]);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Tenant Notice')
            ->assertSee('Direct Notice')
            ->assertSee('Broadcast Notice')
            ->assertDontSee('Other Notice');
    }

    public function test_tenant_unread_count_and_mark_all_use_the_same_visibility_rules(): void
    {
        $tenant = Tenant::create([
            'name' => 'Portal Tenant',
            'email' => 'portal@example.com',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'email' => 'portal@example.com',
            'role' => User::ROLE_TENANT,
        ]);

        $visible = AppNotification::create([
            'tenant_id' => $tenant->id,
            'title' => 'Visible',
            'message' => 'Visible notification.',
            'type' => 'info',
            'channel' => 'in_app',
        ]);

        $hidden = AppNotification::create([
            'tenant_id' => Tenant::create([
                'name' => 'Other Tenant',
                'email' => 'other@example.com',
                'status' => 'active',
            ])->id,
            'title' => 'Hidden',
            'message' => 'Hidden notification.',
            'type' => 'info',
            'channel' => 'in_app',
        ]);

        $this->actingAs($user)
            ->getJson(route('notifications.unread-count'))
            ->assertOk()
            ->assertJson(['count' => 1]);

        $this->actingAs($user)
            ->post(route('notifications.mark-all-read'))
            ->assertRedirect();

        $this->assertTrue($visible->fresh()->is_read);
        $this->assertFalse($hidden->fresh()->is_read);
    }
}
