<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Storage;

class StorageMonitoringWidget extends BaseWidget
{
    protected ?string $pollingInterval = '300s'; // 5 minutes

    protected function getStats(): array
    {
        try {
            $disk = Storage::disk('local');
            
            // Get disk usage - this is a simplified approach
            $totalSpace = disk_total_space(storage_path());
            $freeSpace = disk_free_space(storage_path());
            $usedSpace = $totalSpace - $freeSpace;
            $usagePercent = $totalSpace > 0 ? round(($usedSpace / $totalSpace) * 100, 1) : 0;
            
            // Get backup storage size
            $backupSize = 0;
            $backupCount = 0;
            if ($disk->exists('backups')) {
                $files = $disk->allFiles('backups');
                foreach ($files as $file) {
                    $backupSize += $disk->size($file);
                    $backupCount++;
                }
            }
            
            // Get logs size
            $logsSize = 0;
            $logsCount = 0;
            if ($disk->exists('logs')) {
                $files = $disk->allFiles('logs');
                foreach ($files as $file) {
                    $logsSize += $disk->size($file);
                    $logsCount++;
                }
            }

            return [
                Stat::make('Disk Usage', "{$usagePercent}%")
                    ->description($this->formatBytes($usedSpace) . ' of ' . $this->formatBytes($totalSpace))
                    ->descriptionIcon('heroicon-m-hard-drive')
                    ->color($usagePercent > 85 ? 'danger' : ($usagePercent > 70 ? 'warning' : 'success'))
                    ->chart([$usagePercent, $usagePercent, $usagePercent]),

                Stat::make('Backup Storage', $this->formatBytes($backupSize))
                    ->description("{$backupCount} backup files")
                    ->descriptionIcon('heroicon-m-server-stack')
                    ->color('primary')
                    ->chart([1, 1, 1, 1, 1]),

                Stat::make('Log Storage', $this->formatBytes($logsSize))
                    ->description("{$logsCount} log files")
                    ->descriptionIcon('heroicon-m-document-text')
                    ->color('gray')
                    ->chart([1, 1, 1, 1, 1]),

                Stat::make('Free Space', $this->formatBytes($freeSpace))
                    ->description('Available for use')
                    ->descriptionIcon('heroicon-m-arrow-down-tray')
                    ->color($freeSpace < 1024 * 1024 * 1024 ? 'warning' : 'success') // < 1GB warning
                    ->chart([1, 1, 1, 1, 1]),
            ];
        } catch (\Exception $e) {
            return [
                Stat::make('Storage', 'Error')
                    ->description('Unable to fetch storage metrics')
                    ->descriptionIcon('heroicon-m-x-circle')
                    ->color('danger')
                    ->chart([0, 0, 0]),
            ];
        }
    }

    protected function formatBytes(int $bytes): string
    {
        if ($bytes >= 1024 * 1024 * 1024 * 1024) {
            return round($bytes / (1024 * 1024 * 1024 * 1024), 2) . ' TB';
        } elseif ($bytes >= 1024 * 1024 * 1024) {
            return round($bytes / (1024 * 1024 * 1024), 2) . ' GB';
        } elseif ($bytes >= 1024 * 1024) {
            return round($bytes / (1024 * 1024), 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}