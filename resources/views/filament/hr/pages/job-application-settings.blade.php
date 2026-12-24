<x-filament-panels::page>
    <div class="rounded-2xl border p-6 mb-6 {{ $isOpen ? 'bg-success-50 border-success-200' : 'bg-danger-50 border-danger-200' }}">
        <div class="flex items-center gap-3">
            @if ($isOpen)
                <x-heroicon-o-check-circle class="w-8 h-8 text-success-600" />
            @else
                <x-heroicon-o-x-circle class="w-8 h-8 text-danger-600" />
            @endif

            <h2 class="text-lg font-bold {{ $isOpen ? 'text-success-700' : 'text-danger-700' }}">
                @if ($isOpen)
                    وضعیت فعلی: باز — کاربران می‌توانند ثبت‌نام کنند
                @else
                    وضعیت فعلی: بسته — فرم برای عموم نمایش داده نمی‌شود
                @endif
            </h2>
        </div>

        <p class="mt-4 text-gray-600 text-sm leading-6">
            وقتی ثبت‌نام «بسته» باشد، به‌جای فرم درخواست همکاری، این پیام به کاربران نمایش داده می‌شود:
            <br>
            <span class="italic font-medium">«درخواست همکاری متعاقباً اعلام خواهد شد.»</span>
        </p>

        <p class="mt-2 text-gray-500 text-xs">
            هر وقت خواستید نیرو جذب کنید، از دکمه‌ی بالای همین صفحه دوباره «شروع ثبت‌نام» را بزنید.
        </p>
    </div>

    <div class="rounded-2xl border border-gray-200 p-6">
        <h3 class="text-base font-bold text-gray-700 mb-1">اطلاعیه‌ی مدیران و کارشناسان</h3>
        <p class="text-gray-500 text-xs mb-4">متقاضی ابتدا یکی از دو بخش «مدیران» یا «کارشناسان» را انتخاب می‌کند، اطلاعیه‌ی همان بخش را می‌بیند و پس از تأیید به فرم ثبت‌نام می‌رود. هر بخش را می‌توانید جداگانه فعال یا غیرفعال کنید.</p>

        <div>
            {{ $this->form }}
        </div>
    </div>
</x-filament-panels::page>
