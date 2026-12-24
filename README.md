# HR Recruitment Portal — Laravel · Livewire 3 · Filament 3

A job-application system for organizations that recruit in batches: a public, multi-step
registration form (Persian / RTL), an HR admin panel for review and reporting, and a
self-service **exam entry card** (PDF) that accepted applicants download themselves.

> 🇮🇷 توضیحات فارسی در [`docs/README.fa.md`](docs/README.fa.md)

> **This repository is a feature module, not a full Laravel skeleton.**
> Copy the files into an existing Laravel 10 app (see [`docs/INSTALLATION.md`](docs/INSTALLATION.md)).
> It was extracted from a production project; all organization-specific branding,
> data and server details have been removed (logo and banner are neutral placeholders).

## Features

| Area | What it does |
|---|---|
| **Public registration** | Livewire 3 form: personal data, Iranian national-code checksum validation, education history (dynamic rows), document uploads (resume, ID scans), province, position; unique tracking code (`JA-XXXXXXXX`) and a status-lookup page. |
| **Two application tracks** | Applicants first choose *Manager* or *Expert*; each track has its own enabled flag, announcement text/PDF, and its own list of open positions. |
| **HR panel** (`/hr`, Filament 3) | Applications resource with filters (status, track, position, gender, exam-card downloaded, has-photo), view page with document downloads, status workflow, dashboard widgets (by status, gender, age, degree). |
| **Settings in the panel** | Open/close registration, closed-state notice + resource files, announcements per track, exam announcement, exam date/time, default and per-province exam locations, study resources (text + files). |
| **Exam entry card** | Public page `/careers/exam`: national-code lookup (rate-limited), only *accepted* applicants get a card. A5-style PDF (mPDF, RTL) with optional 3×4 photo cropped client-side, location resolved per province, always fits one page (adaptive font size/truncation). |
| **Download tracking** | First download time and count stored per applicant; filterable in the panel. |
| **Private files** | Uploads live on a non-public disk; HR downloads go through authenticated routes. |
| **Tests & CI** | PHPUnit feature tests (Livewire) and an example GitHub Actions pipeline with MariaDB. |

## Tech stack

PHP 8.2 · Laravel 10 · Livewire 3 · Alpine.js · Filament 3 · Tailwind (CDN on public pages) ·
MariaDB/MySQL · mPDF · GD

## Repository layout

```
app/
  Livewire/            JobApplicationForm, ExamAnnouncement (public components)
  Services/            ExamCardPdf (PDF rendering, photo/logo processing)
  Models/              JobApplication, Position, Setting (key-value)
  Filament/Hr/         Panel pages, resources, widgets
  Support/             IranProvinces
database/migrations/   Schema (guarded with Schema::hasColumn, safe to re-run)
resources/views/       Blade views (Livewire + Filament pages)
resources/images/      Card background, logo placeholder
routes/                Route snippets to paste into routes/web.php
tests/                 PHPUnit feature tests
examples/              Example CI/CD workflow
docs/                  Installation, architecture, testing
```

## Quick start

See [`docs/INSTALLATION.md`](docs/INSTALLATION.md). In short:

```bash
composer require livewire/livewire filament/filament:"^3.0" mpdf/mpdf
# copy app/, database/, resources/, routes snippets, tests/ into your Laravel app
php artisan migrate
php artisan optimize:clear
```

## Design notes

- **Settings table, not config files** — HR changes announcements, dates and locations at runtime without a deploy.
- **Client-side photo processing** — the photo is cropped/compressed to 450×600 JPEG in the browser (canvas) and sent as a data URL; this avoids browser-specific file-upload quirks (notably Firefox) and keeps server validation simple.
- **Defensive migrations and writes** — optional columns are guarded so a deploy that runs code before the migration degrades gracefully instead of failing.
- **Abuse protection** — national-code lookups are rate-limited per IP (10 per 5 minutes).
- Details in [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md).

## License

MIT — see [`LICENSE`](LICENSE).
