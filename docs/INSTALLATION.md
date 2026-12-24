# Installation

Target: an existing **Laravel 10** app on **PHP 8.2** with **MariaDB/MySQL**.

## 1. Packages

```bash
composer require livewire/livewire:^3 filament/filament:^3.0 mpdf/mpdf
```

PHP extensions: `mbstring`, `gd`, `intl`, `pdo_mysql`.

## 2. Copy the files

Copy these folders into your app, keeping the paths:

`app/`, `database/migrations/`, `resources/views/`, `resources/images/`, `public/images/`, `tests/`

Register the HR panel provider in `bootstrap/providers.php` or `config/app.php`:

```php
App\Providers\Filament\HrPanelProvider::class,
```

## 3. Routes

Open each file in `routes/` and paste its contents at the end of your `routes/web.php`:

| File | Adds |
|---|---|
| `routes-snippet-resources.php` | `careers.resource` — public download of closed-state resources |
| `routes-snippet-terms-pdf.php` / `routes-snippet-categories.php` | announcement PDFs per track (`careers.terms-pdf-cat`) |
| `routes-snippet-exam.php` | `/careers/exam`, exam resources download, HR-only applicant photo route (`hr.photo`) |

The public registration form is a Livewire component; mount it on any page or route:

```php
Route::get('/careers/apply', fn () => view('careers-apply'));
```

## 4. Users & HR access

The migration `add_is_hr_to_users_table` adds a boolean `users.is_hr`. Set it for staff who may use the panel
and the photo route:

```bash
php artisan tinker
>>> \App\Models\User::where('email', 'hr@example.com')->update(['is_hr' => true]);
```

## 5. Database

```bash
php artisan migrate
php artisan optimize:clear
```

Migrations are guarded with `Schema::hasColumn` and can be re-run safely.

## 6. Storage

Applicant files are stored on Laravel's `local` disk (`storage/app`, not publicly served).
Make sure `storage/` is writable by the PHP user.

## 7. Fonts for the PDF card (optional)

By default mPDF falls back to the bundled `xbriyaz` font. To use *B Nazanin* / *B Titr*,
place licensed font files in `storage/fonts/`:

```
BNazanin.ttf  BNazaninBold.ttf  BTitr.ttf
```

Fonts are **not** included in this repository.

## 8. First-time configuration (HR panel → `/hr`)

1. **Positions** — create positions, assign each to *Manager* or *Expert* (empty = shown in both).
2. **Job application settings** — open registration, enable each track, write announcements.
3. **Exam announcement** — enable the page, set date/time, default location and per-province locations.
4. Replace `public/images/logo.png`, `resources/images/logo.png`, `public/images/exam-banner.png` with your own.

## Troubleshooting

| Symptom | Likely cause |
|---|---|
| `Route [hr.photo] not defined` | route snippet not pasted; the panel then falls back to an avatar |
| `Column not found: card_downloaded_at` | migrations not run |
| PDF exception on `new Mpdf` | `mpdf/mpdf` or `mbstring`/`gd` missing, or `storage/` not writable |
| 504 / 499 during peaks | PHP-FPM `pm.max_children` too low; see `docs/ARCHITECTURE.md` → *Performance* |
