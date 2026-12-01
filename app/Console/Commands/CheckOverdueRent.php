<?php

namespace App\Console\Commands;

use App\Models\AppNotification;
use App\Models\RentInvoice;
use App\Models\User;
use App\Models\UserNotificationPreference;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CheckOverdueRent extends Command
{
    /**
     * @var string
     */
    protected $signature = 'rent:check-overdue
        {--days=3 : How many days before the due date to send a reminder}';

    /**
     * @var string
     */
    protected $description = 'Flag overdue rent invoices and notify tenants and managers about due/overdue rent.';

    public function handle(): int
    {
        $today = Carbon::today();
        $reminderDays = max(0, (int) $this->option('days'));

        $overdue = RentInvoice::with(['lease.unit', 'tenant'])
            ->where('status', '!=', 'paid')
            ->whereDate('due_date', '<', $today)
            ->where('balance', '>', 0)
            ->get();

        $dueSoon = RentInvoice::with(['lease.unit', 'tenant'])
            ->where('status', 'unpaid')
            ->whereDate('due_date', '>=', $today)
            ->whereDate('due_date', '<=', $today->copy()->addDays($reminderDays))
            ->where('balance', '>', 0)
            ->get();

        $overdueCount = 0;
        $reminderCount = 0;

        foreach ($overdue as $invoice) {
            if ($invoice->status !== 'overdue') {
                $invoice->update(['status' => 'overdue']);
            }

            $daysLate = $invoice->due_date?->diffInDays($today) ?? 0;
            $this->notifyTenant($invoice, 'rent_overdue', $this->overdueMessage($invoice, $daysLate));
            $this->notifyManagers($invoice, 'rent_overdue', $this->overdueMessage($invoice, $daysLate));

            $overdueCount++;
        }

        foreach ($dueSoon as $invoice) {
            $this->notifyTenant($invoice, 'rent_due', $this->dueSoonMessage($invoice));
            $reminderCount++;
        }

        $this->info(sprintf(
            'Processed %d overdue and %d upcoming rent invoices.',
            $overdueCount,
            $reminderCount,
        ));

        return self::SUCCESS;
    }

    private function overdueMessage(RentInvoice $invoice, int $daysLate): string
    {
        return sprintf(
            'Rent of KSh %s for unit %s was due on %s and is now %d day(s) overdue. Outstanding balance: KSh %s.',
            number_format((float) $invoice->amount, 2),
            $this->unitNumber($invoice),
            $invoice->due_date?->format('d M Y') ?? 'an earlier date',
            $daysLate,
            number_format((float) $invoice->balance, 2),
        );
    }

    private function dueSoonMessage(RentInvoice $invoice): string
    {
        return sprintf(
            'Rent of KSh %s for unit %s is due on %s. Outstanding balance: KSh %s.',
            number_format((float) $invoice->amount, 2),
            $this->unitNumber($invoice),
            $invoice->due_date?->format('d M Y') ?? 'soon',
            number_format((float) $invoice->balance, 2),
        );
    }

    private function unitNumber(RentInvoice $invoice): string
    {
        return $invoice->lease?->unit?->unit_number ?? 'your unit';
    }

    private function notifyTenant(RentInvoice $invoice, string $type, string $message): void
    {
        $tenant = $invoice->tenant;

        if (! $tenant) {
            return;
        }

        $user = User::where('email', $tenant->email)->first();

        if ($user && ! $this->wantsRentAlerts($user->id)) {
            return;
        }

        $this->createNotification($type, $message, $tenant->id, $user?->id, $invoice->id);
    }

    private function notifyManagers(RentInvoice $invoice, string $type, string $message): void
    {
        $managers = User::whereIn('role', ['admin', 'property_manager', 'owner'])
            ->where('status', 'active')
            ->get();

        foreach ($managers as $manager) {
            if (! $this->wantsRentAlerts($manager->id)) {
                continue;
            }

            $this->createNotification($type, $message, $invoice->tenant_id, $manager->id, $invoice->id);
        }
    }

    private function createNotification(string $type, string $message, ?int $tenantId, ?int $userId, int $invoiceId): void
    {
        $exists = AppNotification::where('related_model', 'rent_invoices')
            ->where('related_id', $invoiceId)
            ->where('type', $type)
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when(! $userId, fn ($q) => $q->whereNull('user_id'))
            ->exists();

        if ($exists) {
            return;
        }

        AppNotification::create([
            'user_id' => $userId,
            'tenant_id' => $tenantId,
            'title' => $type === 'rent_overdue' ? 'Rent Overdue' : 'Rent Due Soon',
            'message' => $message,
            'type' => $type,
            'channel' => 'in_app',
            'is_read' => false,
            'related_model' => 'rent_invoices',
            'related_id' => $invoiceId,
        ]);
    }

    private function wantsRentAlerts(int $userId): bool
    {
        $pref = UserNotificationPreference::where('user_id', $userId)->first();

        // Default to true when the user has no saved preference.
        return $pref?->rent_payment_notifications ?? true;
    }
}