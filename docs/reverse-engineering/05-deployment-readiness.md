# Deployment Readiness Report

**Audit date:** 2026-12-08  
**Verdict:** not deployable until the blockers in `06-risk-register.md` are closed.

---

## 1. Release blockers

| # | Blocker | Evidence |
|---|---|---|
| 1 | Fresh migrations fail | `Blueprint::unsignedDecimal` missing; two migrations |
| 2 | Tests are not DB-isolated | `phpunit.xml` SQLite overrides commented out |
| 3 | Test suite is red | 5 failed, 1 risky with caches cleared |
| 4 | Default credentials + SM bypass | 19/23 known passwords; SM login skips verification |
| 5 | Gateway unsafe by default | blank API key disables auth; CORS `*`; 24 npm vulns |
| 6 | Seeder shrinks role enum | `UserSeeder::syncRoleEnumForMySql()` |
| 7 | Admin/finance 500 pages | `/system-management/users`, `/finance/report/audit-comparison` |
| 8 | GL import unbalanced | -893,482,234.00 |

---

## 2. Configuration checklist

### 2.1 Current `.env` (local audit)

```text
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8010
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=soy_ypik_re
DB_USERNAME=root
DB_PASSWORD=
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
MAIL_MAILER=log
BLAST_EMAIL_MODE=sync
BLAST_WHATSAPP_MODE=sync
SYSTEM_API_TESTER_ALLOW_PRIVATE_NETWORK=false
WHATSAPP_GATEWAY_BASE_URL=http://127.0.0.1:3010
WHATSAPP_GATEWAY_API_KEY=
```

### 2.2 Required production overrides

| Setting | Required value | Reason |
|---|---|---|
| `APP_ENV` | `production` | Disables debug-oriented behavior |
| `APP_DEBUG` | `false` | Prevents stack-trace disclosure |
| `APP_URL` | Real HTTPS URL | Correct links/cookies |
| `DB_USERNAME` | Least-privilege app user | Never `root` |
| `DB_PASSWORD` | Strong secret | Never blank |
| `SESSION_SECURE_COOKIE` | `true` | HTTPS-only session cookie |
| `QUEUE_CONNECTION` | `redis` / `database` + worker | Async blast/email |
| `MAIL_MAILER` | `smtp` or provider | Real delivery |
| `BLAST_EMAIL_MODE` | `queue` | Avoid request timeouts |
| `BLAST_WHATSAPP_MODE` | `queue` | Avoid request timeouts |
| `SYSTEM_API_TESTER_ALLOW_PRIVATE_NETWORK` | `false` | SSRF protection |
| `WHATSAPP_GATEWAY_API_KEY` | Non-empty strong secret | Gateway auth |
| `WHATSAPP_GATEWAY_BASE_URL` | `http://127.0.0.1:3010` | Keep gateway private |
| `SESSION_DRIVER` | `redis`/`database` for multi-node | Shared sessions |
| `LOG_LEVEL` | `warning`/`error` | Reduce PII exposure |

**Do not copy `.env.example` to production unchanged.** It sets `APP_DEBUG=true`, DB `root`/blank, `SYSTEM_API_TESTER_ALLOW_PRIVATE_NETWORK=true`, and a blank gateway key.

---

## 3. Fresh install / disaster recovery

A clean deployment currently cannot be built from migrations:

```text
php artisan migrate
BadMethodCallException: Method Illuminate\Database\Schema\Blueprint::unsignedDecimal does not exist.
```

Fix the two migrations:

- `database/migrations/2026_01_06_032734_create_air_conditioner_details_table.php:17`
- `database/migrations/2026_05_23_193000_update_air_conditioner_detail_columns_for_excel_import.php:26`

Then prove, on an empty database:

```bash
php artisan migrate:fresh --seed
php artisan migrate:rollback --step=1
php artisan migrate
```

The seed step must not run destructive DDL (`UserSeeder::syncRoleEnumForMySql()`), and must not create default production passwords.

---

## 4. Test isolation

`phpunit.xml` currently comments out the SQLite overrides. Fix:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

Add `RefreshDatabase` or an explicit guard that refuses to run when `DB_DATABASE` matches the production database name. CI must run with the same database configuration it will use in test.

**Current risk:** a developer with a production `.env` can run the suite and mutate/delete production data.

---

## 5. Queue and scheduler

- `QUEUE_CONNECTION=sync`.
- `BLAST_EMAIL_MODE=sync`, `BLAST_WHATSAPP_MODE=sync`.
- `php artisan schedule:list`: **no scheduled tasks defined**.

Impact:

- Large email/WhatsApp blasts run inside the HTTP request and can time out.
- No retry/backoff for transient provider failures.
- No periodic cleanup of OTPs, sessions, logs, or queued jobs.

Required:

- Configure a queue worker (Supervisor/systemd) and a scheduler cron (`php artisan schedule:run` every minute).
- Move blasts to queued jobs with retries/backoff.
- Add scheduled cleanup for expired OTPs/tokens and log retention.
- Add health checks for worker/scheduler/gateway.

---

## 6. Storage

`php artisan about` reports:

```text
public/storage ........................................ NOT LINKED
```

`php artisan storage:link` succeeds, but the link was removed after verification to preserve the audit baseline. Add it to the deploy script and verify avatar/public-disk URLs after deploy.

Private/local disks (maintenance evidence, verification files, surat ketentuan, proof files) are served through controllers and do not require the public link.

---

## 7. Build and static checks

| Check | Result |
|---|---|
| `php artisan view:cache` | Succeeded (19.2 s) |
| `php artisan route:cache` | Succeeded (0.96 s) |
| `php artisan config:cache` | Succeeded (0.72 s) |
| `php -l` sweep (477 files) | 0 errors |
| `composer validate --no-check-publish` | Valid |
| `composer audit` | No advisories |
| Root `npm audit` | 0 vulnerabilities |
| Gateway `npm audit` | 24 vulnerabilities (3 critical, 11 high, 10 moderate) |
| `php artisan schedule:list` | No tasks |
| `php artisan storage:link` | Works; not currently linked |

Caches were cleared after testing. No application code was modified.

---

## 8. Recommended deployment sequence (after fixes)

1. Back up the database and `.env`.
2. Deploy code with `APP_DEBUG=false`.
3. Run `composer install --no-dev --optimize-autoloader`.
4. Run `php artisan migrate --force` (after the migration fix).
5. Run `php artisan storage:link`.
6. Run `php artisan config:cache`, `route:cache`, `view:cache`.
7. Start/restart queue workers and scheduler.
8. Rotate default credentials and verify SM login policy.
9. Smoke-test public, koperasi, finance, asset, admin, and SM pages.
10. Verify gateway auth/binding and queue health.
11. Monitor logs and error rates.

---

## 9. Rollback and recovery

- Keep a pre-deploy database dump and the previous release artifact.
- Test `php artisan migrate:rollback` on a staging copy.
- Verify restore from backup, not just backup creation.
- Document the current schema-clone workaround as temporary; do not rely on it for DR.
- Store secrets in the platform secret manager, not in `.env` committed to the repo.

---

## 10. Deployment verdict

**Not ready.** The application may be deployed to a controlled local/staging environment for remediation and re-test, but not to production until the blockers in §1 are closed and the re-test checklist in `07-release-gate.md` passes.
