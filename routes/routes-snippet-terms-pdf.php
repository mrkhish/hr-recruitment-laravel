<?php

// این بخش را به انتهای فایل routes/web.php اضافه کنید

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

Route::get('/careers/terms-pdf', function () {
    $path = Setting::get('job_application_terms_pdf');

    abort_if(!$path || !Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->download($path, 'شرایط-و-اطلاعات-ثبت-نام.pdf');
})->name('careers.terms-pdf');
