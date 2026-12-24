<?php

namespace App\Filament\Hr\Widgets;

use App\Models\JobApplication;
use Filament\Widgets\ChartWidget;

class ApplicationsByDegreeChart extends ChartWidget
{
    protected static ?string $heading = 'پرتکرارترین رشته‌های تحصیلی';

    protected static ?int $sort = 5;

    protected function getData(): array
    {
        $rows = JobApplication::selectRaw('degree_field, count(*) as total')
            ->whereNotNull('degree_field')
            ->groupBy('degree_field')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'تعداد متقاضی',
                    'data' => $rows->pluck('total')->toArray(),
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => $rows->pluck('degree_field')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
