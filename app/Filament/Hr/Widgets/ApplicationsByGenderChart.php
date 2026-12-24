<?php

namespace App\Filament\Hr\Widgets;

use App\Models\JobApplication;
use Filament\Widgets\ChartWidget;

class ApplicationsByGenderChart extends ChartWidget
{
    protected static ?string $heading = 'جنسیت متقاضیان';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $male = JobApplication::where('gender', 'مرد')->count();
        $female = JobApplication::where('gender', 'زن')->count();

        return [
            'datasets' => [
                [
                    'label' => 'تعداد',
                    'data' => [$male, $female],
                    'backgroundColor' => ['#3b82f6', '#f472b6'],
                ],
            ],
            'labels' => ['مرد', 'زن'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
