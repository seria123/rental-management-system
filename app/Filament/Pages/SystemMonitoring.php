<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\SystemHealthWidget;
use App\Models\Bug;
use App\Models\FailedJob;
use App\Models\SupportTicket;
use App\Models\SystemBackup;
use Filament\Pages\Page;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SystemMonitoring extends Page
{
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-computer-desktop';
    protected static \UnitEnum|string|null $navigationGroup = 'System Monitoring';
    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.system-monitoring';

    public static function getNavigationLabel(): string
    {
        return 'System Monitoring';
    }

    public function getSystemHealthStats(): array
    {
        $openBugs = Bug::whereIn('status', ['open', 'in_progress'])->count();
        $criticalBugs = Bug::where('severity', 'critical')->whereIn('status', ['open', 'in_progress'])->count();
        $failedJobs = FailedJob::where('status', 'failed')->count();
        $openTickets = SupportTicket::whereIn('status', ['open', 'pending', 'in_progress'])->count();
        $recentBackups = SystemBackup::where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        return [
            Stat::make('Open Bugs', $openBugs)
                ->description($criticalBugs . ' critical')
                ->descriptionIcon('heroicon-m-bug-ant')
                ->color($criticalBugs > 0 ? 'danger' : ($openBugs > 5 ? 'warning' : 'success'))
                ->chart([$openBugs, $openBugs, $openBugs]),

            Stat::make('Failed Jobs', $failedJobs)
                ->description('Requiring attention')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($failedJobs > 0 ? 'danger' : 'success')
                ->chart([$failedJobs, $failedJobs, $failedJobs]),

            Stat::make('Open Tickets', $openTickets)
                ->description('Active support requests')
                ->descriptionIcon('heroicon-m-life-buoy')
                ->color($openTickets > 10 ? 'warning' : 'success')
                ->chart([$openTickets, $openTickets, $openTickets]),

            Stat::make('Weekly Backups', $recentBackups)
                ->description('Completed in last 7 days')
                ->descriptionIcon('heroicon-m-server-stack')
                ->color($recentBackups >= 7 ? 'success' : 'warning')
                ->chart([$recentBackups, $recentBackups, $recentBackups]),

            Stat::make('System Status', 'Operational')
                ->description('All systems normal')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([1, 1, 1, 1, 1]),
        ];
    }
}