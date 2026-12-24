<?php

namespace App\Filament\Hr\Pages;

use App\Models\Setting;
use App\Support\IranProvinces;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ExamAnnouncementSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationLabel = 'اطلاعیه و کارت آزمون';
    protected static ?string $title = 'اطلاعیه آزمون و کارت ورود به جلسه';
    protected static ?string $slug = 'exam-announcement';
    protected static string $view = 'filament.hr.pages.exam-announcement';

    public ?array $data = [];

    public function getStats(): array
    {
        $accepted = \App\Models\JobApplication::where('status', 'accepted')->count();
        $downloaded = \App\Models\JobApplication::where('status', 'accepted')->whereNotNull('card_downloaded_at')->count();

        return [
            'accepted' => $accepted,
            'downloaded' => $downloaded,
            'remaining' => $accepted - $downloaded,
        ];
    }

    public function mount(): void
    {
        $this->form->fill([
            'exam_enabled' => filter_var(Setting::get('exam_enabled', false), FILTER_VALIDATE_BOOLEAN),
            'exam_announcement' => Setting::get('exam_announcement', ''),
            'exam_date' => Setting::get('exam_date', ''),
            'exam_time' => Setting::get('exam_time', ''),
            'exam_default_location' => Setting::get('exam_default_location', ''),
            'exam_locations' => json_decode((string) Setting::get('exam_locations', '[]'), true) ?: [],
            'exam_resources_text' => Setting::get('exam_resources_text', ''),
            'exam_resources_files' => json_decode((string) Setting::get('exam_resources_files', '[]'), true) ?: [],
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Section::make('اطلاعیه')->schema([
                \Filament\Forms\Components\Toggle::make('exam_enabled')
                    ->label('صفحه اطلاعیه آزمون برای عموم فعال باشد'),
                RichEditor::make('exam_announcement')
                    ->label('متن اطلاعیه و شرایط آزمون')
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('exam-images')
                    ->fileAttachmentsVisibility('public')
                    ->columnSpanFull(),
            ]),

            Section::make('زمان و مکان آزمون (روی کارت‌ها درج می‌شود)')->schema([
                TextInput::make('exam_date')->label('تاریخ آزمون (اختیاری)')->placeholder('مثلاً ۱۴۰۵/۰۹/۱۵'),
                TextInput::make('exam_time')
                    ->label('ساعت آزمون')
                    ->helperText('با تغییر این مقدار، روی همه‌ی کارت‌ها (حتی کارت‌های قبلاً صادرشده، در دانلود بعدی) اعمال می‌شود.')
                    ->placeholder('مثلاً ۰۹:۰۰'),
                Textarea::make('exam_default_location')
                    ->label('محل پیش‌فرض آزمون')
                    ->helperText('برای متقاضیانی که استانشان در لیست پایین نیست.')
                    ->rows(2)->columnSpanFull(),
                Repeater::make('exam_locations')
                    ->label('محل آزمون به تفکیک استان')
                    ->addActionLabel('افزودن استان')
                    ->schema([
                        Select::make('province')->label('استان')->options(IranProvinces::all())->searchable()->required(),
                        Textarea::make('location')->label('نشانی محل آزمون')->rows(2)->required(),
                    ])
                    ->defaultItems(0)->columnSpanFull(),
            ])->columns(2),

            Section::make('منابع آزمون')->schema([
                RichEditor::make('exam_resources_text')
                    ->label('متن منابع (اختیاری)')
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('exam-images')
                    ->fileAttachmentsVisibility('public')
                    ->columnSpanFull(),
                Repeater::make('exam_resources_files')
                    ->label('فایل منابع (PDF یا تصویر)')
                    ->addActionLabel('افزودن فایل')
                    ->schema([
                        TextInput::make('title')->label('عنوان')->required()->maxLength(150),
                        FileUpload::make('file')->label('فایل')
                            ->disk('local')->directory('settings/exam-resources')->visibility('private')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)->downloadable()->openable()->required(),
                    ])->defaultItems(0)->columnSpanFull(),
            ]),
        ])->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('ذخیره')
                ->icon('heroicon-o-check')
                ->action(function () {
                    $s = $this->form->getState();

                    Setting::set('exam_enabled', !empty($s['exam_enabled']) ? '1' : '0');
                    Setting::set('exam_announcement', $s['exam_announcement'] ?? '');
                    Setting::set('exam_date', $s['exam_date'] ?? '');
                    Setting::set('exam_time', $s['exam_time'] ?? '');
                    Setting::set('exam_default_location', $s['exam_default_location'] ?? '');
                    Setting::set('exam_locations', json_encode(array_values($s['exam_locations'] ?? []), JSON_UNESCAPED_UNICODE));
                    Setting::set('exam_resources_text', $s['exam_resources_text'] ?? '');
                    Setting::set('exam_resources_files', json_encode(array_values($s['exam_resources_files'] ?? []), JSON_UNESCAPED_UNICODE));

                    Notification::make()->title('ذخیره شد')->success()->send();
                }),
        ];
    }
}
