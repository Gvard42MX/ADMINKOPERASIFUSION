# SOY YPIK — Reverse-Engineering & Release-Readiness Audit

**Repository:** `C:\laragon\www\ADMINKOPERASIFUSION`  
**Audit date:** 2026-12-08  
**Application:** Sistem Operasional Yayasan YPIK PAM Jaya (Laravel 13.45.0 / PHP 8.4.27)  
**Audit type:** full read-through, route/access review, functional QA, database integrity, security, deployment readiness  
**Final verdict:** **NO-GO for production release**

---

## 1. Executive summary

The application is broad and many core flows work: public pages, the koperasi admin/member/pengawas portals, finance and asset back-office pages, and the koperasi API all returned successful responses in QA. API tokens are hashed, member data is scoped to the authenticated member, upload validation is mostly sound, and deployment caches build cleanly.

The release is nevertheless blocked by six Critical findings (R-01..R-06) and five High findings (R-07..R-11):

1. **Known default credentials remain active on 19 of 23 production-like accounts**, including `admin@ypik.local` and `sistem.management@ypik.local`.
2. **System Management login does not verify `email_verified_at` and has no captcha**; the seeded SM default password therefore authenticates directly.
3. **A fresh `php artisan migrate` fails** (`Blueprint::unsignedDecimal`), so a new environment, CI run, or disaster recovery cannot be provisioned reproducibly.
4. **The test suite is not database-isolated**; it can run against production if `.env` points there, and it is red (5 failures, 1 risky).
5. **The WhatsApp gateway is unauthenticated by default**, binds broadly, allows all CORS origins, and ships 24 npm vulnerabilities (3 critical, 11 high).
6. **`UserSeeder` shrinks the role enum**, dropping all four koperasi roles if run on production.
7. **Two confirmed 500 pages** (`/system-management/users`, `/finance/report/audit-comparison`) and an **unbalanced imported GL batch** (-893,482,234.00) make the finance/admin surface unreliable.

These are concrete, reproduced findings, not speculative hardening items. The detailed evidence, file references, and remediation order are in the linked documents.

---

## 2. Scope and safety

**In scope**

- Full application read-through: routes, controllers, middleware, services, models, views, config, seeders, tests.
- Route/access matrix and role mapping, including public and tokenless endpoints.
- Functional smoke tests across public, koperasi admin/member/pengawas, finance, asset, admin, and System Management surfaces.
- Database inventory, schema metadata, foreign-key/orphan checks, finance aggregates, and data-quality checks.
- Security review: default credentials, auth flows, rate limits, XSS/output sinks, upload validation, IDOR/member isolation, SSRF, gateway exposure, headers/CORS/cookies, logging/PII, dependency audits.
- Deployment readiness: fresh migration, test isolation, cache builds, lint sweep, queue/scheduler, storage link.

**Safety constraints honored**

- All application/database testing used the local scratch database `soy_ypik_re`.
- The production-like database `soy_ypik` was opened **read-only** for inventory and credential verification only; it was not modified.
- No real email or WhatsApp message was sent. `MAIL_MAILER=log`, `QUEUE_CONNECTION=sync`, `BLAST_EMAIL_MODE=sync`, `BLAST_WHATSAPP_MODE=sync`.
- No application code was changed. Temporary QA test data/files and test scaffolding were removed; `git status` is clean.

**Limitations**

- The WhatsApp gateway runtime (Node/Redis/QR session) was not started; gateway findings are static/config/audit-based.
- Browser JavaScript behavior and visual layout were not exhaustively tested; HTTP smoke tests and source review were used.
- Load/performance testing was limited to smoke timing; the 15-minute cold run was a cold-cache artifact, not a live defect.
- Production data was treated as evidence, not as a test fixture.

---

## 3. What passed

- **Public surface:** `/`, `/login`, `/register`, `/forgot-password`, public asset page, tracking pixel all responded as expected (200/302).
- **Koperasi:** admin dashboard, anggota, simpanan, pinjaman, laporan, pengaturan bunga, surat ketentuan, verifikasi, history, profile; member dashboard/simpanan/pinjaman/riwayat/profil/surat; pengawas dashboard and all report views — all 200.
- **Finance:** dashboard, accounts, invoices, depreciation, balance sheet, profit/loss, general ledger, journal items, report — all 200.
- **Asset:** index, komputer, register form, QR code — all 200.
- **System Management:** index, status, CMS, API tester, AI, features, maintenance — all 200.
- **API:** admin and member token issuance 201; admin simpanan/statistik/pinjaman/laporan/bukti 200; member simpanan/statistik/pinjaman 200; member laporan 403 (intended); pelunasan 403 (RBAC gap, R-12).
- **Security positives:** API tokens are SHA-256 hashed with 30-day expiry and verified-email requirement; member portal scoping is correct; upload validation is generally sound; proof downloads validate paths; composer/root npm audits are clean.
- **Deployment mechanics:** 477 PHP files lint clean, `composer validate` passes, and all three Laravel caches build successfully.

---

## 4. Document map

| Document | Purpose |
|---|---|
| `00-baseline-report.md` | Environment, database, migration, test, and deployment baseline |
| `01-route-and-access-matrix.md` | Route counts, public/tokenless endpoints, auth flows, role mapping |
| `02-security-audit.md` | Credentials, auth bypass, XSS, uploads, SSRF, gateway, headers, PII |
| `03-data-integrity-and-finance.md` | Schema/FK inventory, GL imbalance, periods, assets, seeder enum risk |
| `04-functional-qa-report.md` | Smoke matrix, confirmed 500s/404s, API flows, performance, test results |
| `05-deployment-readiness.md` | Fresh install/DR, env checklist, queue/scheduler, caches, storage |
| `06-risk-register.md` | Consolidated R-01..R-29 register with evidence and required actions |
| `07-release-gate.md` | Go/no-go verdict, gate criteria, remediation order, re-test plan |

---

## 5. Release verdict

**NO-GO.**

The application can be used for continued local QA, but it is not safe to promote to production until the Critical items (R-01..R-06) and the High items that affect release integrity (R-07..R-11) are remediated and re-tested. The minimum gate is:

1. Rotate all default credentials and close the System Management verification/captcha gap.
2. Make a fresh migration succeed on an empty database and prove rollback.
3. Isolate the test database and get the suite green and deterministic.
4. Secure or disable the WhatsApp gateway until it passes an auth/dependency review.
5. Remove the destructive role-enum DDL from seeders.
6. Fix the two 500 pages and reconcile/block the unbalanced GL import.

See `07-release-gate.md` for the ordered remediation plan and re-test checklist.
