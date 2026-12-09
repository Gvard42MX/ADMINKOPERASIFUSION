# Baseline Report — Environment, Database, Tests, Deployment

**Audit date:** 2026-12-08  
**Repository:** `C:\laragon\www\ADMINKOPERASIFUSION`

---

## 1. Runtime baseline

| Item | Value |
|---|---|
| Framework | Laravel 13.45.0 |
| PHP | 8.4.27 |
| Composer | 2.10.3 |
| MySQL | 8.4.3 (Laragon) |
| OS | Windows (win32) |
| App environment | `local` |
| Debug mode | **ENABLED** |
| App URL | `http://127.0.0.1:8010` |
| Timezone | `Asia/Jakarta` |
| Locale | `id` |
| Cache driver | `file` |
| Session driver | `file` |
| Queue connection | `sync` |
| Mailer | `log` |
| Broadcasting | `log` |
| Database (current `.env`) | `soy_ypik_re` |
| DB user | `root` (blank password) |
| WhatsApp gateway | `http://127.0.0.1:3010`, blank API key |
| IP geolocation endpoint | empty |

`php artisan about` at baseline: config/events/routes not cached; views compiled; `public/storage` **NOT LINKED**.

---

## 2. Database baseline

### 2.1 Scratch QA database — `soy_ypik_re`

- 82 tables, 996 columns, 116 foreign-key constraints, 105 migration rows.
- Schema was cloned from `soy_ypik` because a fresh migration fails (see §3).
- QA data created:
  - Verified users `admin.koperasi@ypik.local`, `pengawas.koperasi@ypik.local`, `anggota.koperasi@ypik.local` (password `Password-123!`).
  - `anggota_koperasi` AGT-001; pinjaman 6,000,000 (tenor 6, sisa 5,000,000, Aktif/Disetujui); simpanan Pokok 500,000 and Wajib 50,000; 3 jurnal rows; cicilan BYR-QA-001 1,000,000.
  - Asset `11111111-1111-4111-8111-111111111111` (QA-COMP-001, COMPUTER); maintenance log/document rows; active surat ketentuan SKP-QA-001.
  - QA files created for upload/download tests, then removed after the audit.
- Seeded users had `email_verified_at = NULL`; QA users were verified to exercise the API.

### 2.2 Production-like reference — `soy_ypik` (read-only)

- 82 tables.
- 23 users; **all verified**.
- 263 assets; 198 without purchase price; 64 without purchase year.
- 3,445 general-ledger entries.
- 802 finance invoices (all `POSTED`).
- 44,005 access logs.
- 19 of 23 accounts use known default passwords (see `02-security-audit.md`).

### 2.3 Schema observations

- All tables are InnoDB.
- 23 tables have no foreign keys, including `assets`, `users`, `discussion_channels`, `otp_verifications`, `transaksi_kas_usaha`.
- `computer_components` has no primary key; it uses a composite/FK arrangement only.
- Role enum currently contains 13 roles, but `UserSeeder` would shrink it to 9 (R-06).

---

## 3. Migration baseline — fresh install fails

Command attempted against a clean database:

```text
php artisan migrate
```

Result:

```text
BadMethodCallException
Method Illuminate\Database\Schema\Blueprint::unsignedDecimal does not exist.
```

Failing migrations:

- `database/migrations/2026_01_06_032734_create_air_conditioner_details_table.php:17`
  ```php
  $table->unsignedDecimal('dimension', 4, 1);
  ```
- `database/migrations/2026_05_23_193000_update_air_conditioner_detail_columns_for_excel_import.php:26`
  ```php
  $table->unsignedDecimal('dimension', 4, 1)->change();
  ```

**Impact:** new developer environments, CI, staging, and disaster recovery cannot be provisioned from migrations. The current database only works because the schema was cloned from the existing production-like database. This is a release blocker (R-03).

---

## 4. Test baseline

`phpunit.xml` overrides:

```xml
<env name="APP_ENV" value="testing"/>
<env name="BCRYPT_ROUNDS" value="4"/>
<env name="CACHE_DRIVER" value="array"/>
<!-- <env name="DB_CONNECTION" value="sqlite"/> -->
<!-- <env name="DB_DATABASE" value=":memory:"/> -->
<env name="MAIL_MAILER" value="array"/>
<env name="QUEUE_CONNECTION" value="sync"/>
<env name="SESSION_DRIVER" value="array"/>
```

The DB overrides are commented out, so tests run against whatever `.env` points at. On this machine that is the scratch DB, but a production `.env` would expose production to the suite (R-04).

### 4.1 Result with caches cleared (CI-like)

```text
Tests: 56 passed, 5 failed, 1 risky (438 assertions)
```

Failures:

1. `WablasWhatsappProviderTest > device info uses raw token without secret`
   - `Class "Silvanix\Wablas\Device" not found`
2. `WablasWhatsappProviderTest > phone check uses raw token and wablas host`
   - `Class "Silvanix\Wablas\Check" not found`
3. `MaintenanceNotificationServiceTest > it sends maintenance notification with payload and attachment`
   - Service returned `['Ridodwikurniawan@gmail.com']`; test expected `true`.
4. `MaintenanceNotificationServiceTest > it throws exception when email delivery fails`
   - Message included the recipient email; test expected the generic message.
5. `ExampleTest > logout requires post request`
   - `RuntimeException: Could not verify the hashed value's configuration.`
   - Caused by the hardcoded `$2y$10$...` hash in `database/factories/UserFactory.php:22` versus `BCRYPT_ROUNDS=4`.

Risky: `MenuConfigurationTest > hide on routes value is valid shape` performed no assertions.

### 4.2 Cache-state sensitivity

With config cached, the fifth failure disappears and the suite reports 57 passed, 4 failed, 1 risky (excluding the temporary QA tests). This means the suite is **not deterministic across cache states**, which weakens CI confidence (R-08).

---

## 5. Deployment mechanics

| Check | Result |
|---|---|
| `php artisan view:cache` | Succeeded, 19.2 s |
| `php artisan route:cache` | Succeeded, 0.96 s |
| `php artisan config:cache` | Succeeded, 0.72 s |
| `php -l` sweep (`app`, `routes`, `config`, `database`) | 477 files, **0 errors** |
| `composer validate --no-check-publish` | `./composer.json is valid` |
| `composer audit` | No security advisories |
| Root `npm audit` | 0 vulnerabilities |
| Gateway `npm audit` | 24 vulnerabilities (3 critical, 11 high, 10 moderate) |
| `php artisan schedule:list` | No scheduled tasks defined |
| `php artisan storage:link` | Succeeds; link was created for verification and then removed to restore baseline |

Caches were cleared after testing. The workspace was returned to a clean state: QA test file deleted, QA files removed, `.phpunit.result.cache` restored, `git status` clean.

---

## 6. Configuration risks carried into the register

- `APP_DEBUG=true` in the current `.env` and `.env.example`.
- `.env.example` uses DB `root` with a blank password.
- `.env.example` sets `SYSTEM_API_TESTER_ALLOW_PRIVATE_NETWORK=true`; current `.env` is false.
- `.env.example` uses `QUEUE_CONNECTION=database` but no worker/scheduler is configured.
- WhatsApp gateway API key is blank by default.
- `SESSION_SECURE_COOKIE` is not set; session `secure` resolves to null/false.
- CORS for `api/*` allows all origins (credentials disabled).

See `05-deployment-readiness.md` for the production checklist.
