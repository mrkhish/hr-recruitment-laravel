<?php

namespace App\Filament\Hr\Widgets;

use App\Models\JobApplication;
use Filament\Widgets\ChartWidget;

class ApplicationsByStatusChart extends ChartWidget
{
    protected static ?string $heading = 'وضعیت درخواست‌ها';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $labels = [
            'pending' => 'در انتظار بررسی',
            'reviewed' => 'بررسی‌شده',
            'accepted' => 'پذیرفته‌شده',
            'rejected' => 'رد‌شده',
        ];

        $counts = JobApplication::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $data = [];
        $chartLabels = [];
        foreach ($labels as $key => $label) {
            $chartLabels[] = $label;
            $data[] = $counts[$key] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'تعداد',
                    'data' => $data,
                    'backgroundColor' => ['#9ca3af', '#3b82f6', '#22c55e', '#ef4444'],
                ],
            ],
            'labels' => $chartLabels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
