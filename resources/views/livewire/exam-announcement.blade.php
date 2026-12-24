<div dir="rtl" class="min-h-screen md:py-10 md:px-4" style="font-family: 'Vazirmatn', Tahoma, sans-serif; background: linear-gradient(180deg, #fffdf8 0%, #f6f0e2 100%);">

    {{-- کادر طلایی خط‌چین دور صفحه --}}
    <div class="max-w-3xl mx-auto bg-white md:rounded-3xl border-[3px] border-dashed border-[#c9a24a] shadow-xl shadow-amber-100/60 p-3 md:p-4 min-h-screen md:min-h-0">
        <div class="md:rounded-2xl p-3 md:p-5">

            {{-- بنر: عکس جلسه‌ی آزمون (کم‌رنگ) + لوگوی سازمان --}}
            <div class="relative overflow-hidden rounded-2xl mb-7 h-44 md:h-52 border border-[#efe3c2]">
                <img src="{{ asset('images/exam-banner.png') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-40" style="filter: blur(1px) saturate(.85);">
                <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(255,253,248,.55) 0%, rgba(255,253,248,.80) 100%);"></div>
                <div class="relative h-full flex items-center justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-24 md:h-28 w-auto mix-blend-multiply">
                </div>
            </div>

            @if (!$enabled)
                <div class="text-center py-12">
                    <h2 class="text-xl font-bold text-[#1b2a4e] mb-2">اطلاعیه‌ای برای نمایش وجود ندارد</h2>
                    <p class="text-[#6b7490] text-sm">لطفاً بعداً دوباره مراجعه کنید.</p>
                </div>
            @else
                <h1 class="text-2xl font-extrabold text-[#1b2a4e] mb-5 text-center">اطلاعیه آزمون</h1>

                <div class="max-w-none text-[#3a4668] leading-8 [&_img]:max-w-full [&_img]:rounded-lg [&_a]:text-[#b8892b] [&_ul]:list-disc [&_ol]:list-decimal [&_ul]:pr-6 [&_ol]:pr-6">
                    {!! $announcement !!}
                </div>

                <div class="grid sm:grid-cols-2 gap-3 mt-8">
                    <button type="button" wire:click="show('card')"
                        class="rounded-2xl py-3 px-4 font-medium transition {{ $panel === 'card' ? 'bg-gradient-to-br from-[#1b2a4e] to-[#2c3f73] text-white shadow-lg' : 'bg-[#fffdf8] border-2 border-[#e6d3a3] text-[#1b2a4e] hover:border-[#c9a24a]' }}">
                        دریافت کارت ورود به جلسه
                    </button>
                    <button type="button" wire:click="show('resources')"
                        class="rounded-2xl py-3 px-4 font-medium transition {{ $panel === 'resources' ? 'bg-gradient-to-br from-[#1b2a4e] to-[#2c3f73] text-white shadow-lg' : 'bg-[#fffdf8] border-2 border-[#e6d3a3] text-[#1b2a4e] hover:border-[#c9a24a]' }}">
                        منابع آزمون
                    </button>
                </div>

                @if ($panel === 'card')
                    <div class="mt-5 rounded-2xl border border-[#efe3c2] bg-[#fffdf8] p-5">
                        <label class="block text-sm font-medium text-[#3a4668] mb-2">کد ملی ثبت‌نام‌شده</label>
                        <input type="text" wire:model="national_code" wire:keydown.enter="downloadCard" inputmode="numeric" dir="ltr"
                            class="w-full rounded-xl border border-[#e3d9bf] px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#c9a24a]/30 focus:border-[#c9a24a]">

                        <label class="block text-sm font-medium text-[#3a4668] mt-4 mb-2">عکس ۳×۴ (اختیاری — jpg یا png)</label>
                        <div wire:ignore
                            x-data="{
                                err: null, preview: null,
                                reset() { this.preview = null; this.err = null; if ($refs.f) $refs.f.value = ''; },
                                pick(e) {
                                    this.err = null;
                                    const f = e.target.files && e.target.files[0];
                                    if (!f) return;
                                    const okType = /^image\/(jpeg|png)$/.test(f.type) || /\.(jpe?g|png)$/i.test(f.name);
                                    if (!okType) { this.err = 'فرمت عکس معتبر نیست. فقط فرمت‌های jpg و png پذیرفته می‌شود.'; this.preview = null; e.target.value = ''; $wire.set('photoData', null, false); return; }
                                    if (f.size > 15 * 1024 * 1024) { this.err = 'حجم عکس بیش از حد بزرگ است. عکس کوچک‌تری انتخاب کنید.'; this.preview = null; e.target.value = ''; $wire.set('photoData', null, false); return; }
                                    const url = URL.createObjectURL(f);
                                    const img = new Image();
                                    img.onload = () => {
                                        // برش مرکزی به نسبت ۳×۴ و فشرده‌سازی در خود مرورگر
                                        const W = 450, H = 600, ratio = W / H;
                                        let sw = img.naturalWidth, sh = img.naturalHeight, sx = 0, sy = 0;
                                        if (sw / sh > ratio) { const nw = sh * ratio; sx = (sw - nw) / 2; sw = nw; } else { const nh = sw / ratio; sy = (sh - nh) / 2; sh = nh; }
                                        const c = document.createElement('canvas'); c.width = W; c.height = H;
                                        const ctx = c.getContext('2d');
                                        ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, W, H);
                                        ctx.drawImage(img, sx, sy, sw, sh, 0, 0, W, H);
                                        const data = c.toDataURL('image/jpeg', 0.88);
                                        this.preview = data;
                                        $wire.set('photoData', data, false);
                                        URL.revokeObjectURL(url);
                                    };
                                    img.onerror = () => { this.err = 'فایل انتخابی تصویر معتبر نیست. عکس دیگری با فرمت jpg یا png انتخاب کنید.'; this.preview = null; e.target.value = ''; $wire.set('photoData', null, false); URL.revokeObjectURL(url); };
                                    img.src = url;
                                }
                            }"
                            x-on:photo-reset.window="reset()">
                            <label class="flex items-center gap-3 border-2 border-dashed border-[#e0cd96] hover:border-[#c9a24a] rounded-xl p-3 cursor-pointer bg-white">
                                <template x-if="preview">
                                    <span class="flex items-center gap-3">
                                        <img :src="preview" class="h-16 rounded-lg object-cover">
                                        <span class="text-xs text-[#6b7490]">تغییر عکس</span>
                                    </span>
                                </template>
                                <template x-if="!preview">
                                    <span class="text-xs text-[#6b7490]">برای انتخاب عکس کلیک کنید</span>
                                </template>
                                <input type="file" x-ref="f" x-on:change="pick($event)" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="hidden">
                            </label>
                            <div x-show="err" x-cloak x-text="err" class="text-red-500 text-xs mt-1"></div>
                        </div>

                        @if ($cardError)
                            <div class="mt-3 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm p-3">{{ $cardError }}</div>
                        @endif
                        <button type="button" wire:click="downloadCard" wire:loading.attr="disabled"
                            class="mt-4 w-full rounded-xl bg-gradient-to-br from-[#1b2a4e] to-[#2c3f73] hover:opacity-95 text-white py-2.5 font-medium shadow-lg shadow-[#1b2a4e]/20">
                            <span wire:loading.remove wire:target="downloadCard">دانلود کارت (PDF)</span>
                            <span wire:loading wire:target="downloadCard">در حال آماده‌سازی...</span>
                        </button>
                    </div>
                @elseif ($panel === 'resources')
                    <div class="mt-5 rounded-2xl border border-[#efe3c2] bg-[#fffdf8] p-5">
                        @if (trim(strip_tags($resourcesText)) === '' && !count($resources))
                            <p class="text-[#6b7490] text-sm">هنوز منبعی بارگذاری نشده است.</p>
                        @endif

                        @if (trim(strip_tags($resourcesText)) !== '')
                            <div class="text-[#3a4668] leading-8 [&_img]:max-w-full [&_img]:rounded-lg [&_a]:text-[#b8892b] [&_ul]:list-disc [&_ol]:list-decimal [&_ul]:pr-6 [&_ol]:pr-6">{!! $resourcesText !!}</div>
                        @endif

                        @if (count($resources))
                            <ul class="mt-4 space-y-3">
                                @foreach ($resources as $res)
                                    <li class="rounded-xl border border-[#efe3c2] bg-white p-3">
                                        <a href="{{ $res['url'] }}" target="_blank" class="text-[#b8892b] text-sm font-medium">{{ $res['title'] }} {{ $res['is_image'] ? '(تصویر)' : '(PDF)' }}</a>
                                        @if ($res['is_image'])
                                            <a href="{{ $res['url'] }}" target="_blank"><img src="{{ $res['url'] }}" alt="{{ $res['title'] }}" class="mt-2 rounded-lg max-h-72 mx-auto"></a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
