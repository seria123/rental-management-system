<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Lease;
use App\Models\Property;
use App\Models\PropertyOwner;
use App\Models\RentInvoice;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CheckOverdueRentTest extends TestCase
{
    use RefreshDatabase;

    private function makeInvoice(Carbon $dueDate, string $status, float $balance): RentInvoice
    {
        $owner = User::factory()->create(['role' => 'owner', 'status' => 'active']);

        $propertyOwner = PropertyOwner::create([
            'name' => 'Property Owner',
            'email' => 'owner'.uniqid().'@example.com',
            'status' => 'active',
        ]);

        $property = Property::create([
            'property_owner_id' => $propertyOwner->id,
            'name' => 'Test Property',
            'property_type' => 'apartment',
            'address' => '1 Test St',
            'city' => 'Nairobi',
        ]);

        $unit = Unit::create([
            'property_id' => $property->id,
            'unit_number' => 'A'.uniqid(),
            'unit_type' => '1 bedroom',
            'monthly_rent' => 1000,
            'deposit_amount' => 1000,
        ]);

        $tenant = Tenant::create([
            'name' => 'Test Tenant',
            'email' => 'tenant'.uniqid().'@example.com',
        ]);

        $lease = Lease::create([
            'tenant_id' => $tenant->id,
            'unit_id' => $unit->id,
            'start_date' => Carbon::today()->subYear()->toDateString(),
            'end_date' => Carbon::today()->addYear()->toDateString(),
            'monthly_rent' => 1000,
            'deposit_amount' => 1000,
            'payment_due_day' => 5,
            'status' => 'active',
        ]);

        return RentInvoice::create([
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'billing_month' => $dueDate->copy()->startOfMonth()->toDateString(),
            'amount' => 1000,
            'amount_paid' => 0,
            'balance' => $balance,
            'due_date' => $dueDate->toDateString(),
            'status' => $status,
        ]);
    }

    public function test_overdue_invoice_is_flagged_and_notified(): void
    {
        $invoice = $this->makeInvoice(Carbon::today()->subDays(5), 'unpaid', 1000);

        $this->artisan('rent:check-overdue', ['--days' => 3])->assertSuccessful();

        $this->assertSame('overdue', $invoice->fresh()->status);
        $this->assertDatabaseHas('app_notifications', [
            'type' => 'rent_overdue',
            'related_model' => 'rent_invoices',
            'related_id' => $invoice->id,
        ]);
    }

    public function test_due_soon_invoice_is_not_flagged_but_gets_reminder(): void
    {
        $invoice = $this->makeInvoice(Carbon::today()->addDays(2), 'unpaid', 500);

        $this->artisan('rent:check-overdue', ['--days' => 3])->assertSuccessful();

        $this->assertSame('unpaid', $invoice->fresh()->status);
        $this->assertDatabaseHas('app_notifications', [
            'type' => 'rent_due',
            'related_model' => 'rent_invoices',
            'related_id' => $invoice->id,
        ]);
    }

    public function test_running_twice_does_not_duplicate_notifications(): void
    {
        $invoice = $this->makeInvoice(Carbon::today()->subDays(5), 'unpaid', 1000);

        $this->artisan('rent:check-overdue', ['--days' => 3])->assertSuccessful();
        $this->artisan('rent:check-overdue', ['--days' => 3])->assertSuccessful();

        $count = AppNotification::where('type', 'rent_overdue')
            ->where('related_model', 'rent_invoices')
            ->where('related_id', $invoice->id)
            ->count();

        $this->assertGreaterThanOrEqual(1, $count);
        // One tenant notification + one manager (owner) notification, no more after the second run.
        $this->assertSame(2, $count);
    }
}