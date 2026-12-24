<?php

namespace App\Filament\Hr\Widgets;

use App\Models\JobApplication;
use Filament\Widgets\ChartWidget;

class ApplicationsByAgeChart extends ChartWidget
{
    protected static ?string $heading = 'رده سنی متقاضیان';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        // سال شمسی جاری را از روی سال میلادی تخمین می‌زنیم (کافی است برای گروه‌بندی رده سنی)
        $currentShamsiYear = (int) now()->format('Y') - 621;

        $buckets = [
            'زیر ۲۰' => [0, 19],
            '۲۰ تا ۲۴' => [20, 24],
            '۲۵ تا ۲۹' => [25, 29],
            '۳۰ تا ۳۴' => [30, 34],
            '۳۵ تا ۳۹' => [35, 39],
            '۴۰ تا ۴۹' => [40, 49],
            '۵۰ به بالا' => [50, 200],
        ];

        $counts = array_fill_keys(array_keys($buckets), 0);

        JobApplication::whereNotNull('birth_date')->pluck('birth_date')->each(function ($birthDate) use (&$counts, $buckets, $currentShamsiYear) {
            $parts = explode('/', $birthDate);
            if (count($parts) < 1 || !is_numeric($parts[0])) {
                return;
            }

            $birthYear = (int) $parts[0];
            $age = $currentShamsiYear - $birthYear;

            foreach ($buckets as $label => [$min, $max]) {
                if ($age >= $min && $age <= $max) {
                    $counts[$label]++;
                    break;
                }
            }
        });

        return [
            'datasets' => [
                [
                    'label' => 'تعداد متقاضی',
                    'data' => array_values($counts),
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => array_keys($counts),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
