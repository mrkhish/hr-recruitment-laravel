<?php

namespace App\Filament\Hr\Resources\JobApplicationResource\Pages;

use App\Filament\Hr\Resources\JobApplicationResource;
use App\Models\JobApplication;
use Filament\Infolists\Components\Actions;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Storage;

class ViewJobApplication extends ViewRecord
{
    protected static string $resource = JobApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\EditAction::make()->label('تغییر وضعیت'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('کد پیگیری و وضعیت')
                ->schema([
                    ImageEntry::make('photo_url')
                        ->label('عکس ۳×۴')
                        ->getStateUsing(fn (JobApplication $record) => $record->photoUrl())
                        ->height(160),
                    TextEntry::make('tracking_code')->label('کد پیگیری')->copyable(),
                    TextEntry::make('position.title')->label('پست درخواستی')->badge()->color('primary'),
                    TextEntry::make('status')
                        ->label('وضعیت')
                        ->badge()
                        ->formatStateUsing(fn (string $state): string => match ($state) {
                            'pending' => 'در انتظار بررسی',
                            'reviewed' => 'بررسی‌شده',
                            'accepted' => 'پذیرفته‌شده',
                            'rejected' => 'رد‌شده',
                            default => $state,
                        })
                        ->color(fn (string $state): string => match ($state) {
                            'pending' => 'gray',
                            'reviewed' => 'info',
                            'accepted' => 'success',
                            'rejected' => 'danger',
                            default => 'gray',
                        }),
                    TextEntry::make('created_at')->label('تاریخ ثبت')->dateTime('Y/m/d H:i'),
                ])
                ->columns(4),

            Section::make('اطلاعات فردی')
                ->schema([
                    TextEntry::make('first_name')->label('نام'),
                    TextEntry::make('last_name')->label('نام خانوادگی'),
                    TextEntry::make('national_code')->label('کد ملی'),
                    TextEntry::make('father_name')->label('نام پدر'),
                    TextEntry::make('id_number')->label('شماره شناسنامه'),
                    TextEntry::make('birth_place')->label('محل تولد'),
                    TextEntry::make('birth_date')->label('تاریخ تولد'),
                    TextEntry::make('issue_place')->label('محل صدور'),
                    TextEntry::make('gender')->label('جنسیت'),
                    TextEntry::make('marital_status')->label('وضعیت تاهل'),
                    TextEntry::make('religion')->label('مذهب'),
                    TextEntry::make('phone')->label('تلفن'),
                ])
                ->columns(3),

            Section::make('سوابق تحصیلی و شغلی')
                ->schema([
                    TextEntry::make('degree_field')->label('رشته آخرین مدرک تحصیلی'),
                    TextEntry::make('is_medical_field')->label('رشته پزشکی/پیراپزشکی')
                        ->formatStateUsing(fn (bool $state) => $state ? 'بله' : 'خیر'),
                    TextEntry::make('experience_skills')->label('سابقه و مهارت‌ها')->columnSpanFull(),
                    TextEntry::make('address')->label('نشانی محل سکونت')->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('مدارک بارگذاری‌شده')
                ->schema([
                    Actions::make([
                        Action::make('download_resume')
                            ->label('رزومه')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->resume_path, 'رزومه-' . $record->tracking_code))
                            ->visible(fn (JobApplication $record) => filled($record->resume_path)),

                        Action::make('download_birth_cert')
                            ->label('تصویر شناسنامه')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->birth_cert_image_path, 'شناسنامه-' . $record->tracking_code))
                            ->visible(fn (JobApplication $record) => filled($record->birth_cert_image_path)),

                        Action::make('download_national_card')
                            ->label('تصویر کارت ملی')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->national_card_image_path, 'کارت-ملی-' . $record->tracking_code))
                            ->visible(fn (JobApplication $record) => filled($record->national_card_image_path)),

                        Action::make('download_degree')
                            ->label('مدرک تحصیلی')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->degree_image_path, 'مدرک-تحصیلی-' . $record->tracking_code))
                            ->visible(fn (JobApplication $record) => filled($record->degree_image_path)),

                        Action::make('download_military')
                            ->label('کارت پایان خدمت/معافیت')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->military_service_image_path, 'پایان-خدمت-' . $record->tracking_code))
                            ->visible(fn (JobApplication $record) => filled($record->military_service_image_path)),

                        Action::make('download_medical_council')
                            ->label('گواهی نظام پزشکی')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->medical_council_image_path, 'نظام-پزشکی-' . $record->tracking_code))
                            ->visible(fn (JobApplication $record) => filled($record->medical_council_image_path)),
                    ]),
                ]),
        ]);
    }
}
