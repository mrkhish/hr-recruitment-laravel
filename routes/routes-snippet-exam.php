<?php

// این بخش را به انتهای فایل routes/web.php اضافه کنید

use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::view('/careers/exam', 'careers-exam')->name('careers.exam');

Route::get('/careers/exam/resources/{index}', function (int $index) {
    $items = json_decode((string) Setting::get('exam_resources_files', '[]'), true) ?: [];
    $path = $items[$index]['file'] ?? null;

    abort_if(!$path || !Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->response($path, null, ['Content-Disposition' => 'inline']);
})->whereNumber('index')->name('careers.exam-resource');

// نمایش عکس ۳×۴ متقاضی فقط برای کاربران HR
Route::middleware(['web', 'auth'])->get('/hr-files/photo/{application}', function (\App\Models\JobApplication $application) {
    abort_unless(auth()->user()?->is_hr, 403);
    abort_unless($application->photo_path && Storage::disk('local')->exists($application->photo_path), 404);

    return Storage::disk('local')->response($application->photo_path);
})->name('hr.photo');
