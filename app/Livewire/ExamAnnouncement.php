<?php

namespace App\Livewire;

use App\Models\JobApplication;
use App\Models\Setting;
use App\Services\ExamCardPdf;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class ExamAnnouncement extends Component
{
    public string $panel = '';          // '', 'card', 'resources'
    public string $national_code = '';
    public ?string $cardError = null;

    /** عکس ۳×۴ که مرورگر برش داده و به‌صورت data-URL (JPEG) می‌فرستد؛ بدون آپلود فایل Livewire */
    public ?string $photoData = null;

    private const PHOTO_MAX_BYTES = 2 * 1024 * 1024;

    public function show(string $panel): void
    {
        $this->panel = $this->panel === $panel ? '' : $panel;
        $this->cardError = null;
    }

    public function downloadCard()
    {
        $this->cardError = null;
        $code = trim(strtr($this->national_code, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
        ]));

        if ($code === '' || !preg_match('/^\d{5,20}$/', $code)) {
            $this->cardError = 'کد ملی را به‌صورت عدد وارد کنید.';
            return null;
        }

        $key = 'exam-card:' . request()->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $this->cardError = 'تعداد تلاش‌ها زیاد است. چند دقیقه بعد دوباره امتحان کنید.';
            return null;
        }
        RateLimiter::hit($key, 300);

        // اگر یک کد ملی چند ثبت‌نام دارد، رکورد «پذیرفته‌شده» اولویت دارد
        $apps = JobApplication::where('national_code', $code)->latest('id')->get();
        $app = $apps->firstWhere('status', 'accepted') ?? $apps->first();

        if (!$app) {
            $this->cardError = 'با این کد ملی ثبت‌نامی پیدا نشد.';
            return null;
        }

        if ($app->status !== 'accepted') {
            $this->cardError = 'ثبت‌نام شما هنوز در وضعیت «پذیرفته‌شده» نیست و امکان صدور کارت وجود ندارد.';
            return null;
        }

        // عکس ۳×۴ (اختیاری)؛ در مرورگر به نسبت ۳×۴ برش و فشرده شده است
        if ($this->photoData) {
            $jpeg = $this->decodePhoto($this->photoData);

            if ($jpeg === null) {
                $this->cardError = 'عکس انتخاب‌شده معتبر نیست. عکس دیگری با فرمت jpg یا png انتخاب کنید یا بدون عکس ادامه دهید.';
                $this->photoData = null;
                $this->dispatch('photo-reset');
                return null;
            }

            try {
                if (Schema::hasColumn('job_applications', 'photo_path')) {
                    $path = 'applications/photo/' . $app->id . '.jpg';
                    Storage::disk('local')->put($path, $jpeg);
                    $app->update(['photo_path' => $path]);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $pdf = ExamCardPdf::make($app->fresh());

        // ثبت دریافت کارت (برای آمار پنل). اگر ستون‌ها هنوز ساخته نشده‌اند، دانلود کارت متوقف نمی‌شود.
        try {
            if (Schema::hasColumn('job_applications', 'card_downloaded_at')) {
                $app->card_downloaded_at = $app->card_downloaded_at ?? now();
                $app->card_download_count = (int) $app->card_download_count + 1;
                $app->save();
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->streamDownload(fn () => print($pdf), 'exam-card-' . $app->tracking_code . '.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /** data-URL را بررسی و به JPEG استاندارد ۳×۴ تبدیل می‌کند؛ در صورت نامعتبر بودن null */
    private function decodePhoto(string $dataUrl): ?string
    {
        if (!preg_match('#^data:image/(jpeg|png);base64,([A-Za-z0-9+/=]+)$#', $dataUrl, $m)) {
            return null;
        }

        $binary = base64_decode($m[2], true);
        if ($binary === false || strlen($binary) > self::PHOTO_MAX_BYTES) {
            return null;
        }

        $info = @getimagesizefromstring($binary);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true) || $info[0] > 4000 || $info[1] > 4000) {
            return null;
        }

        try {
            return ExamCardPdf::cropPhoto($binary);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** تبدیل ارقام لاتین به فارسی؛ فقط در متن (نه داخل تگ‌ها و نه در موجودیت‌هایی مثل &#39;) */
    private function fa(string $html): string
    {
        $map = ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹'];

        return (string) preg_replace_callback('/(<[^>]*>)|([^<]+)/u', function ($m) use ($map) {
            if (($m[1] ?? '') !== '') {
                return $m[1];
            }
            $parts = preg_split('/(&#?\w+;)/u', $m[2], -1, PREG_SPLIT_DELIM_CAPTURE);
            foreach ($parts as $i => $part) {
                if ($i % 2 === 0) {
                    $parts[$i] = strtr($part, $map);
                }
            }

            return implode('', $parts);
        }, $html);
    }

    public function render()
    {
        $resources = [];
        foreach (json_decode((string) Setting::get('exam_resources_files', '[]'), true) ?: [] as $i => $r) {
            if (!empty($r['file'])) {
                $ext = strtolower(pathinfo($r['file'], PATHINFO_EXTENSION));
                $resources[] = [
                    'title' => $this->fa((string) ($r['title'] ?? 'فایل')),
                    'url' => route('careers.exam-resource', $i),
                    'is_image' => in_array($ext, ['jpg', 'jpeg', 'png', 'webp']),
                ];
            }
        }

        return view('livewire.exam-announcement', [
            'enabled' => filter_var(Setting::get('exam_enabled', false), FILTER_VALIDATE_BOOLEAN),
            'announcement' => $this->fa((string) Setting::get('exam_announcement', '')),
            'resourcesText' => $this->fa((string) Setting::get('exam_resources_text', '')),
            'resources' => $resources,
        ]);
    }
}
