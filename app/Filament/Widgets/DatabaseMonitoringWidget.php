<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class DatabaseMonitoringWidget extends BaseWidget
{
    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        try {
            // Get database size
            $dbSize = DB::select("SELECT pg_size_pretty(pg_database_size(current_database())) as size")[0]->size ?? 'Unknown';
            
            // Get connection count
            $connections = DB::select("SELECT count(*) as count FROM pg_stat_activity WHERE state = 'active'")[0]->count ?? 0;
            
            // Get cache hit ratio
            $cacheHit = DB::select("SELECT round(100 * sum(blks_hit) / nullif(sum(blks_hit) + sum(blks_read), 0), 2) as ratio FROM pg_stat_database")[0]->ratio ?? '0';
            
            // Get table count
            $tables = DB::select("SELECT count(*) as count FROM information_schema.tables WHERE table_schema = 'public'")[0]->count ?? 0;
            
            // Get index usage
            $indexUsage = DB::select("SELECT round(100 * sum(idx_scan) / nullif(sum(idx_scan) + sum(seq_scan), 0), 2) as ratio FROM pg_stat_user_tables")[0]->ratio ?? '0';

            return [
                Stat::make('Database Size', $dbSize)
                    ->description('Total database size')
                    ->descriptionIcon('heroicon-m-database')
                    ->color('primary')
                    ->chart([1, 1, 1, 1, 1]),

                Stat::make('Active Connections', $connections)
                    ->description('Currently active')
                    ->descriptionIcon('heroicon-m-cpu-chip')
                    ->color($connections > 50 ? 'warning' : 'success')
                    ->chart([$connections, $connections, $connections]),

                Stat::make('Cache Hit Ratio', "{$cacheHit}%")
                    ->description('Buffer cache efficiency')
                    ->descriptionIcon('heroicon-m-arrow-path')
                    ->color($cacheHit < 90 ? 'warning' : 'success')
                    ->chart([$cacheHit, $cacheHit, $cacheHit]),

                Stat::make('Tables', $tables)
                    ->description('Total tables')
                    ->descriptionIcon('heroicon-m-table-cells')
                    ->color('info')
                    ->chart([1, 1, 1, 1, 1]),

                Stat::make('Index Usage', "{$indexUsage}%")
                    ->description('Query optimization')
                    ->descriptionIcon('heroicon-m-magnifying-glass')
                    ->color($indexUsage < 90 ? 'warning' : 'success')
                    ->chart([$indexUsage, $indexUsage, $indexUsage]),
            ];
        } catch (\Exception $e) {
            return [
                Stat::make('Database', 'Connection Error')
                    ->description('Unable to fetch metrics')
                    ->descriptionIcon('heroicon-m-x-circle')
                    ->color('danger')
                    ->chart([0, 0, 0]),
            ];
        }
    }
}