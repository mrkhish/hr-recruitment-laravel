<?php

// این بخش را به انتهای فایل routes/web.php اضافه کنید

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

Route::get('/careers/resources/{index}', function (int $index) {
    $items = json_decode((string) Setting::get('job_application_closed_resources', '[]'), true) ?: [];
    $path = $items[$index]['file'] ?? null;

    abort_if(!$path || !Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->response($path, null, [
        'Content-Disposition' => 'inline',
    ]);
})->whereNumber('index')->name('careers.resource');
