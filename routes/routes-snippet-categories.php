<?php

// این بخش را به انتهای فایل routes/web.php اضافه کنید
// (مسیر قدیمی careers.terms-pdf را می‌توانید نگه دارید یا پاک کنید)

use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/careers/terms-pdf/{category}', function (string $category) {
    abort_unless(in_array($category, ['manager', 'expert'], true), 404);

    $path = Setting::get("job_application_terms_pdf_{$category}", null) ?? Setting::get('job_application_terms_pdf');

    abort_if(!$path || !Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->download($path, 'اطلاعیه-' . ($category === 'manager' ? 'مدیران' : 'کارشناسان') . '.pdf');
})->name('careers.terms-pdf-cat');
