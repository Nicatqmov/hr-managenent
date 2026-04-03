<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use Filament\Widgets\ChartWidget;

class ApplicationsByStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Applications by Status';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = [];
        $labels = [];
        $colors = [];

        $colorMap = [
            'blue' => '#3b82f6',
            'yellow' => '#eab308',
            'purple' => '#a855f7',
            'indigo' => '#6366f1',
            'green' => '#22c55e',
            'red' => '#ef4444',
            'gray' => '#6b7280',
        ];

        foreach (ApplicationStatus::cases() as $status) {
            $count = Application::where('status', $status)->count();
            if ($count > 0) {
                $data[] = $count;
                $labels[] = $status->label();
                $colors[] = $colorMap[$status->color()] ?? '#6b7280';
            }
        }

        return [
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $colors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'right',
                ],
            ],
        ];
    }
}
