<?php

namespace App\Filament\Hr\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class JobApplicationSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationLabel = 'وضعیت ثبت‌نام';

    protected static ?string $title = 'مدیریت فرم درخواست همکاری';

    protected static ?string $slug = 'job-application-settings';

    protected static string $view = 'filament.hr.pages.job-application-settings';

    public bool $isOpen = true;

    public ?array $data = [];

    public function mount(): void
    {
        $this->isOpen = filter_var(Setting::get('job_applications_open', true), FILTER_VALIDATE_BOOLEAN);

        $this->form->fill([
            'managerEnabled' => filter_var(Setting::get('job_application_manager_enabled', true), FILTER_VALIDATE_BOOLEAN),
            'managerTerms' => Setting::get('job_application_terms_manager', null) ?? Setting::get('job_application_terms', ''),
            'managerPdf' => (Setting::get('job_application_terms_pdf_manager', null) ?? Setting::get('job_application_terms_pdf')) ?: null,
            'expertEnabled' => filter_var(Setting::get('job_application_expert_enabled', true), FILTER_VALIDATE_BOOLEAN),
            'expertTerms' => Setting::get('job_application_terms_expert', null) ?? Setting::get('job_application_terms', ''),
            'expertPdf' => (Setting::get('job_application_terms_pdf_expert', null) ?? Setting::get('job_application_terms_pdf')) ?: null,
            'closedNotice' => Setting::get('job_application_closed_notice', ''),
            'closedResources' => json_decode((string) Setting::get('job_application_closed_resources', '[]'), true) ?: [],
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('اطلاعیه مدیران')
                    ->description('این اطلاعیه وقتی متقاضی روی «درخواست همکاری مدیران» کلیک کند، قبل از فرم ثبت‌نام نمایش داده می‌شود.')
                    ->schema([
                        Toggle::make('managerEnabled')
                            ->label('این بخش برای عموم فعال باشد'),
                        RichEditor::make('managerTerms')
                            ->label('متن اطلاعیه و شرایط')
                            ->helperText('اگر خالی بگذارید، پس از انتخاب این بخش، فرم مستقیماً نمایش داده می‌شود.')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('terms-images')
                            ->fileAttachmentsVisibility('public')
                            ->columnSpanFull(),
                        FileUpload::make('managerPdf')
                            ->label('فایل PDF اطلاعیه (اختیاری)')
                            ->disk('local')
                            ->directory('settings/terms-pdf')
                            ->visibility('private')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(5120)
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('اطلاعیه کارشناسان')
                    ->description('این اطلاعیه وقتی متقاضی روی «درخواست همکاری کارشناسان» کلیک کند، قبل از فرم ثبت‌نام نمایش داده می‌شود.')
                    ->schema([
                        Toggle::make('expertEnabled')
                            ->label('این بخش برای عموم فعال باشد'),
                        RichEditor::make('expertTerms')
                            ->label('متن اطلاعیه و شرایط')
                            ->helperText('اگر خالی بگذارید، پس از انتخاب این بخش، فرم مستقیماً نمایش داده می‌شود.')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('terms-images')
                            ->fileAttachmentsVisibility('public')
                            ->columnSpanFull(),
                        FileUpload::make('expertPdf')
                            ->label('فایل PDF اطلاعیه (اختیاری)')
                            ->disk('local')
                            ->directory('settings/terms-pdf')
                            ->visibility('private')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(5120)
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('اطلاعات صفحه «ثبت‌نام بسته است»')
                    ->description('وقتی ثبت‌نام بسته باشد، این توضیحات و فایل‌ها (مثلاً منابع آزمون) در همان صفحه به عموم نمایش داده می‌شود.')
                    ->schema([
                        Textarea::make('closedNotice')
                            ->label('توضیحات')
                            ->rows(5)
                            ->placeholder('هر توضیحی که می‌خواهید به بازدیدکنندگان نشان داده شود...')
                            ->columnSpanFull(),

                        Repeater::make('closedResources')
                            ->label('منابع و فایل‌ها (PDF یا تصویر)')
                            ->addActionLabel('افزودن فایل')
                            ->schema([
                                TextInput::make('title')
                                    ->label('عنوان')
                                    ->required()
                                    ->maxLength(150),
                                FileUpload::make('file')
                                    ->label('فایل')
                                    ->disk('local')
                                    ->directory('settings/closed-resources')
                                    ->visibility('private')
                                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(10240)
                                    ->downloadable()
                                    ->openable()
                                    ->required(),
                            ])
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggle')
                ->label($this->isOpen ? 'بستن ثبت‌نام' : 'شروع ثبت‌نام')
                ->color($this->isOpen ? 'danger' : 'success')
                ->icon($this->isOpen ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                ->requiresConfirmation()
                ->modalHeading($this->isOpen ? 'ثبت‌نام بسته شود؟' : 'ثبت‌نام باز شود؟')
                ->modalDescription($this->isOpen
                    ? 'با بستن، به‌جای فرم، پیام «درخواست همکاری متعاقباً اعلام خواهد شد» به کاربران نمایش داده می‌شود.'
                    : 'با باز کردن، فرم درخواست همکاری دوباره برای عموم قابل‌دسترس می‌شود.')
                ->modalSubmitActionLabel('بله، مطمئنم')
                ->action(function () {
                    $this->isOpen = !$this->isOpen;
                    Setting::set('job_applications_open', $this->isOpen ? '1' : '0');

                    Notification::make()
                        ->title($this->isOpen ? 'فرم ثبت‌نام باز شد' : 'فرم ثبت‌نام بسته شد')
                        ->success()
                        ->send();
                }),

            Action::make('saveTerms')
                ->label('ذخیره تنظیمات')
                ->icon('heroicon-o-check')
                ->color('primary')
                ->action(function () {
                    $state = $this->form->getState();
                    foreach (['manager', 'expert'] as $cat) {
                        Setting::set("job_application_{$cat}_enabled", !empty($state[$cat . 'Enabled']) ? '1' : '0');
                        Setting::set("job_application_terms_{$cat}", $state[$cat . 'Terms'] ?? '');
                        Setting::set("job_application_terms_pdf_{$cat}", $state[$cat . 'Pdf'] ?? '');
                    }
                    Setting::set('job_application_closed_notice', $state['closedNotice'] ?? '');
                    Setting::set('job_application_closed_resources', json_encode(array_values($state['closedResources'] ?? []), JSON_UNESCAPED_UNICODE));

                    Notification::make()
                        ->title('تنظیمات ذخیره شد')
                        ->success()
                        ->send();
                }),
        ];
    }
}
