<?php

namespace App\Filament\Widgets;

use App\Models\Bug;
use App\Models\FailedJob;
use App\Models\MaintenanceMode;
use App\Models\SystemBackup;
use App\Models\SupportTicket;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SystemHealthWidget extends BaseWidget
{
    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $maintenanceActive = MaintenanceMode::where('is_active', true)->exists();
        
        $pendingBugs = Bug::whereIn('status', ['open', 'in_progress', 'testing'])->count();
        $criticalBugs = Bug::where('severity', 'critical')->whereIn('status', ['open', 'in_progress', 'testing'])->count();
        
        $failedJobs = FailedJob::whereIn('status', ['failed', 'retrying'])->count();
        
        $pendingTickets = SupportTicket::whereIn('status', ['open', 'pending', 'in_progress'])->count();
        $unassignedTickets = SupportTicket::whereNull('assigned_to')->whereIn('status', ['open', 'pending'])->count();
        
        $failedBackups = SystemBackup::where('status', 'failed')->count();
        $inProgressBackups = SystemBackup::where('status', 'in_progress')->count();
        
        $lastBackup = SystemBackup::completed()->latest('completed_at')->first();

        return [
            Stat::make('System Status', $maintenanceActive ? 'Maintenance Mode' : 'Operational')
                ->description($maintenanceActive ? 'System is under maintenance' : 'All systems operational')
                ->descriptionIcon($maintenanceActive ? 'heroicon-m-wrench-screwdriver' : 'heroicon-m-check-circle')
                ->color($maintenanceActive ? 'danger' : 'success')
                ->chart([1, 1, 1, 1, 1, 1, 1]),

            Stat::make('Bug Reports', $pendingBugs)
                ->description($criticalBugs > 0 ? "{$criticalBugs} critical" : 'All under control')
                ->descriptionIcon('heroicon-m-bug-ant')
                ->color($criticalBugs > 0 ? 'danger' : ($pendingBugs > 0 ? 'warning' : 'success'))
                ->chart([$pendingBugs, $pendingBugs, $pendingBugs, $pendingBugs, $pendingBugs]),

            Stat::make('Failed Jobs', $failedJobs)
                ->description($failedJobs > 0 ? 'Requires attention' : 'Queue healthy')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($failedJobs > 0 ? 'danger' : 'success')
                ->chart([$failedJobs, $failedJobs, $failedJobs, $failedJobs, $failedJobs]),

            Stat::make('Support Tickets', $pendingTickets)
                ->description($unassignedTickets > 0 ? "{$unassignedTickets} unassigned" : 'All assigned')
                ->descriptionIcon('heroicon-m-lifebuoy')
                ->color($unassignedTickets > 0 ? 'warning' : ($pendingTickets > 0 ? 'info' : 'success'))
                ->chart([$pendingTickets, $pendingTickets, $pendingTickets, $pendingTickets, $pendingTickets]),

            Stat::make('Backups', $failedBackups + $inProgressBackups > 0 ? 'Issues' : 'Healthy')
                ->description($lastBackup ? "Last: {$lastBackup->completed_at->diffForHumans()}" : 'No completed backups')
                ->descriptionIcon('heroicon-m-server-stack')
                ->color($failedBackups > 0 ? 'danger' : ($inProgressBackups > 0 ? 'warning' : 'success'))
                ->chart([1, 1, 1, 1, 1]),
        ];
    }
}