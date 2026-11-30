<x-filament-panels::page>
    <div class="fi-page">
        <div class="fi-page-header">
            <h1 class="fi-page-header__heading">System Monitoring</h1>
            <p class="fi-page-header__description">Real-time system health, performance metrics, and operational status</p>
        </div>

        <div class="fi-page-content">
            <!-- System Health Overview -->

            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="fi-widget">
                    <div class="fi-widget-header">
                        <h2 class="fi-widget-header__heading">Bugs Overview (30 Days)</h2>
                    </div>
                    <div class="fi-widget-content">
                        Widget unavailable
                    </div>
                </div>

                <div class="fi-widget">
                    <div class="fi-widget-header">
                        <h2 class="fi-widget-header__heading">Failed Jobs (30 Days)</h2>
                    </div>
                    <div class="fi-widget-content">
                        Widget unavailable
                    </div>
                </div>
            </div>

            <!-- Second Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="fi-widget">
                    <div class="fi-widget-header">
                        <h2 class="fi-widget-header__heading">Support Tickets (30 Days)</h2>
                    </div>
                    <div class="fi-widget-content">
                        Widget unavailable
                    </div>
                </div>

                <div class="fi-widget">
                    <div class="fi-widget-header">
                        <h2 class="fi-widget-header__heading">System Health Trend</h2>
                    </div>
                    <div class="fi-widget-content">
                        Widget unavailable
                    </div>
                </div>
            </div>

            <!-- Database & Storage Monitoring -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="fi-widget">
                    <div class="fi-widget-header">
                        <h2 class="fi-widget-header__heading">Database Performance</h2>
                    </div>
                    <div class="fi-widget-content">
                        Widget unavailable
                    </div>
                </div>

                <div class="fi-widget">
                    <div class="fi-widget-header">
                        <h2 class="fi-widget-header__heading">Storage Usage</h2>
                    </div>
                    <div class="fi-widget-content">
                        Widget unavailable
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="fi-widget">
                <div class="fi-widget-header">
                    <h2 class="fi-widget-header__heading">Quick Actions</h2>
                </div>
                <div class="fi-widget-content">
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ \App\Filament\Resources\Bugs\BugResource::getUrl() }}" class="fi-btn fi-btn-primary">
                            <heroicon-o-bug-ant class="fi-btn__icon" /> Manage Bugs
                        </a>
                        <a href="{{ \App\Filament\Resources\FailedJobs\FailedJobResource::getUrl() }}" class="fi-btn fi-btn-secondary">
                            <heroicon-o-exclamation-triangle class="fi-btn__icon" /> Failed Jobs
                        </a>
                        <a href="{{ \App\Filament\Resources\SupportTickets\SupportTicketResource::getUrl() }}" class="fi-btn fi-btn-secondary">
                            <heroicon-o-life-buoy class="fi-btn__icon" /> Support Tickets
                        </a>
                        <a href="{{ \App\Filament\Resources\SystemBackups\SystemBackupResource::getUrl() }}" class="fi-btn fi-btn-secondary">
                            <heroicon-o-server-stack class="fi-btn__icon" /> System Backups
                        </a>
                        <a href="{{ \App\Filament\Resources\MaintenanceModes\MaintenanceModeResource::getUrl() }}" class="fi-btn fi-btn-gray">
                            <heroicon-o-wrench-screwdriver class="fi-btn__icon" /> Maintenance Mode
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>