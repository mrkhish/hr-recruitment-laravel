<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فرم درخواست استخدام</title>

    {{-- Tailwind فقط برای این صفحه، از طریق CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- فونت وزیرمتن برای نمایش بهتر فارسی --}}
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">

    <style>
        html, body { margin: 0; padding: 0; }
        body { font-family: 'Vazirmatn', Tahoma, sans-serif; background-color: #fbf8f1; }
        [x-cloak] { display: none !important; }

        /* مخفی‌کردن اسم فایل و اطلاعات متادیتا که Filament RichEditor زیر تصاویر آپلودشده نمایش می‌دهد */
        .attachment__caption,
        .attachment__metadata-container { display: none !important; }
    </style>

    @livewireStyles
</head>
<body>

    @livewire('job-application-form')

    @livewireScripts
</body>
</html>
