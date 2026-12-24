<?php

namespace App\Filament\Hr\Resources;

use App\Filament\Hr\Resources\JobApplicationResource\Pages;
use App\Models\JobApplication;
use App\Models\Position;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class JobApplicationResource extends Resource
{
    protected static ?string $model = JobApplication::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'درخواست‌های استخدام';

    protected static ?string $modelLabel = 'درخواست استخدام';

    protected static ?string $pluralModelLabel = 'درخواست‌های استخدام';

    protected static ?string $slug = 'job-applications';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Placeholder::make('photo_preview')
                ->label('عکس ۳×۴ متقاضی')
                ->content(fn (?JobApplication $record) => $record
                    ? new \Illuminate\Support\HtmlString('<img src="' . e($record->photoUrl()) . '" style="height:160px;border-radius:8px">')
                    : '—')
                ->visible(fn (?JobApplication $record) => $record !== null),

            Forms\Components\Section::make('وضعیت بررسی')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label('وضعیت')
                        ->options([
                            'pending' => 'در انتظار بررسی',
                            'reviewed' => 'بررسی‌شده',
                            'accepted' => 'پذیرفته‌شده',
                            'rejected' => 'رد‌شده',
                        ])
                        ->required()
                        ->native(false),
                ]),

            Forms\Components\Section::make('اطلاعات فردی (فقط نمایش)')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('position.title')->label('پست درخواستی')->disabled(),
                        Forms\Components\TextInput::make('first_name')->label('نام')->disabled(),
                        Forms\Components\TextInput::make('last_name')->label('نام خانوادگی')->disabled(),
                        Forms\Components\TextInput::make('national_code')->label('کد ملی')->disabled(),
                        Forms\Components\TextInput::make('father_name')->label('نام پدر')->disabled(),
                        Forms\Components\TextInput::make('id_number')->label('شماره شناسنامه')->disabled(),
                        Forms\Components\TextInput::make('birth_place')->label('محل تولد')->disabled(),
                        Forms\Components\TextInput::make('birth_date')->label('تاریخ تولد')->disabled(),
                        Forms\Components\TextInput::make('issue_place')->label('محل صدور')->disabled(),
                        Forms\Components\TextInput::make('gender')->label('جنسیت')->disabled(),
                        Forms\Components\TextInput::make('marital_status')->label('وضعیت تاهل')->disabled(),
                        Forms\Components\TextInput::make('religion')->label('مذهب')->disabled(),
                        Forms\Components\TextInput::make('degree_field')->label('رشته تحصیلی')->disabled(),
                        Forms\Components\TextInput::make('phone')->label('تلفن')->disabled(),
                        Forms\Components\TextInput::make('province')->label('استان')->disabled(),
                        Forms\Components\TextInput::make('address')->label('نشانی')->disabled()->columnSpan(2),
                        Forms\Components\Textarea::make('experience_skills')->label('سوابق و مهارت‌ها')->disabled()->columnSpan(2),
                    ]),
                ])
                ->collapsible(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo_url')
                    ->label('عکس')
                    ->getStateUsing(fn (JobApplication $record) => $record->photoUrl())
                    ->circular()
                    ->height(48),

                Tables\Columns\IconColumn::make('card_downloaded_at')
                    ->label('کارت آزمون')
                    ->boolean()
                    ->getStateUsing(fn (JobApplication $record) => filled($record->card_downloaded_at))
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->tooltip(fn (JobApplication $record) => $record->card_downloaded_at
                        ? 'دریافت: ' . $record->card_downloaded_at->format('Y/m/d H:i') . ' — ' . $record->card_download_count . ' بار'
                        : 'هنوز کارت نگرفته'),

                Tables\Columns\TextColumn::make('category')
                    ->label('نوع درخواست')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) { 'manager' => 'مدیران', 'expert' => 'کارشناسان', default => '—' })
                    ->color(fn ($state) => match ($state) { 'manager' => 'warning', 'expert' => 'info', default => 'gray' }),

                Tables\Columns\TextColumn::make('tracking_code')
                    ->label('کد پیگیری')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('position.title')
                    ->label('پست درخواستی')
                    ->badge()
                    ->color('primary')
                    ->searchable(),

                Tables\Columns\TextColumn::make('first_name')
                    ->label('نام')
                    ->formatStateUsing(fn ($record) => $record->first_name . ' ' . $record->last_name)
                    ->searchable(['first_name', 'last_name']),

                Tables\Columns\TextColumn::make('national_code')
                    ->label('کد ملی')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('تلفن')
                    ->searchable(),

                Tables\Columns\TextColumn::make('degree_field')
                    ->label('رشته تحصیلی')
                    ->searchable(),

                Tables\Columns\TextColumn::make('gender')
                    ->label('جنسیت')
                    ->badge(),

                Tables\Columns\TextColumn::make('status')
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

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('نوع درخواست')
                    ->options(['manager' => 'مدیران', 'expert' => 'کارشناسان']),
                Tables\Filters\TernaryFilter::make('card_downloaded')
                    ->label('دریافت کارت آزمون')
                    ->placeholder('همه')
                    ->trueLabel('کارت گرفته‌اند')
                    ->falseLabel('کارت نگرفته‌اند')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('card_downloaded_at'),
                        false: fn ($query) => $query->whereNull('card_downloaded_at'),
                        blank: fn ($query) => $query,
                    ),
                Tables\Filters\SelectFilter::make('position_id')
                    ->label('پست درخواستی')
                    ->options(fn () => Position::pluck('title', 'id')),
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'pending' => 'در انتظار بررسی',
                        'reviewed' => 'بررسی‌شده',
                        'accepted' => 'پذیرفته‌شده',
                        'rejected' => 'رد‌شده',
                    ]),
                Tables\Filters\SelectFilter::make('gender')
                    ->label('جنسیت')
                    ->options(['مرد' => 'مرد', 'زن' => 'زن']),
                Tables\Filters\TernaryFilter::make('is_medical_field')
                    ->label('رشته پزشکی'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('مشاهده'),
                Tables\Actions\EditAction::make()->label('تغییر وضعیت'),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('download_resume')
                        ->label('دانلود رزومه')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->resume_path, 'رزومه-' . $record->tracking_code))
                        ->visible(fn (JobApplication $record) => filled($record->resume_path)),

                    Tables\Actions\Action::make('download_birth_cert')
                        ->label('دانلود تصویر شناسنامه')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->birth_cert_image_path, 'شناسنامه-' . $record->tracking_code))
                        ->visible(fn (JobApplication $record) => filled($record->birth_cert_image_path)),

                    Tables\Actions\Action::make('download_national_card')
                        ->label('دانلود تصویر کارت ملی')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->national_card_image_path, 'کارت-ملی-' . $record->tracking_code))
                        ->visible(fn (JobApplication $record) => filled($record->national_card_image_path)),

                    Tables\Actions\Action::make('download_degree')
                        ->label('دانلود مدرک تحصیلی')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->degree_image_path, 'مدرک-تحصیلی-' . $record->tracking_code))
                        ->visible(fn (JobApplication $record) => filled($record->degree_image_path)),

                    Tables\Actions\Action::make('download_military')
                        ->label('دانلود کارت پایان خدمت/معافیت')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->military_service_image_path, 'پایان-خدمت-' . $record->tracking_code))
                        ->visible(fn (JobApplication $record) => filled($record->military_service_image_path)),

                    Tables\Actions\Action::make('download_photo')
                        ->label('دانلود عکس ۳×۴')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->photo_path, 'عکس-' . $record->tracking_code . '.jpg'))
                        ->visible(fn (JobApplication $record) => filled($record->photo_path) && Storage::disk('local')->exists($record->photo_path)),

                    Tables\Actions\Action::make('download_medical_council')
                        ->label('دانلود گواهی نظام پزشکی')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (JobApplication $record) => Storage::disk('local')->download($record->medical_council_image_path, 'نظام-پزشکی-' . $record->tracking_code))
                        ->visible(fn (JobApplication $record) => filled($record->medical_council_image_path)),
                ])
                    ->label('مدارک')
                    ->icon('heroicon-o-folder')
                    ->color('gray'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJobApplications::route('/'),
            'view' => Pages\ViewJobApplication::route('/{record}'),
            'edit' => Pages\EditJobApplication::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
