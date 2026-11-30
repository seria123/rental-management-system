<?php

namespace App\Filament\Widgets;

use App\Models\SupportTicket;
use Filament\Widgets\ChartWidget;

class SupportTicketsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Support Tickets (30 Days)';
    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $days = 30;
        $labels = [];
        $openData = [];
        $resolvedData = [];
        $byPriority = [
            'critical' => [],
            'high' => [],
            'medium' => [],
            'low' => [],
        ];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('M d');

            $openData[] = SupportTicket::whereDate('created_at', $date)
                ->whereIn('status', ['open', 'pending', 'in_progress'])
                ->count();

            $resolvedData[] = SupportTicket::whereDate('resolved_at', $date)
                ->whereIn('status', ['resolved', 'closed'])
                ->count();

            foreach ($byPriority as $priority => &$data) {
                $data[] = SupportTicket::whereDate('created_at', $date)
                    ->where('priority', $priority)
                    ->count();
            }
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
                    'data' => $byPriority['critical'],
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => true,
                ],
                [
                    'label' => 'High',
                    'data' => $byPriority['high'],
                    'borderColor' => '#f97316',
                    'backgroundColor' => 'rgba(249, 115, 22, 0.1)',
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