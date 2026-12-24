# Testing & CI

## PHPUnit

Tests use `RefreshDatabase`; **use a dedicated database**, never your real one.

`phpunit.xml`:

```xml
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_DATABASE" value="job_testing"/>
```

Run:

```bash
php artisan test
php artisan test --filter=ExamCardTest
```

| File | Covers |
|---|---|
| `tests/Feature/ExamCardTest.php` | unknown code, non-accepted applicant, accepted → PDF download, Persian digits, accepted-wins-over-pending, invalid photo, head-office location rule, one-page guarantee with very long text |
| `tests/Feature/RegistrationCategoryTest.php` | closed states, track selection, positions per track, disabled/invalid tracks, terms handling |
| `tests/Support/CreatesApplications.php` | factory-like helpers |

If your `job_applications` table has extra NOT NULL columns, add them to `makeApplication()`.

## CI/CD

`examples/github-actions-ci.yml` — copy to `.github/workflows/ci.yml` in your Laravel app.

- **tests job**: PHP 8.2, MariaDB service, Pint (`--test`), `php artisan test`.
- **deploy job** (optional): SSH deploy on `main`; runs only when the repository variable `DEPLOY_ENABLED=true`.
  Required secrets: `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_SSH_KEY`, `DEPLOY_PATH`.
