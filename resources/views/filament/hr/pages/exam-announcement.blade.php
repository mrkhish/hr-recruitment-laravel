<x-filament-panels::page>
    <p class="text-sm text-gray-500">
        صفحه‌ی عمومی اطلاعیه: <span dir="ltr" class="font-mono">/careers/exam</span> —
        کارت ورود به جلسه فقط برای متقاضیانی با وضعیت «پذیرفته‌شده» صادر می‌شود.
    </p>
    @php($stats = $this->getStats())
    <div class="grid grid-cols-3 gap-3">
        <div class="rounded-xl border border-gray-200 p-4 text-center">
            <div class="text-2xl font-bold">{{ $stats['accepted'] }}</div>
            <div class="text-xs text-gray-500 mt-1">پذیرفته‌شده</div>
        </div>
        <div class="rounded-xl border border-success-200 bg-success-50 p-4 text-center">
            <div class="text-2xl font-bold text-success-700">{{ $stats['downloaded'] }}</div>
            <div class="text-xs text-gray-500 mt-1">کارت آزمون گرفته‌اند (شرکت‌کننده‌ی احتمالی)</div>
        </div>
        <div class="rounded-xl border border-gray-200 p-4 text-center">
            <div class="text-2xl font-bold">{{ $stats['remaining'] }}</div>
            <div class="text-xs text-gray-500 mt-1">هنوز کارت نگرفته‌اند</div>
        </div>
    </div>

    {{ $this->form }}
</x-filament-panels::page>
