<?php

namespace App\Filament\Hr\Resources\JobApplicationResource\Pages;

use App\Filament\Hr\Resources\JobApplicationResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;

class ListJobApplications extends ListRecords
{
    protected static string $resource = JobApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportExcel')
                ->label('خروجی اکسل')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(fn () => $this->exportToExcel()),
        ];
    }

    /**
     * خروجی اکسل از همان رکوردهایی که الان در جدول دیده می‌شوند
     * (فیلترها، جستجو و مرتب‌سازی فعلی اعمال می‌شود).
     */
    protected function exportToExcel()
    {
        $applications = $this->getFilteredSortedTableQuery()->with('position')->get();

        $statusLabels = [
            'pending' => 'در انتظار بررسی',
            'reviewed' => 'بررسی‌شده',
            'accepted' => 'پذیرفته‌شده',
            'rejected' => 'رد‌شده',
        ];

        $headers = [
            'کد پیگیری', 'پست درخواستی', 'نام', 'نام خانوادگی', 'کد ملی', 'نام پدر',
            'شماره شناسنامه', 'محل تولد', 'تاریخ تولد', 'محل صدور', 'جنسیت', 'وضعیت تاهل',
            'مذهب', 'رشته تحصیلی', 'سابقه و مهارت‌ها', 'نشانی', 'تلفن',
            'رشته پزشکی/پیراپزشکی', 'وضعیت بررسی', 'تاریخ ثبت',
        ];

        $fileName = 'job-applications-' . now()->format('Y-m-d_H-i') . '.xlsx';

        return response()->streamDownload(function () use ($applications, $headers, $statusLabels) {
            $writer = new Writer();
            $writer->openToFile('php://output');

            $writer->addRow(Row::fromValues($headers, (new Style())->setFontBold()));

            foreach ($applications as $app) {
                $writer->addRow(Row::fromValues([
                    $app->tracking_code,
                    $app->position?->title,
                    $app->first_name,
                    $app->last_name,
                    (string) $app->national_code,
                    $app->father_name,
                    (string) $app->id_number,
                    $app->birth_place,
                    $app->birth_date,
                    $app->issue_place,
                    $app->gender,
                    $app->marital_status,
                    $app->religion,
                    $app->degree_field,
                    $app->experience_skills,
                    $app->address,
                    (string) $app->phone,
                    $app->is_medical_field ? 'بله' : 'خیر',
                    $statusLabels[$app->status] ?? $app->status,
                    $app->created_at?->format('Y-m-d H:i'),
                ]));
            }

            $writer->close();
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
