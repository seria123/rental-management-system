<?php

namespace Tests\Unit;

use App\Models\Lease;
use Tests\TestCase;

class LeaseDueDateTest extends TestCase
{
    public function test_due_date_uses_the_lease_due_day(): void
    {
        $this->assertSame('2026-10-05', Lease::dueDateFor('2026-10-01', 5));
        $this->assertSame('2026-10-01', Lease::dueDateFor('2026-10-01', 1));
        $this->assertSame('2026-10-31', Lease::dueDateFor('2026-10-01', 31));
    }

    public function test_due_day_is_clamped_to_the_last_day_of_short_months(): void
    {
        // 2026 is not a leap year -> February has 28 days.
        $this->assertSame('2026-02-28', Lease::dueDateFor('2026-02-01', 31));
        // 2024 is a leap year -> February has 29 days.
        $this->assertSame('2024-02-29', Lease::dueDateFor('2024-02-01', 31));
    }

    public function test_due_day_is_clamped_to_a_minimum_of_one(): void
    {
        $this->assertSame('2026-10-01', Lease::dueDateFor('2026-10-01', 0));
    }
}