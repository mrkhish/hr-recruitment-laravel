# Architecture

## Components

```
Browser ──► Livewire: JobApplicationForm ──► job_applications (+ private files)
Browser ──► Livewire: ExamAnnouncement ───► ExamCardPdf (mPDF) ──► PDF stream
HR user ──► Filament /hr ─► Resources / Pages / Widgets ──► same tables + settings
```

### Data model

- **job_applications** — personal data, education, document paths, `province`, `category` (manager|expert), `position_id`, `status` (pending → reviewed → accepted | rejected), `tracking_code`, `photo_path`, `card_downloaded_at`, `card_download_count`.
- **positions** — `title`, `is_open`, `category` (null = both tracks).
- **settings** — key/value store (`Setting::get/set`), used for every HR-editable text, flag, date and file list.
- **users.is_hr** — gate for the panel and private routes.

### Registration flow (`JobApplicationForm`)

1. Applicant picks a track → `chooseCategory()` (only enabled tracks with open positions are selectable).
2. Terms screen (skipped when the track has no announcement text), then the form.
3. Validation includes the national-code checksum and a closure that restricts `position_id` to the chosen track.
4. Files are stored on the `local` disk; a unique tracking code is generated.

### Exam card flow (`ExamAnnouncement` + `ExamCardPdf`)

1. National code is normalised (Persian/Arabic digits → ASCII), validated, and rate-limited (10 / 5 min / IP).
2. The applicant's **accepted** record is preferred over newer duplicates.
3. Optional photo: cropped client-side with a canvas, sent as a data URL, re-validated and re-cropped to 3:4 on the server with GD.
4. `ExamCardPdf::make()` renders HTML → PDF; it retries with smaller font sizes / truncated text until the result is exactly **one page**.
5. Location is resolved per province (JSON setting), overridden to the capital for positions flagged as head-office.
6. Download time and count are recorded in a `try/catch` guarded by `Schema::hasColumn`, so card delivery never fails because of statistics.

## Security decisions

- Uploaded documents are never publicly reachable; HR downloads are authenticated actions.
- The photo route requires `auth` and `is_hr`.
- Public lookup reveals only generic Persian error messages and is rate-limited.
- Data-URL photos are accepted only as `jpeg|png`, ≤ 2 MB, ≤ 4000 px, verified with `getimagesizefromstring`.

## Performance

PDF rendering is CPU- and memory-heavy. During an announcement spike the PHP-FPM pool
(`pm.max_children`) can be exhausted, which shows up as `499`/`504` for the *whole* site.
What helped in production:

- raise `pm.max_children` according to RAM ÷ average worker size, set `pm.max_requests`,
- enable PHP-FPM `slowlog` to find slow pages,
- cache heavy public pages.

Recommended next step (not implemented here): cache generated PDFs on disk keyed by a hash of
the card inputs, and cap concurrent renders with `Cache::lock`.

## Known limitations

- This is a module, not a standalone app: authentication, layout and base routes belong to the host app.
- The UI is Persian/RTL only.
- No queue: PDF generation is synchronous.
