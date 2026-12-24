<div dir="rtl"
    x-data="{ uploadError: null }"
    x-on:scroll-to-top.window="setTimeout(() => window.scrollTo({ top: 0, behavior: 'smooth' }), 50)"
    x-on:livewire-upload-error.window="uploadError = 'حجم فایل انتخابی بیشتر از حد مجاز است یا در حین بارگذاری خطایی رخ داد. لطفاً یک فایل کوچک‌تر (حداکثر ۳ مگابایت) انتخاب و دوباره تلاش کنید.'; setTimeout(() => uploadError = null, 8000)"
    class="min-h-screen bg-gradient-to-br from-[#fffdf8] via-[#fbf6ea] to-[#f6f0e2] py-0 px-0 md:py-10 md:px-4" style="font-family: 'Vazirmatn', Tahoma, sans-serif;">
    <div class="max-w-4xl mx-auto md:px-0">

        @if (!$applicationsOpen)
            {{-- ================= ثبت‌نام بسته است ================= --}}
            <div class="bg-white rounded-none md:rounded-3xl shadow-none md:shadow-xl md:shadow-amber-100/60 p-6 md:p-10 text-center border-0 md:border md:border-[#efe3c2] min-h-screen md:min-h-0 flex flex-col justify-center items-center">
                <div class="mx-auto w-20 h-20 rounded-full bg-[#f3efe4] flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-[#9aa1b8]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                </div>

                <h2 class="text-2xl font-extrabold text-[#1b2a4e] mb-3">درخواست همکاری متعاقباً اعلام خواهد شد</h2>
                <p class="text-[#6b7490] max-w-md">در حال حاضر امکان ثبت درخواست همکاری وجود ندارد. برای اطلاع از فرصت‌های شغلی جدید، این صفحه را در آینده دوباره بررسی کنید.</p>

                @if (trim($closedNotice) !== '' || count($closedResources))
                    <div class="w-full max-w-2xl mt-8 text-right bg-white/70 rounded-2xl border border-[#efe3c2] p-5">
                        <h3 class="font-bold text-[#1b2a4e] mb-3">اطلاعات و منابع آزمون</h3>

                        @if (trim($closedNotice) !== '')
                            <p class="text-[#3a4668] text-sm leading-7 whitespace-pre-line">{{ $closedNotice }}</p>
                        @endif

                        @if (count($closedResources))
                            <ul class="mt-4 space-y-3">
                                @foreach ($closedResources as $res)
                                    <li class="rounded-xl border border-[#efe3c2] bg-white p-3">
                                        <a href="{{ $res['url'] }}" target="_blank" class="text-[#b8892b] hover:text-[#96701f] text-sm font-medium">
                                            {{ $res['title'] }} {{ $res['is_image'] ? '(تصویر)' : '(PDF)' }}
                                        </a>
                                        @if ($res['is_image'])
                                            <a href="{{ $res['url'] }}" target="_blank"><img src="{{ $res['url'] }}" alt="{{ $res['title'] }}" class="mt-2 rounded-lg max-h-72 mx-auto"></a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </div>
        @elseif ($submitted)
            {{-- ================= صفحه موفقیت ================= --}}
            <div class="bg-white rounded-none md:rounded-3xl shadow-none md:shadow-xl md:shadow-amber-100/60 p-6 md:p-10 text-center border-0 md:border md:border-[#efe3c2] min-h-screen md:min-h-0 flex flex-col justify-center">
                <div class="mx-auto w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>

                <h2 class="text-2xl font-extrabold text-[#1b2a4e] mb-2">با موفقیت ثبت نام کردید 🎉</h2>
                <p class="text-[#6b7490] mb-6">درخواست همکاری شما با موفقیت ثبت شد. لطفاً کد پیگیری زیر را برای مراجعات بعدی نزد خود نگه دارید.</p>

                <div class="bg-[#fffdf8] border-2 border-dashed border-[#efe3c2] rounded-2xl py-4 px-6 inline-flex items-center gap-3 mb-8">
                    <span class="text-[#9aa1b8] text-sm">کد پیگیری</span>
                    <span class="text-2xl font-black tracking-widest text-[#b8892b]" style="direction: ltr;">{{ $trackingCode }}</span>
                </div>

                <div>
                    <button wire:click="resetForm"
                        class="px-6 py-3 bg-[#1b2a4e] hover:bg-[#2c3f73] text-white font-bold rounded-xl transition shadow-lg shadow-[#1b2a4e]/20">
                        ثبت درخواست جدید
                    </button>
                </div>
            </div>
        @elseif ($category === '')
            {{-- ================= انتخاب نوع درخواست همکاری ================= --}}
            <div class="bg-white rounded-none md:rounded-3xl shadow-none md:shadow-xl md:shadow-amber-100/60 p-6 md:p-10 border-0 md:border md:border-[#efe3c2] min-h-screen md:min-h-0">
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#1b2a4e] mb-2 text-center">درخواست همکاری</h1>
                <p class="text-[#6b7490] text-sm text-center mb-8">لطفاً نوع درخواست همکاری خود را انتخاب کنید.</p>

                <div class="grid md:grid-cols-2 gap-4">
                    @foreach ($categories as $key => $cat)
                        @if ($cat['enabled'])
                            <button type="button" wire:click="chooseCategory('{{ $key }}')"
                                class="rounded-2xl p-7 text-center transition {{ $key === 'expert' ? 'bg-gradient-to-br from-[#1b2a4e] to-[#2c3f73] text-white shadow-lg hover:shadow-xl' : 'bg-[#fffdf8] border-2 border-[#e6d3a3] hover:border-[#c9a24a] shadow-sm' }}">
                                <div class="text-lg font-bold {{ $key === 'expert' ? 'text-white' : 'text-[#1b2a4e]' }}">{{ $cat['title'] }}</div>
                                <div class="text-xs mt-2 font-medium {{ $key === 'expert' ? 'text-[#e5c46a]' : 'text-[#b8892b]' }}">مشاهده اطلاعیه و ثبت‌نام ←</div>
                            </button>
                        @else
                            <div class="bg-[#f3efe4] border border-[#e3d9bf] rounded-2xl p-6 text-center opacity-70">
                                <div class="text-lg font-bold text-[#6b7490]">{{ $cat['title'] }}</div>
                                <div class="text-xs text-[#9aa1b8] mt-2">در حال حاضر باز نیست</div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @elseif (!$termsAccepted)
            {{-- ================= شرایط و اطلاعات لازم برای ثبت‌نام ================= --}}
            <div class="bg-white rounded-none md:rounded-3xl shadow-none md:shadow-xl md:shadow-amber-100/60 p-6 md:p-10 border-0 md:border md:border-[#efe3c2] min-h-screen md:min-h-0">
                <button type="button" wire:click="backToCategories" class="text-xs text-[#6b7490] hover:text-[#96701f] mb-3">→ بازگشت به انتخاب نوع درخواست</button>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#1b2a4e] mb-6 text-center">{{ \App\Livewire\JobApplicationForm::CATEGORIES[$category] }}<span class="block text-base font-medium text-[#6b7490] mt-1">شرایط و اطلاعات ثبت‌نام</span></h1>

                <div class="bg-white rounded-2xl border border-[#efe3c2] p-5 md:p-6 text-sm md:text-base text-[#3a4668] leading-8 prose prose-sm max-w-none">
                    {!! $termsContent !!}
                </div>

                @if ($termsPdfPath)
                    <div class="mt-4 flex justify-center">
                        <a href="{{ route('careers.terms-pdf-cat', $category) }}" target="_blank"
                            class="inline-flex items-center gap-2 text-[#b8892b] hover:text-[#96701f] text-sm font-medium bg-white border border-[#efe3c2] rounded-xl px-4 py-2.5 transition hover:bg-amber-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                            دانلود فایل PDF شرایط و اطلاعات
                        </a>
                    </div>
                @endif

                <div class="mt-6">
                    <label class="flex items-start gap-2 cursor-pointer text-sm text-[#3a4668]">
                        <input type="checkbox" wire:model.live="termsCheckbox"
                            class="mt-1 rounded border-[#e3d9bf] text-[#b8892b] focus:ring-[#c9a24a]/25">
                        <span>شرایط و اطلاعات بالا را به‌طور کامل مطالعه کردم و می‌پذیرم.</span>
                    </label>
                </div>

                <div class="flex justify-center mt-6">
                    <button type="button" wire:click="acceptTerms" @if (!$termsCheckbox) disabled @endif
                        class="w-full md:w-auto px-10 py-3.5 bg-[#1b2a4e] hover:bg-[#2c3f73] disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold rounded-2xl shadow-lg shadow-[#1b2a4e]/20 transition">
                        ادامه و شروع ثبت‌نام
                    </button>
                </div>
            </div>
        @else
            {{-- ================= هدر ================= --}}
            <div class="text-center mb-8 px-4 pt-6 md:px-0 md:pt-0">
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#1b2a4e]">فرم درخواست همکاری</h1>
                <p class="text-[#6b7490] mt-2 text-sm md:text-base">لطفاً اطلاعات خود را با دقت و به‌طور کامل تکمیل کنید.</p>
            </div>

            {{-- ============ پاپ‌آپ خطای آپلود فایل (حجم بالا یا هر مشکل دیگری در بارگذاری) ============ --}}
            <div x-show="uploadError" x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 -translate-y-3"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-3"
                class="fixed top-4 inset-x-4 md:inset-x-auto md:left-4 md:w-96 z-50">
                <div class="bg-white border border-red-200 text-red-700 rounded-2xl px-4 py-3 text-sm shadow-2xl shadow-red-100 flex items-start gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 mt-0.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                    <span x-text="uploadError" class="flex-1"></span>
                    <button type="button" x-on:click="uploadError = null" class="text-red-400 hover:text-red-600 font-bold leading-none">✕</button>
                </div>
            </div>

            {{-- ============ پاپ‌آپ خطای عمومی سمت سرور (پایگاه‌داده، ذخیره‌سازی فایل و...) ============ --}}
            @if ($submitError)
                <div x-data="{ open: true }" x-show="open" x-cloak
                    x-init="setTimeout(() => open = false, 8000)"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-3"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-3"
                    class="fixed top-4 inset-x-4 md:inset-x-auto md:left-4 md:w-96 z-50">
                    <div class="bg-white border border-red-200 text-red-700 rounded-2xl px-4 py-3 text-sm shadow-2xl shadow-red-100 flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 mt-0.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <span class="flex-1">{{ $submitError }}</span>
                        <button type="button" x-on:click="open = false" class="text-red-400 hover:text-red-600 font-bold leading-none">✕</button>
                    </div>
                </div>
            @endif

            <form wire:submit="submit" class="space-y-3 md:space-y-6 pb-8 md:pb-0">

                {{-- ================= پست درخواستی ================= --}}
                <div class="bg-[#fffdf8] rounded-none md:rounded-3xl shadow-none md:shadow-md md:shadow-amber-100/60 border-0 md:border md:border-[#efe3c2] p-4 md:p-8">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-8 h-8 rounded-lg bg-[#fffdf8] text-[#b8892b] flex items-center justify-center font-bold text-sm">۱</span>
                        <h2 class="font-bold text-[#1b2a4e] text-lg">پست درخواستی</h2>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#3a4668] mb-1.5">برای کدام پست تقاضای همکاری دارید؟</label>
                        <select wire:model="position_id"
                            class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            <option value="">انتخاب کنید</option>
                            @foreach ($categoryPositions as $position)
                                <option value="{{ $position->id }}">{{ $position->title }}</option>
                            @endforeach
                        </select>
                        @error('position_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- ================= مشخصات فردی ================= --}}
                <div class="bg-[#fffdf8] rounded-none md:rounded-3xl shadow-none md:shadow-md md:shadow-amber-100/60 border-0 md:border md:border-[#efe3c2] p-4 md:p-8">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-8 h-8 rounded-lg bg-[#fffdf8] text-[#b8892b] flex items-center justify-center font-bold text-sm">۲</span>
                        <h2 class="font-bold text-[#1b2a4e] text-lg">مشخصات فردی</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">نام</label>
                            <input type="text" wire:model="first_name"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('first_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">نام خانوادگی</label>
                            <input type="text" wire:model="last_name"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('last_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">کد ملی</label>
                            <input type="text" wire:model="national_code" maxlength="10" style="direction: ltr;"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('national_code') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">نام پدر</label>
                            <input type="text" wire:model="father_name"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('father_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">شماره شناسنامه</label>
                            <input type="text" wire:model="id_number" style="direction: ltr;"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('id_number') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">محل تولد</label>
                            <input type="text" wire:model="birth_place"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('birth_place') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">تاریخ تولد (شمسی)</label>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <select wire:model="birth_day"
                                        class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-2 py-2.5 text-sm">
                                        <option value="">روز</option>
                                        @for ($d = 1; $d <= 31; $d++)
                                            <option value="{{ $d }}">{{ $d }}</option>
                                        @endfor
                                    </select>
                                    @error('birth_day') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <select wire:model="birth_month"
                                        class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-2 py-2.5 text-sm">
                                        <option value="">ماه</option>
                                        @foreach ($persianMonths as $num => $name)
                                            <option value="{{ $num }}">{{ $name }}</option>
                                        @endforeach
                                    </select>
                                    @error('birth_month') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <select wire:model="birth_year"
                                        class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-2 py-2.5 text-sm">
                                        <option value="">سال</option>
                                        @for ($y = 1408; $y >= 1330; $y--)
                                            <option value="{{ $y }}">{{ $y }}</option>
                                        @endfor
                                    </select>
                                    @error('birth_year') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">محل صدور</label>
                            <input type="text" wire:model="issue_place"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('issue_place') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">جنسیت</label>
                            <select wire:model.live="gender"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                                <option value="">انتخاب کنید</option>
                                <option value="مرد">مرد</option>
                                <option value="زن">زن</option>
                            </select>
                            @error('gender') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">وضعیت تاهل</label>
                            <select wire:model="marital_status"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                                <option value="">انتخاب کنید</option>
                                <option value="مجرد">مجرد</option>
                                <option value="متاهل">متاهل</option>
                            </select>
                            @error('marital_status') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">مذهب</label>
                            <input type="text" wire:model="religion"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('religion') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">رشته آخرین مدرک تحصیلی</label>
                            <input type="text" wire:model="degree_field"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('degree_field') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="flex items-center gap-2 text-sm font-medium text-[#3a4668] cursor-pointer mt-1">
                                <input type="checkbox" wire:model.live="is_medical_field"
                                    class="rounded border-[#e3d9bf] text-[#b8892b] focus:ring-[#c9a24a]/25">
                                رشته تحصیلی من پزشکی یا پیراپزشکی است
                            </label>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">سابقه و یا مهارت مرتبط</label>
                            <textarea wire:model="experience_skills" rows="4" placeholder="سوابق کاری، مهارت‌ها و دوره‌های مرتبط را بنویسید..."
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-3 text-sm"></textarea>
                            @error('experience_skills') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">استان</label>
                            <select wire:model="province"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-3 text-sm bg-white">
                                <option value="">انتخاب کنید</option>
                                @foreach ($provinces as $p)
                                    <option value="{{ $p }}">{{ $p }}</option>
                                @endforeach
                            </select>
                            @error('province') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">نشانی محل سکونت</label>
                            <textarea wire:model="address" rows="2"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-3 text-sm"></textarea>
                            @error('address') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">تلفن</label>
                            <input type="text" wire:model="phone" placeholder="09xxxxxxxxx" style="direction: ltr;"
                                class="w-full rounded-xl border-[#e3d9bf] focus:border-[#c9a24a] focus:ring focus:ring-[#c9a24a]/25 transition px-4 py-2.5">
                            @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- ================= بارگذاری مدارک ================= --}}
                <div class="bg-[#fffdf8] rounded-none md:rounded-3xl shadow-none md:shadow-md md:shadow-amber-100/60 border-0 md:border md:border-[#efe3c2] p-4 md:p-8">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-8 h-8 rounded-lg bg-[#fffdf8] text-[#b8892b] flex items-center justify-center font-bold text-sm">۳</span>
                        <h2 class="font-bold text-[#1b2a4e] text-lg">مدارک مورد نیاز</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        {{-- رزومه --}}
                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">فایل رزومه (pdf, doc, docx)</label>
                            <label class="flex flex-col items-center justify-center gap-2 border-2 border-dashed rounded-2xl py-6 px-4 cursor-pointer transition
                                {{ $errors->has('resume') ? 'border-red-300 bg-red-50' : 'border-[#e3d9bf] hover:border-[#c9a24a] hover:bg-amber-50/60' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#9aa1b8]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l-3 3m3-3l3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                                </svg>
                                <span class="text-xs text-[#6b7490] text-center">
                                    @if ($resume) {{ $resume->getClientOriginalName() }} @else برای بارگذاری کلیک کنید @endif
                                </span>
                                <input type="file" wire:model="resume" class="hidden" accept=".pdf,.doc,.docx">
                            </label>
                            <div wire:loading wire:target="resume" class="text-xs text-[#c9a24a] mt-1">در حال بارگذاری...</div>
                            @error('resume') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- تصویر صفحه اول شناسنامه --}}
                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">تصویر یا PDF صفحه اول شناسنامه</label>
                            <label class="flex flex-col items-center justify-center gap-2 border-2 border-dashed rounded-2xl py-6 px-4 cursor-pointer transition
                                {{ $errors->has('birth_cert_image') ? 'border-red-300 bg-red-50' : 'border-[#e3d9bf] hover:border-[#c9a24a] hover:bg-amber-50/60' }}">
                                @if ($birth_cert_image)
                                    @if ($birth_cert_image->isPreviewable())
                                        <img src="{{ $birth_cert_image->temporaryUrl() }}" class="h-14 rounded-lg object-cover shadow-sm">
                                    @else
                                        <span class="text-xs text-[#3a4668] break-all">📄 {{ $birth_cert_image->getClientOriginalName() }}</span>
                                    @endif
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#9aa1b8]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 16.5V8.25A2.25 2.25 0 015.25 6h13.5A2.25 2.25 0 0121 8.25v8.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-3m18 3v-3" />
                                    </svg>
                                @endif
                                <span class="text-xs text-[#6b7490]">@if ($birth_cert_image) تغییر تصویر @else برای بارگذاری کلیک کنید @endif</span>
                                <input type="file" wire:model="birth_cert_image" class="hidden" accept="image/*,application/pdf">
                            </label>
                            <div wire:loading wire:target="birth_cert_image" class="text-xs text-[#c9a24a] mt-1">در حال بارگذاری...</div>
                            @error('birth_cert_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- تصویر کارت ملی --}}
                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">تصویر کارت ملی</label>
                            <label class="flex flex-col items-center justify-center gap-2 border-2 border-dashed rounded-2xl py-6 px-4 cursor-pointer transition
                                {{ $errors->has('national_card_image') ? 'border-red-300 bg-red-50' : 'border-[#e3d9bf] hover:border-[#c9a24a] hover:bg-amber-50/60' }}">
                                @if ($national_card_image)
                                    <img src="{{ $national_card_image->temporaryUrl() }}" class="h-14 rounded-lg object-cover shadow-sm">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#9aa1b8]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 16.5V8.25A2.25 2.25 0 015.25 6h13.5A2.25 2.25 0 0121 8.25v8.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-3m18 3v-3" />
                                    </svg>
                                @endif
                                <span class="text-xs text-[#6b7490]">@if ($national_card_image) تغییر تصویر @else برای بارگذاری کلیک کنید @endif</span>
                                <input type="file" wire:model="national_card_image" class="hidden" accept="image/*">
                            </label>
                            <div wire:loading wire:target="national_card_image" class="text-xs text-[#c9a24a] mt-1">در حال بارگذاری...</div>
                            @error('national_card_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- تصویر آخرین مدرک تحصیلی --}}
                        <div>
                            <label class="block text-sm font-medium text-[#3a4668] mb-1.5">تصویر آخرین مدرک تحصیلی</label>
                            <label class="flex flex-col items-center justify-center gap-2 border-2 border-dashed rounded-2xl py-6 px-4 cursor-pointer transition
                                {{ $errors->has('degree_image') ? 'border-red-300 bg-red-50' : 'border-[#e3d9bf] hover:border-[#c9a24a] hover:bg-amber-50/60' }}">
                                @if ($degree_image)
                                    <span class="text-xs text-emerald-600 font-medium">{{ $degree_image->getClientOriginalName() }}</span>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#9aa1b8]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 16.5V8.25A2.25 2.25 0 015.25 6h13.5A2.25 2.25 0 0121 8.25v8.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-3m18 3v-3" />
                                    </svg>
                                    <span class="text-xs text-[#6b7490]">برای بارگذاری کلیک کنید</span>
                                @endif
                                <input type="file" wire:model="degree_image" class="hidden" accept="image/*,.pdf">
                            </label>
                            <div wire:loading wire:target="degree_image" class="text-xs text-[#c9a24a] mt-1">در حال بارگذاری...</div>
                            @error('degree_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- کارت پایان خدمت / معافیت (فقط آقایان) --}}
                        @if ($gender === 'مرد')
                            <div class="md:col-span-2 md:w-1/2">
                                <label class="block text-sm font-medium text-[#3a4668] mb-1.5">تصویر کارت پایان خدمت یا معافیت قانونی</label>
                                <label class="flex flex-col items-center justify-center gap-2 border-2 border-dashed rounded-2xl py-6 px-4 cursor-pointer transition
                                    {{ $errors->has('military_service_image') ? 'border-red-300 bg-red-50' : 'border-[#e3d9bf] hover:border-[#c9a24a] hover:bg-amber-50/60' }}">
                                    @if ($military_service_image)
                                        <span class="text-xs text-emerald-600 font-medium">{{ $military_service_image->getClientOriginalName() }}</span>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#9aa1b8]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 16.5V8.25A2.25 2.25 0 015.25 6h13.5A2.25 2.25 0 0121 8.25v8.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-3m18 3v-3" />
                                        </svg>
                                        <span class="text-xs text-[#6b7490]">برای بارگذاری کلیک کنید</span>
                                    @endif
                                    <input type="file" wire:model="military_service_image" class="hidden" accept="image/*,.pdf">
                                </label>
                                <div wire:loading wire:target="military_service_image" class="text-xs text-[#c9a24a] mt-1">در حال بارگذاری...</div>
                                @error('military_service_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        {{-- گواهی نظام پزشکی (فقط رشته‌های پزشکی) --}}
                        @if ($is_medical_field)
                            <div class="md:col-span-2 md:w-1/2">
                                <label class="block text-sm font-medium text-[#3a4668] mb-1.5">تصویر گواهی نظام پزشکی</label>
                                <label class="flex flex-col items-center justify-center gap-2 border-2 border-dashed rounded-2xl py-6 px-4 cursor-pointer transition
                                    {{ $errors->has('medical_council_image') ? 'border-red-300 bg-red-50' : 'border-[#e3d9bf] hover:border-[#c9a24a] hover:bg-amber-50/60' }}">
                                    @if ($medical_council_image)
                                        <span class="text-xs text-emerald-600 font-medium">{{ $medical_council_image->getClientOriginalName() }}</span>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#9aa1b8]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 16.5V8.25A2.25 2.25 0 015.25 6h13.5A2.25 2.25 0 0121 8.25v8.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-3m18 3v-3" />
                                        </svg>
                                        <span class="text-xs text-[#6b7490]">برای بارگذاری کلیک کنید</span>
                                    @endif
                                    <input type="file" wire:model="medical_council_image" class="hidden" accept="image/*,.pdf">
                                </label>
                                <div wire:loading wire:target="medical_council_image" class="text-xs text-[#c9a24a] mt-1">در حال بارگذاری...</div>
                                @error('medical_council_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        @endif

                    </div>
                </div>

                {{-- ================= دکمه ارسال ================= --}}
                <div class="flex justify-center pt-2 px-4 md:px-0">
                    <button type="submit" wire:loading.attr="disabled" wire:target="submit"
                        class="w-full md:w-auto px-10 py-3.5 bg-[#1b2a4e] hover:bg-[#2c3f73] disabled:opacity-60 disabled:cursor-not-allowed text-white font-bold rounded-2xl shadow-lg shadow-[#1b2a4e]/20 transition flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="submit">ثبت درخواست همکاری</span>
                        <span wire:loading wire:target="submit" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            در حال ثبت...
                        </span>
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
