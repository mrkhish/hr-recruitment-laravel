<?php

namespace App\Livewire;

use App\Models\JobApplication;
use App\Models\Position;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class JobApplicationForm extends Component
{
    use WithFileUploads;

    // آیا ثبت‌نام باز است یا بسته (از پنل مدیریت کنترل می‌شود)
    public bool $applicationsOpen = true;

    // لیست پست‌های شغلی که در حال حاضر ثبت‌نامشان باز است
    public Collection $openPositions;

    public string $position_id = '';

    // شرایط و اطلاعات لازم که باید قبل از فرم به کاربر نشان داده شود
    public string $termsContent = '';
    public ?string $termsPdfPath = null;
    public bool $termsAccepted = false;
    public bool $termsCheckbox = false;

    /** manager | expert | '' (هنوز انتخاب نشده) */
    public string $category = '';

    public const CATEGORIES = [
        'manager' => 'درخواست همکاری مدیران',
        'expert' => 'درخواست همکاری کارشناسان',
    ];

    private function categoryEnabled(string $cat): bool
    {
        return filter_var(Setting::get("job_application_{$cat}_enabled", true), FILTER_VALIDATE_BOOLEAN);
    }

    private function categoryTerms(string $cat): string
    {
        // اگر برای این دسته چیزی ثبت نشده، از متن قدیمی (قبل از جداسازی) استفاده می‌شود
        return (string) (Setting::get("job_application_terms_{$cat}", null) ?? Setting::get('job_application_terms', ''));
    }

    private function categoryPdf(string $cat): ?string
    {
        return (Setting::get("job_application_terms_pdf_{$cat}", null) ?? Setting::get('job_application_terms_pdf')) ?: null;
    }

    /** پست‌های باز مخصوص یک بخش (پست‌های بدون بخش در هر دو نمایش داده می‌شوند) */
    private function positionsFor(string $cat): Collection
    {
        return Position::where('is_open', true)
            ->where(fn ($q) => $q->where('category', $cat)->orWhereNull('category'))
            ->orderBy('title')
            ->get();
    }

    /** بخش فعال است و حداقل یک پست باز دارد */
    private function categoryAvailable(string $cat): bool
    {
        return $this->categoryEnabled($cat) && $this->positionsFor($cat)->isNotEmpty();
    }

    private function anyCategoryEnabled(): bool
    {
        return $this->categoryAvailable('manager') || $this->categoryAvailable('expert');
    }

    public function chooseCategory(string $cat): void
    {
        if (!array_key_exists($cat, self::CATEGORIES) || !$this->categoryAvailable($cat)) {
            return;
        }

        $this->category = $cat;
        $this->position_id = '';
        $this->termsContent = $this->categoryTerms($cat);
        $this->termsPdfPath = $this->categoryPdf($cat);
        $this->termsCheckbox = false;

        // اگر متنی ثبت نشده، نیازی به نمایش صفحه‌ی تایید نیست
        $this->termsAccepted = trim(strip_tags($this->termsContent)) === '';

        $this->dispatch('scroll-to-top');
    }

    public function backToCategories(): void
    {
        $this->category = '';
        $this->termsAccepted = false;
        $this->termsCheckbox = false;
        $this->dispatch('scroll-to-top');
    }

    public function mount(): void
    {
        $globalOpen = filter_var(Setting::get('job_applications_open', true), FILTER_VALIDATE_BOOLEAN);
        $this->openPositions = Position::where('is_open', true)->orderBy('title')->get();

        // ثبت‌نام فقط وقتی واقعاً «باز» حساب می‌شود که هم کلید سراسری باز باشد و هم حداقل یک پست باز وجود داشته باشد
        $this->applicationsOpen = $globalOpen && $this->openPositions->isNotEmpty() && $this->anyCategoryEnabled();
    }

    public function acceptTerms(): void
    {
        if (!$this->termsCheckbox) {
            return;
        }

        $this->termsAccepted = true;
        $this->dispatch('scroll-to-top');
    }

    // ================= ۱۵ فیلد اطلاعات فردی =================
    public string $first_name = '';
    public string $last_name = '';
    public string $national_code = '';
    public string $father_name = '';
    public string $id_number = '';
    public string $birth_place = '';
    public string $birth_day = '';    // روز تولد (شمسی)
    public string $birth_month = '';  // ماه تولد (شمسی)
    public string $birth_year = '';   // سال تولد (شمسی)
    public string $issue_place = '';
    public string $gender = '';
    public string $marital_status = '';
    public string $religion = '';
    public string $degree_field = '';
    public string $experience_skills = '';
    public string $address = '';
    public string $province = '';
    public string $phone = '';

    // نام ماه‌های شمسی برای نمایش در select
    public array $persianMonths = [
        1 => 'فروردین', 2 => 'اردیبهشت', 3 => 'خرداد', 4 => 'تیر',
        5 => 'مرداد', 6 => 'شهریور', 7 => 'مهر', 8 => 'آبان',
        9 => 'آذر', 10 => 'دی', 11 => 'بهمن', 12 => 'اسفند',
    ];

    // آیا رشته پزشکی/پیراپزشکی است
    public bool $is_medical_field = false;

    // ================= فایل‌های بارگذاری =================
    public $resume;                    // رزومه (pdf/doc/docx)
    public $birth_cert_image;          // تصویر صفحه اول شناسنامه
    public $national_card_image;       // تصویر کارت ملی
    public $degree_image;              // تصویر آخرین مدرک تحصیلی
    public $military_service_image;    // کارت پایان خدمت / معافیت (فقط آقایان)
    public $medical_council_image;     // گواهی نظام پزشکی (رشته‌های پزشکی)

    // ================= وضعیت موفقیت / خطا =================
    public bool $submitted = false;
    public string $trackingCode = '';
    public ?string $submitError = null;

    protected function rules(): array
    {
        $rules = [
            'position_id' => ['required', 'integer', function ($attribute, $value, $fail) {
                if (!$this->category || !$this->positionsFor($this->category)->contains('id', (int) $value)) {
                    $fail('پست انتخاب‌شده دیگر در دسترس نیست. لطفاً یکی از پست‌های فعال را انتخاب کنید.');
                }
            }],
            'first_name' => ['required', 'string', 'min:2', 'max:50'],
            'last_name' => ['required', 'string', 'min:2', 'max:50'],
            'national_code' => ['required', 'string', 'max:20',
                function ($attribute, $value, $fail) {
                    $existing = JobApplication::where('national_code', $value)->first();
                    if ($existing) {
                        $fail('شما قبلاً با این کد ملی ثبت‌نام کرده‌اید. کد پیگیری قبلی شما: ' . $existing->tracking_code);
                    }
                },
            ],
            'father_name' => ['required', 'string', 'max:50'],
            'id_number' => ['required', 'string', 'max:20'],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_day' => ['required', 'integer', 'min:1', 'max:31'],
            'birth_month' => ['required', 'integer', 'min:1', 'max:12'],
            'birth_year' => ['required', 'digits:4', 'integer', 'min:1300', 'max:1410'],
            'issue_place' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:مرد,زن'],
            'marital_status' => ['required', 'in:مجرد,متاهل'],
            'religion' => ['required', 'string', 'max:50'],
            'degree_field' => ['required', 'string', 'max:100'],
            'experience_skills' => ['nullable', 'string', 'max:3000'],
            'province' => ['required', 'string', \Illuminate\Validation\Rule::in(array_keys(\App\Support\IranProvinces::all()))],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'regex:/^0\d{9,10}$/'],

            'is_medical_field' => ['boolean'],

            // فایل‌های الزامی برای همه
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'birth_cert_image' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'national_card_image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:3072'],
            'degree_image' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ];

        // کارت پایان خدمت/معافیت فقط برای آقایان الزامی است
        if ($this->gender === 'مرد') {
            $rules['military_service_image'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'];
        } else {
            $rules['military_service_image'] = ['nullable'];
        }

        // گواهی نظام پزشکی فقط برای رشته‌های پزشکی/پیراپزشکی الزامی است
        if ($this->is_medical_field) {
            $rules['medical_council_image'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'];
        } else {
            $rules['medical_council_image'] = ['nullable'];
        }

        return $rules;
    }

    protected array $messages = [
        'position_id.required' => 'لطفاً پست مورد نظر خود را انتخاب کنید.',
        'first_name.required' => 'نام را وارد کنید.',
        'last_name.required' => 'نام خانوادگی را وارد کنید.',
        'national_code.required' => 'کد ملی را وارد کنید.',
        'father_name.required' => 'نام پدر را وارد کنید.',
        'id_number.required' => 'شماره شناسنامه را وارد کنید.',
        'birth_place.required' => 'محل تولد را وارد کنید.',
        'birth_day.required' => 'روز تولد را انتخاب کنید.',
        'birth_month.required' => 'ماه تولد را انتخاب کنید.',
        'birth_year.required' => 'سال تولد را وارد کنید.',
        'birth_year.digits' => 'سال تولد باید ۴ رقمی باشد (مثال: ۱۳۷۰).',
        'issue_place.required' => 'محل صدور را وارد کنید.',
        'gender.required' => 'جنسیت را انتخاب کنید.',
        'marital_status.required' => 'وضعیت تاهل را انتخاب کنید.',
        'religion.required' => 'مذهب را وارد کنید.',
        'degree_field.required' => 'رشته آخرین مدرک تحصیلی را وارد کنید.',
        'province.required' => 'استان محل آزمون/سکونت را انتخاب کنید.',
        'province.in' => 'استان انتخاب‌شده معتبر نیست.',
        'address.required' => 'نشانی محل سکونت را وارد کنید.',
        'phone.required' => 'شماره تلفن را وارد کنید.',
        'phone.regex' => 'شماره تلفن معتبر نیست.',

        'resume.required' => 'بارگذاری رزومه الزامی است.',
        'resume.mimes' => 'رزومه باید با فرمت pdf، doc یا docx باشد.',
        'resume.max' => 'حجم رزومه نباید بیشتر از ۵ مگابایت باشد.',

        'birth_cert_image.required' => 'بارگذاری تصویر صفحه اول شناسنامه الزامی است.',
        'birth_cert_image.mimes' => 'فایل شناسنامه باید تصویر (jpg، png) یا PDF باشد.',
        'birth_cert_image.max' => 'حجم تصویر شناسنامه نباید بیشتر از ۳ مگابایت باشد.',

        'national_card_image.required' => 'بارگذاری تصویر کارت ملی الزامی است.',
        'national_card_image.image' => 'فایل کارت ملی باید تصویر باشد.',
        'national_card_image.max' => 'حجم تصویر کارت ملی نباید بیشتر از ۳ مگابایت باشد.',

        'degree_image.required' => 'بارگذاری تصویر آخرین مدرک تحصیلی الزامی است.',
        'degree_image.mimes' => 'مدرک تحصیلی باید تصویر (jpg، png) یا PDF باشد.',
        'degree_image.max' => 'حجم فایل مدرک تحصیلی نباید بیشتر از ۳ مگابایت باشد.',

        'military_service_image.required' => 'بارگذاری تصویر کارت پایان خدمت یا معافیت الزامی است.',
        'military_service_image.mimes' => 'فایل باید تصویر (jpg، png) یا PDF باشد.',
        'military_service_image.max' => 'حجم فایل نباید بیشتر از ۳ مگابایت باشد.',

        'medical_council_image.required' => 'بارگذاری تصویر گواهی نظام پزشکی الزامی است.',
        'medical_council_image.mimes' => 'فایل باید تصویر (jpg، png) یا PDF باشد.',
        'medical_council_image.max' => 'حجم فایل نباید بیشتر از ۳ مگابایت باشد.',
    ];

    public function updatedGender(): void
    {
        // پاک‌سازی فیلد در صورت تغییر جنسیت به زن
        if ($this->gender !== 'مرد') {
            $this->military_service_image = null;
        }
    }

    public function updatedIsMedicalField(): void
    {
        if (!$this->is_medical_field) {
            $this->medical_council_image = null;
        }
    }

    public function submit(): void
    {
        $this->submitError = null;

        // چک امنیتی: حتی اگر کاربر با دستکاری درخواست بفرستد، وقتی ثبت‌نام بسته باشد ذخیره نمی‌شود
        $globalOpen = filter_var(Setting::get('job_applications_open', true), FILTER_VALIDATE_BOOLEAN);
        $this->openPositions = Position::where('is_open', true)->orderBy('title')->get();
        $this->applicationsOpen = $globalOpen && $this->openPositions->isNotEmpty() && $this->anyCategoryEnabled();

        if (!$this->applicationsOpen) {
            $this->submitError = 'در حال حاضر امکان ثبت درخواست همکاری وجود ندارد. درخواست همکاری متعاقباً اعلام خواهد شد.';

            return;
        }

        if (!array_key_exists($this->category, self::CATEGORIES) || !$this->categoryAvailable($this->category)) {
            $this->submitError = 'لطفاً ابتدا نوع درخواست همکاری (مدیران یا کارشناسان) را انتخاب کنید.';

            return;
        }

        if (!$this->termsAccepted) {
            $this->submitError = 'لطفاً ابتدا شرایط و اطلاعات ثبت‌نام را مطالعه و تایید کنید.';

            return;
        }

        $validated = $this->validate();

        try {
            DB::transaction(function () use ($validated) {
                $trackingCode = JobApplication::generateTrackingCode();

                $resumePath = $this->resume->store('applications/resume', 'local');
                $birthCertPath = $this->birth_cert_image->store('applications/birth-cert', 'local');
                $nationalCardPath = $this->national_card_image->store('applications/national-card', 'local');
                $degreePath = $this->degree_image->store('applications/degree', 'local');
                $militaryPath = $this->military_service_image
                    ? $this->military_service_image->store('applications/military', 'local')
                    : null;
                $medicalPath = $this->medical_council_image
                    ? $this->medical_council_image->store('applications/medical-council', 'local')
                    : null;

                JobApplication::create([
                    'tracking_code' => $trackingCode,
                    'position_id' => $validated['position_id'],
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'national_code' => $validated['national_code'],
                    'father_name' => $validated['father_name'],
                    'id_number' => $validated['id_number'],
                    'birth_place' => $validated['birth_place'],
                    'birth_date' => sprintf('%04d/%02d/%02d', $validated['birth_year'], $validated['birth_month'], $validated['birth_day']),
                    'issue_place' => $validated['issue_place'],
                    'gender' => $validated['gender'],
                    'marital_status' => $validated['marital_status'],
                    'religion' => $validated['religion'],
                    'degree_field' => $validated['degree_field'],
                    'experience_skills' => $validated['experience_skills'] ?? null,
                    'address' => $validated['address'],
                    'province' => $validated['province'],
                    'category' => $this->category,
                    'phone' => $validated['phone'],
                    'is_medical_field' => $this->is_medical_field,
                    'resume_path' => $resumePath,
                    'birth_cert_image_path' => $birthCertPath,
                    'national_card_image_path' => $nationalCardPath,
                    'degree_image_path' => $degreePath,
                    'military_service_image_path' => $militaryPath,
                    'medical_council_image_path' => $medicalPath,
                ]);

                $this->trackingCode = $trackingCode;
            });
        } catch (Throwable $e) {
            report($e);

            $this->submitError = 'متاسفانه در ثبت درخواست شما مشکلی پیش آمد. لطفاً دوباره تلاش کنید یا با پشتیبانی تماس بگیرید. (کد خطا: ' . substr(md5($e->getMessage()), 0, 6) . ')';

            return;
        }

        $this->submitted = true;
        $this->dispatch('scroll-to-top');

        $this->reset([
            'position_id', 'first_name', 'last_name', 'national_code', 'father_name', 'id_number',
            'birth_place', 'birth_day', 'birth_month', 'birth_year', 'issue_place', 'gender', 'marital_status',
            'religion', 'degree_field', 'experience_skills', 'address', 'province', 'phone',
            'is_medical_field', 'resume', 'birth_cert_image', 'national_card_image',
            'degree_image', 'military_service_image', 'medical_council_image',
        ]);
    }

    public function resetForm(): void
    {
        $this->submitted = false;
        $this->trackingCode = '';
        $this->submitError = null;
        $this->dispatch('scroll-to-top');
    }

    public function render()
    {
        $closedResources = [];
        if (!$this->applicationsOpen) {
            foreach (json_decode((string) Setting::get('job_application_closed_resources', '[]'), true) ?: [] as $i => $r) {
                if (!empty($r['file'])) {
                    $ext = strtolower(pathinfo($r['file'], PATHINFO_EXTENSION));
                    $closedResources[] = [
                        'title' => $r['title'] ?? 'فایل',
                        'url' => route('careers.resource', $i),
                        'is_image' => in_array($ext, ['jpg', 'jpeg', 'png', 'webp']),
                    ];
                }
            }
        }

        return view('livewire.job-application-form', [
            'provinces' => \App\Support\IranProvinces::all(),
            'categories' => collect(self::CATEGORIES)->map(fn ($title, $key) => ['title' => $title, 'enabled' => $this->categoryAvailable($key)])->all(),
            'categoryPositions' => $this->category ? $this->positionsFor($this->category) : collect(),
            'closedNotice' => $this->applicationsOpen ? '' : (string) Setting::get('job_application_closed_notice', ''),
            'closedResources' => $closedResources,
        ]);
    }
}
