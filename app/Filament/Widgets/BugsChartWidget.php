<?php

namespace App\Filament\Widgets;

use App\Models\Bug;
use Filament\Widgets\ChartWidget;

class BugsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Bug Reports (30 Days)';
    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $days = 30;
        $labels = [];
        $openData = [];
        $resolvedData = [];
        $criticalData = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('M d');

            $openData[] = Bug::whereDate('created_at', $date)
                ->whereIn('status', ['open', 'in_progress', 'testing'])
                ->count();

            $resolvedData[] = Bug::whereDate('resolved_at', $date)
                ->whereIn('status', ['resolved', 'closed'])
                ->count();

            $criticalData[] = Bug::whereDate('created_at', $date)
                ->where('severity', 'critical')
                ->whereIn('status', ['open', 'in_progress', 'testing'])
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Open',
                    'data' => $openData,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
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
                    'label' => 'Critical',
                    'data' => $criticalData,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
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