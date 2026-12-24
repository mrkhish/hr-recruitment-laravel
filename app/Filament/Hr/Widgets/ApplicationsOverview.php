<?php

namespace App\Filament\Hr\Widgets;

use App\Models\JobApplication;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ApplicationsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $total = JobApplication::count();
        $pending = JobApplication::where('status', 'pending')->count();
        $reviewed = JobApplication::where('status', 'reviewed')->count();
        $accepted = JobApplication::where('status', 'accepted')->count();
        $rejected = JobApplication::where('status', 'rejected')->count();
        $medical = JobApplication::where('is_medical_field', true)->count();

        return [
            Stat::make('کل درخواست‌ها', $total)
                ->color('primary')
                ->icon('heroicon-o-briefcase'),

            Stat::make('در انتظار بررسی', $pending)
                ->color('gray')
                ->icon('heroicon-o-clock'),

            Stat::make('بررسی‌شده', $reviewed)
                ->color('info')
                ->icon('heroicon-o-eye'),

            Stat::make('پذیرفته‌شده', $accepted)
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('رد‌شده', $rejected)
                ->color('danger')
                ->icon('heroicon-o-x-circle'),

            Stat::make('رشته پزشکی/پیراپزشکی', $medical)
                ->color('warning')
                ->icon('heroicon-o-heart'),
        ];
    }
}
