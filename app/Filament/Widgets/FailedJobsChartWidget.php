<?php

namespace App\Filament\Widgets;

use App\Models\FailedJob;
use Filament\Widgets\ChartWidget;

class FailedJobsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Failed Jobs (30 Days)';
    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $days = 30;
        $labels = [];
        $failedData = [];
        $resolvedData = [];
        $retryingData = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('M d');

            $failedData[] = FailedJob::whereDate('failed_at', $date)
                ->where('status', 'failed')
                ->count();

            $resolvedData[] = FailedJob::whereDate('resolved_at', $date)
                ->where('status', 'resolved')
                ->count();

            $retryingData[] = FailedJob::whereDate('failed_at', $date)
                ->where('status', 'retrying')
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Failed',
                    'data' => $failedData,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => true,
                ],
                [
                    'label' => 'Resolved',
                    'data' => $resolvedData,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                ],
                [
                    'label' => 'Retrying',
                    'data' => $retryingData,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}