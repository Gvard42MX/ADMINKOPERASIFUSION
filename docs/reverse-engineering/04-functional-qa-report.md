# Functional QA Report

**Audit date:** 2026-12-08  
**Method:** Laravel HTTP feature tests against `soy_ypik_re`, using temporary QA users/data. No real email/WhatsApp.  
**Test scaffolding:** a temporary `tests/Feature/QaSmokeTest.php` was used and then removed.

---

## 1. Smoke matrix

### 1.1 Public

| Route | Status |
|---|---:|
| `/` | 302 → login |
| `/login` | 200 |
| `/register` | 200 |
| `/forgot-password` | 200 |
| `/assets/{qa-asset}` | 200 |
| `/announcement/track/invalid-qa-token` | 200 |

### 1.2 Koperasi admin

| Page | Status |
|---|---:|
| `/koperasi/dashboard` | 200 |
| `/koperasi/anggota` | 200 |
| `/koperasi/anggota/1` | 200 |
| `/koperasi/simpanan` | 200 |
| `/koperasi/pinjaman` | 200 |
| `/koperasi/pinjaman/1` | 200 |
| `/koperasi/laporan` | 200 |
| `/koperasi/pengaturan-bunga` | 200 |
| `/koperasi/surat-ketentuan` | 200 |
| `/koperasi/verifikasi` | 200 |
| `/koperasi/history` | 200 |
| `/koperasi/profile` | 200 |
| `/koperasi/pinjaman/1/bukti-transfer` | **404** (expected: no file) |

### 1.3 Koperasi member / pengawas

| Page | Status |
|---|---:|
| `/koperasi/member/dashboard` | 200 |
| `/koperasi/member/simpanan` | 200 |
| `/koperasi/member/pinjaman` | 200 |
| `/koperasi/member/riwayat` | 200 |
| `/koperasi/member/profil` | 200 |
| `/koperasi/member/surat-ketentuan` | 200 |
| `/koperasi/pengawas` | 200 |
| `/koperasi/pengawas/laporan` | 200 |
| `/koperasi/pengawas/laporan/simpanan` | 200 |
| `/koperasi/pengawas/laporan/pinjaman` | 200 |
| `/koperasi/pengawas/laporan/kas-usaha` | 200 |

### 1.4 Finance

| Page | Status |
|---|---:|
| `/finance/dashboard` | 200 |
| `/finance/accounts` | 200 |
| `/finance/invoices` | 200 |
| `/finance/depreciation` | 200 |
| `/finance/report/balance-sheet` | 200 |
| `/finance/report/profit-loss` | 200 |
| `/finance/report/general-ledger` | 200 |
| `/finance/report/journal-items` | 200 |
| `/finance/report/audit-comparison` | **500** |
| `/finance/report` | 200 |

### 1.5 Asset / admin / System Management

| Page | Status |
|---|---:|
| `/asset-management` | 200 |
| `/asset-management/komputer` | 200 |
| `/asset-management/register` | 200 |
| `/asset-management/{asset}/qr-code` | 200 |
| `/dashboard` | 200 |
| `/discussion` | **404** (no active channels in scratch DB) |
| `/system-management` | 200 |
| `/system-management/status` | 200 |
| `/system-management/users` | **500** |
| `/system-management/cms` | 200 |
| `/system-management/api-tester` | 200 |
| `/system-management/ai` | 200 |
| `/system-management/features` | 200 |
| `/system-management/maintenance` | 200 |

---

## 2. Confirmed 500s

### 2.1 `/system-management/users` — Blade parsing (R-07)

`resources/views/system-management/index.blade.php` uses an inline `@php(...)` at line 479, followed later by a `@php ... @endphp` block at lines 762-766. Blade's raw-`@php` block regex swallows lines 479-766, so the compiled view emits literal `@forelse` / `{{ }}` and fails on `$feature`.

This is a confirmed view-compilation defect, not a data problem.

### 2.2 `/finance/report/audit-comparison` — missing methods (R-07)

`app/Http/Controllers/Finance/FinanceStatementController.php`:

- line 55: `$dto = $request->toDTO();`
- line 89: `app(\App\Services\Finance\FinanceCategoryScopeService::class)->getAccessibleCategories();`

Neither `toDTO()` on the request nor `getAccessibleCategories()` exists anywhere in the codebase. The route returns 500.

---

## 3. 404s explained

- **`/koperasi/pinjaman/1/bukti-transfer`** — the QA loan has no `bukti_transfer` path. The controller validates the path and checks file existence, then aborts 404. This is correct behavior, not an access-control bug.
- **`/discussion`** — `DiscussionChannel::where('is_active', true)` is empty in `soy_ypik_re`; the controller aborts 404 when no channel exists. `soy_ypik` has one active channel, so production would not hit this state.

---

## 4. API flows

| Request | Result |
|---|---|
| `POST /api/v1/tokens` (admin) | 201 |
| `POST /api/v1/tokens` (member) | 201 |
| `POST /api/v1/tokens` (pelunasan) | 201 |
| Admin `GET /api/v1/simpanan` | 200 |
| Admin `GET /api/v1/simpanan/statistik` | 200 |
| Admin `GET /api/v1/pinjaman` | 200 |
| Admin `GET /api/v1/laporan` | 200 |
| Admin `GET /api/v1/bukti/{jurnal}` | 200 |
| Member `GET /api/v1/simpanan` | 200 |
| Member `GET /api/v1/simpanan/statistik` | 200 |
| Member `GET /api/v1/pinjaman` | 200 |
| Member `GET /api/v1/laporan` | 403 (intended) |
| Pelunasan `GET /api/v1/simpanan` | 403 (RBAC gap, R-12) |

The pelunasan token initially failed with 422 because the QA user's seeded hash was wrong; after correcting the QA hash, issuance returned 201 and the 403 was confirmed as the role gap, not a credential problem.

---

## 5. Performance

With caches cleared:

| Page | Time |
|---|---:|
| `/system-management/status` | 0.08 s |
| `/system-management` | 0.05 s |
| `/finance/dashboard` | 0.12 s |
| `/finance/report/audit-comparison` | 0.30 s (500) |
| `/system-management/users` | 0.27 s (500) |
| Full back-office smoke block | 10.15 s |
| Full QA smoke suite | ~20 s |

The earlier **931.60 s** System Management block was a cold-run/view-compilation artifact. It did not reproduce on warm runs and is not a live performance defect.

---

## 6. Test suite result

With caches cleared and the temporary QA test removed:

```text
56 passed, 5 failed, 1 risky, 438 assertions
```

Failures:

1. `WablasWhatsappProviderTest > device info uses raw token without secret` — `Class "Silvanix\Wablas\Device" not found`.
2. `WablasWhatsappProviderTest > phone check uses raw token and wablas host` — `Class "Silvanix\Wablas\Check" not found`.
3. `MaintenanceNotificationServiceTest > it sends maintenance notification...` — returned `['Ridodwikurniawan@gmail.com']`, expected `true`.
4. `MaintenanceNotificationServiceTest > it throws exception when email delivery fails` — message includes the recipient email, expected generic.
5. `ExampleTest > logout requires post request` — `RuntimeException: Could not verify the hashed value's configuration` from the hardcoded bcrypt hash in `UserFactory` versus `BCRYPT_ROUNDS=4`.

With config cached, failure 5 disappears (57 passed, 4 failed, 1 risky). The suite is not deterministic across cache states.

---

## 7. Functional gaps and risks

- Admin Pelunasan cannot use the API (R-12).
- Public asset page exposes sensitive asset fields (R-13).
- CMS custom CSS is a stored-content sink (R-14).
- Registration/reset POST endpoints are unthrottled (R-22).
- No queue worker/scheduler; blast modes are synchronous (R-18).
- `public/storage` is not linked (R-17).
- Depreciation data is incomplete for 198/263 assets (R-20).

---

## 8. QA limitations

- JavaScript interactions (charts, discussion UI, API tester form behavior) were not exercised in a real browser.
- The WhatsApp gateway was not started (no Node/Redis/QR session).
- No load/performance test beyond smoke timing.
- The production-like database was read-only; no production writes were attempted.
