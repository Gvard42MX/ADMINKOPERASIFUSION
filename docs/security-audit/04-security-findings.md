# 04 — Security Findings

**Project:** ADMINKOPERASIFUSION (Laravel 13.46.0 / PHP 8.4.27 / MySQL / Blade + JS / Node.js WhatsApp gateway)
**Branch / commit audited:** `ADMINKOPERASIFUSION` @ `c91884b` (working tree clean at start — see EV-01)
**Audit date:** 2026-12-11
**Standard:** OWASP Top 10:2025
**Scope note:** This is a re-audit after the P1 remediation commit `c91884b`. Findings fixed in P1 (NIK linking, installment token, API status transitions, synthetic recipient templates, security headers, forced-off debug) were re-checked and are recorded as PASS in `03-owasp-checklist.md`; they are not repeated here.

---

## How to read this document

| Field | Meaning |
|---|---|
| **Status** | `FAIL` = confirmed vulnerability or missing required control. `PARTIAL` = control exists but is incomplete. |
| **Classification** | **Confirmed** = behaviour proven from source code and/or executed test. **Potential** = the code behaviour is confirmed, but exploitability depends on deployment facts that were not verifiable (marked with the manual-verification ID that resolves it). |
| **Severity** | Qualitative (Critical / High / Medium / Low / Informational). CVSS 4.0 was **not** assigned because production topology, exposure and data volumes are unknown; a vector would be guesswork. Each severity carries a one-line justification. |
| **Evidence** | `EV-xx` = file in `docs/security-audit/evidence/`. `path:line` = source reference at commit `c91884b`. |

Line numbers refer to the file as it exists at commit `c91884b`.

## Summary table

| ID | OWASP | Title | Severity | Status | Classification |
|---|---|---|---|---|---|
| FND-01 | A08 | Loan Excel import creates active, approved, interest-free loans that bypass all business rules, the ledger and the audit trail | High | FAIL | Confirmed |
| FND-02 | A08 | Financial ledger is incomplete; several paths change balances or delete history without a journal entry | High | FAIL | Confirmed |
| FND-03 | A03 | WhatsApp gateway depends on 24 vulnerable packages (3 critical, 11 high) | High | FAIL | Confirmed |
| FND-04 | A02 / A07 | WhatsApp gateway fails open: no authentication when `API_KEY` is empty (the shipped default), all-interface bind, `CORS *`, unauthenticated Socket.IO QR broadcast | High | FAIL | Confirmed code / Potential exposure (MV-12) |
| FND-05 | A07 | CAPTCHA is machine-readable (characters are plain SVG text) | Medium | FAIL | Confirmed (dynamic, EV-06) |
| FND-06 | A07 | System Management login is a CAPTCHA-free password oracle for every account; no MFA on the root role | Medium | FAIL | Confirmed |
| FND-07 | A09 | No failed-authentication logging, no alerting, no log rotation or retention | Medium | FAIL | Confirmed |
| FND-08 | A06 | "One active loan" rule bypassable: unlimited pending applications, approval does not re-check eligibility or limit | Medium | FAIL | Confirmed |
| FND-09 | A06 | API installment endpoint uses a different, manipulable calculation from the web flow | Medium | FAIL | Confirmed |
| FND-10 | A06 / A08 | Report e-mail endpoint relays any client-supplied PDF to any address | Medium | FAIL | Confirmed |
| FND-11 | A01 / A09 | IT Support can delete System Management and other superadmin accounts; user CRUD is not audited | Medium | FAIL | Confirmed |
| FND-12 | A05 | Stored XSS via unrestricted attachment uploads to the public disk | Medium | FAIL | Confirmed (dynamic, EV-07) / Potential exposure (MV-16) |
| FND-13 | A02 / A01 | WhatsApp gateway API key displayed in plaintext to Admin and Blasting roles | Medium | FAIL | Confirmed |
| FND-14 | A02 / A03 | No CSP `script-src`; unpinned CDN scripts without SRI; vulnerable SheetJS 0.18.5 | Medium | FAIL | Confirmed |
| FND-15 | A06 | Admin loan creation bypasses the approval workflow and accepts arbitrary initial state; no maker-checker | Medium | FAIL | Confirmed |
| FND-16 | A04 | PII and financial data stored unencrypted; real financial spreadsheets tracked in Git | Medium | FAIL | Confirmed / Potential exposure (MV-14) |
| FND-17 | A07 / A06 | Disbursement bank account can be changed without re-authentication, notification or audit | Medium | FAIL | Confirmed |
| FND-18 | A08 / A10 | Several financial writes lack a transaction or row lock; GET endpoints mutate loan balances | Medium | PARTIAL | Confirmed |
| FND-19 | A10 | Raw exception messages returned to clients (30 call sites, including an unauthenticated endpoint) | Low | FAIL | Confirmed |
| FND-20 | A07 | Registration OTP attempt counter is not atomic; resend cooldown is session-bound | Low | PARTIAL | Confirmed |
| FND-21 | A07 | Account and NIK enumeration via registration; login timing difference | Low | PARTIAL | Confirmed |
| FND-22 | A07 | Weak password policy (length 8 only, no breach check) | Low | PARTIAL | Confirmed |
| FND-23 | A10 | Admin password-change endpoint always fails (namespace error) | Low | FAIL | Confirmed (dynamic, EV-08) |
| FND-24 | A07 | API bearer-token lifecycle gaps (no revocation endpoint, no scope, unlimited issuance, failures not logged) | Low | PARTIAL | Confirmed |
| FND-25 | A01 | System Management API tester can reach internal networks (SSRF); the private-network guard is bypassable | Low | PARTIAL | Confirmed code / Potential (MV-03) |
| FND-26 | A08 | `User` model mass-assignment guard covers only `id` | Low | PARTIAL | Confirmed |
| FND-27 | A03 | Vulnerable root build tooling, an untracked autoloaded package, no automated dependency scanning | Low | FAIL | Confirmed |
| FND-28 | A08 | Unverified member payment proof overwrites the loan's recorded proof | Low | FAIL | Confirmed |
| FND-29 | A06 | Interest/penalty setting changes apply retroactively to existing loans | Informational | PARTIAL | Confirmed |
| FND-30 | A10 | Route shadowing makes recipient bulk-delete / delete-all endpoints unreachable | Informational | FAIL | Confirmed (static) |

Totals: **High 4 · Medium 14 · Low 10 · Informational 2 · (Critical 0)**.

---

## High

### FND-01 — Loan Excel import creates active, approved, interest-free loans that bypass all business rules, the ledger and the audit trail

- **OWASP:** A08 Software or Data Integrity Failures (also A06)
- **Severity:** High. A routine admin feature can create disbursed debt records that are inconsistent with every financial control in the system.
- **Status / Classification:** FAIL / Confirmed (static)
- **Affected component:** Koperasi → Pinjaman → Import Excel
- **Files:**
  - `app/Imports/Koperasi/PinjamanImport.php:15-65` (`PinjamanImport::import`, `Pinjaman::create` at 52-61)
  - `app/Http/Controllers/Koperasi/PinjamanController.php:522-535` (`import`)
  - Route: `POST /koperasi/pinjaman/import` (`routes/koperasi.php:74`, permission `koperasi_pinjaman.write`)
- **Description:** Each spreadsheet row becomes a `Pinjaman` with `status = 'Aktif'` and `status_persetujuan = 'Disetujui'`, `sisa_pinjaman = nominal`, and no interest (`persentase_bunga` and `total_bunga` default to 0). The import does **not**:
  - call `PinjamanEligibilityService` (one-active-loan rule);
  - enforce `PengaturanBunga::limitUntuk` (loan limit);
  - apply the category interest rate;
  - record `LedgerService::catatPencairanPinjaman` (no disbursement journal);
  - write an `AuditService` entry;
  - set `tanggal_pencairan` (penalties are therefore computed from the possibly back-dated `tanggal_pengajuan`, see `app/Models/Koperasi/Pinjaman.php:80`);
  - run inside a DB transaction (a failure mid-file leaves a partial import).

  Invalid rows (unknown member, nominal below 1000) are skipped silently.
- **Evidence:** `PinjamanImport.php:52-61` contains the only write and no calls to the services above (`grep -n "LedgerService\|AuditService\|DB::transaction\|Eligibility" app/Imports/Koperasi/PinjamanImport.php` returns nothing).
- **Reproduction (staging only):**
  1. Log in as Admin Koperasi.
  2. Download the template (`GET /koperasi/pinjaman/template`).
  3. Add a row for a member who already has an active loan, with a nominal above the configured limit and a back-dated date.
  4. Import it.
  5. Observe a second active loan with 0 interest, no `jurnal_keuangan` row with `jenis = PENCAIRAN_PINJAMAN` for it, and no `activity_logs` entry.
- **Exploitation scenario:** An insider (or anyone with a compromised admin session) creates interest-free loans for themselves or associates, exceeding limits, with no journal trail; these never appear in the journal-based API report (`/api/v1/laporan`).
- **Impact:** Direct financial loss (unearned interest, uncontrolled disbursement), misstatement of reports, no accountability trail.
- **Remediation:** Route imports through the same domain service as manual creation: eligibility check, limit check, category interest, ledger entry and audit entry, all inside one `DB::transaction` per file (all-or-nothing). Make imported loans `Pengajuan` (pending approval) rather than `Aktif`, or require a second approver. Return a per-row error report instead of silently skipping rows.
- **Verification:** Add a feature test that imports a row violating each rule (active debt, over-limit) and asserts rejection; another that asserts a valid import produces a `PENCAIRAN_PINJAMAN` journal and an `activity_logs` row; and a test that a malformed row rolls back the whole file.

### FND-02 — Financial ledger is incomplete; several paths change balances or delete history without a journal entry

- **OWASP:** A08 (also A06, A09)
- **Severity:** High. The system has two diverging "sources of truth" for cooperative money; reports can disagree and history can be silently rewritten.
- **Status / Classification:** FAIL / Confirmed (static)
- **Affected component:** Koperasi members, savings, business cash, reports
- **Files / functions:**

  | Path | Location | Problem |
  |---|---|---|
  | `AnggotaController::update` | `app/Http/Controllers/Koperasi/AnggotaController.php:98-140` | Admin types new `simpanan_pokok / wajib / sukarela` balances. Line 124 overwrites the nominal of the **first** savings transaction of each type, or **deletes** it when the new value is 0. Line 126 creates a transaction. No `LedgerService` call; the deleted/overwritten amounts are not reversed in `jurnal_keuangan`. |
  | `AnggotaController::store` | same file, `:29-86` (`TransaksiSimpanan::create` at `:71`) | Initial `simpanan_pokok` creates a savings transaction without a journal entry. |
  | `SimpananImport::import` | `app/Imports/Koperasi/SimpananImport.php:27-92` (`create` at `:81`) | Transactional and locked, but no journal entry and no audit entry. |
  | `KasUsahaController::store / update / destroy` | `app/Http/Controllers/Koperasi/KasUsahaController.php:38, 65, 81-88` | Business-cash entries are freely edited and **hard-deleted** (`:84`). An activity-log snapshot is kept, but there is no journal and no reversal. |
  | Report sources | `app/Http/Controllers/Koperasi/LaporanController.php:35, 52, 83` vs `app/Http/Controllers/Koperasi/Api/LaporanController.php:18, 36` | The web report reads operational tables; the API report and the payment-proof PDF (`Api/BuktiController`) read `jurnal_keuangan`. The two diverge whenever any path above is used. |
- **Evidence:** Static reading of the files above; `grep -n "LedgerService" app/Http/Controllers/Koperasi/AnggotaController.php app/Http/Controllers/Koperasi/KasUsahaController.php app/Imports/Koperasi/*.php` returns nothing.
- **Reproduction (staging only):**
  1. Note a member's savings total, and the sum of `jurnal_keuangan` rows with `jenis` in (`SETORAN_SIMPANAN`, `PENARIKAN_SIMPANAN`) for that `anggota_id`.
  2. As Admin Koperasi, edit the member and change `simpanan_wajib`.
  3. Re-run the sum. The balance changed but the journal did not, and one historical transaction was overwritten or deleted.
- **Exploitation scenario:** An admin quietly lowers or raises a member's balance through "edit member". The only trace is the activity-log diff, which no one is alerted to (see FND-07). The journal-based report keeps showing the old figures, so the change is hard to spot.
- **Impact:** Loss of financial integrity and non-repudiation, inaccurate statutory reports, unreconcilable member balances.
- **Remediation:**
  - Make `jurnal_keuangan` append-only and authoritative. Every balance change must go through `LedgerService` inside the same transaction.
  - Replace "edit balance" with explicit adjustment transactions that carry a reason (and, ideally, a second approver).
  - Replace hard deletes with reversing entries.
  - Generate every report from one source.
- **Verification:** Add a reconciliation test asserting that, for every member, the operational savings balance equals the journal balance after each admin operation. Add a scheduled read-only reconciliation query (MV-11) that alerts on mismatch.

### FND-03 — WhatsApp gateway depends on 24 vulnerable packages (3 critical, 11 high)

- **OWASP:** A03 Software Supply Chain Failures
- **Severity:** High. These are internet-facing parsing and transport libraries (Express, Socket.IO, `ws`, the WhatsApp protocol stack) with critical advisories, including code injection and IP spoofing.
- **Status / Classification:** FAIL / Confirmed (`npm audit` against the committed lockfile)
- **Affected component:** `whatsapp-gateway/` (Node.js service)
- **Files:** `whatsapp-gateway/package.json`, `whatsapp-gateway/package-lock.json`
- **Description:** `npm audit --package-lock-only` reports 24 advisories: 3 critical, 11 high, 10 moderate. Notable ones:
  - `@whiskeysockets/baileys <=6.7.21`: message spoofing / app-state corruption (GHSA-qvv5-jq5g-4cgg, critical).
  - `protobufjs <=7.6.5`: code injection (GHSA-66ff-xgx4-vchm, critical).
  - `proxy-addr`: IP spoofing (GHSA-jqcg-44mw-7w3h, critical).
  - `axios`: SSRF and prototype-pollution auth bypass (high).
  - `body-parser`, `path-to-regexp`, `engine.io`, `socket.io-parser`, `ws`: denial of service and memory disclosure (high).
  - `form-data`: CRLF injection (high).
  - `sharp`: libvips / libheif / librsvg CVEs (high).
- **Evidence:** EV-05 (full list with advisory IDs).
- **Exploitation scenario:** A crafted WhatsApp protocol message or HTTP/WebSocket request crashes or compromises the gateway process. That process holds the linked WhatsApp session and can message every member.
- **Impact:** Account takeover of the organisation's WhatsApp sender, mass spam or phishing to members, service outage.
- **Remediation:** Upgrade to patched versions (`npm audit fix`; Baileys needs a major-version review), commit the new lockfile, and add `npm audit --audit-level=high` to CI or a release checklist. Re-test pairing, send and blast after upgrading.
- **Verification:** `npm audit --package-lock-only` in `whatsapp-gateway/` reports 0 critical / 0 high; smoke-test the device connect, send-message and blast endpoints in staging.

### FND-04 — WhatsApp gateway fails open: no authentication when `API_KEY` is empty, all-interface bind, `CORS *`, unauthenticated Socket.IO QR broadcast

- **OWASP:** A02 Security Misconfiguration / A07 Authentication Failures
- **Severity:** High. If deployed with the shipped defaults, anyone who can reach the port can send WhatsApp messages as the organisation, reset devices, or link their own phone to the organisation's WhatsApp account.
- **Status / Classification:** FAIL / Confirmed code behaviour; production exposure is Potential (resolve via MV-12)
- **Affected component:** `whatsapp-gateway/`
- **Files:**
  - `whatsapp-gateway/src/app.js:24-41`: the API-key middleware is registered **only if** `env.API_KEY` is truthy (fail-open). Comparison at `:31` is not constant-time.
  - `whatsapp-gateway/.env.example:18`: `API_KEY=` ships empty (EV-15).
  - `whatsapp-gateway/src/app.js:11`: `app.use(cors())` allows any origin.
  - `whatsapp-gateway/server.js:34`: `server.listen(env.PORT)` binds to all interfaces.
  - `whatsapp-gateway/server.js:12-20`: when `SOCKET_ENABLED=true`, Socket.IO runs with `cors: { origin: '*' }` and **no authentication** (the Express API-key middleware does not apply to Socket.IO).
  - `whatsapp-gateway/src/whatsapp/client.js:354`: `emit('wa:qr', { …qr, qrDataUrl })` broadcasts the pairing QR to every connected socket.
- **Exploitation scenario:**
  - An attacker on the same network (or the internet, if the port is exposed) calls `POST /send-message`, `POST /blast` or `POST /devices/reset`.
  - With sockets enabled, the attacker connects to Socket.IO, waits for `wa:qr`, and scans it to link their own device to the organisation's WhatsApp account.
  - Because CORS is `*`, a malicious web page opened by an internal user can also drive the gateway through `localhost`.
- **Impact:** Impersonation of the organisation to all members (phishing, fraudulent payment instructions), loss of the WhatsApp channel, reputational damage.
- **Remediation:**
  - Fail closed: refuse to start when `API_KEY` is empty (or when `NODE_ENV=production` and the key is shorter than 32 characters).
  - Compare keys with `crypto.timingSafeEqual`.
  - Bind to `127.0.0.1` by default (`HOST` env var).
  - Restrict CORS to the Laravel origin or disable it (server-to-server calls do not need CORS).
  - Require the API key or a signed token in the Socket.IO handshake (`io.use(...)`), and never broadcast QR codes to unauthenticated sockets.
- **Verification:**
  - Start the gateway with an empty `API_KEY`; expect a startup failure.
  - With a key set, `curl -X POST http://host:3010/send-message` without the header returns 401.
  - `ss -ltnp` / `netstat -ano` shows a listener on `127.0.0.1:3010` only.
  - A Socket.IO client without credentials is disconnected.

---

## Medium

### FND-05 — CAPTCHA is machine-readable

- **OWASP:** A07 Authentication Failures
- **Severity:** Medium. The CAPTCHA is the main anti-automation control on login and registration (rate limits are per IP only), and it can be solved with a regular expression.
- **Status / Classification:** FAIL / Confirmed (dynamic, EV-06)
- **Files:**
  - `app/Services/Koperasi/CaptchaService.php:75`: each character is emitted as `<text …>{$char}</text>` inside the SVG.
  - Served at `GET /captcha` (`routes/web.php:81`).
  - Consumed in `LoginController::authenticate` (`app/Http/Controllers/Auth/LoginController.php:38`) and `RegisterController::register` (`app/Http/Controllers/Auth/RegisterController.php:68`).
- **Evidence:** EV-06. Rendering with code `K7QX2` and extracting the `<text>` nodes returns `K7QX2`.
- **Reproduction:** `curl -c jar https://<host>/captcha | grep -o '<text[^>]*>[^<]*' | sed 's/.*>//' | tr -d '\n'` prints the code. Submit it with `-b jar` and it is accepted.
- **Exploitation scenario:** A credential-stuffing script fetches `/captcha`, parses the code, and submits the login with it. It is limited only by the per-IP throttle (5/min), so it can be distributed across IPs.
- **Impact:** The CAPTCHA provides no protection against automated password guessing or mass registration.
- **Remediation:** Replace it with an established challenge (e.g. Cloudflare Turnstile, hCaptcha, reCAPTCHA) verified server-side. Or, at minimum, render a raster image with distortion and no text nodes. Pair it with per-account throttling (FND-06).
- **Verification:** Repeat EV-06; extracting the code from the response must not be possible. A feature test asserting `/captcha` does not contain the session code in clear text.

### FND-06 — System Management login is a CAPTCHA-free password oracle for every account; no MFA on the root role

- **OWASP:** A07 Authentication Failures
- **Severity:** Medium. It bypasses the login CAPTCHA and allows password spraying against all users; the root role, which can change permissions and reset passwords, has only a password.
- **Status / Classification:** FAIL / Confirmed (static)
- **Files:**
  - `app/Http/Controllers/SystemManagementController.php:40-89` (`authenticate`):
    - `Auth::attempt` at `:52` runs for **any** user.
    - If the password is right but the role is not System Management, the distinct message "Halaman ini hanya untuk akun Sistem Management." is returned (`:62`).
    - Wrong passwords get a different message (`:54`).
  - Throttle: `app/Providers/AppServiceProvider.php:145-160`, keyed on **email + IP**, 3/min. Rotating the email bypasses it per IP.
  - Main login throttle: `app/Providers/AppServiceProvider.php:129-131`, 5/min per IP, with no per-account lockout.
  - Neither login has MFA. No CAPTCHA on the System Management login.
- **Exploitation scenario:** An attacker sprays one common password across a list of staff e-mails through `/system-management/login` (no CAPTCHA, independent throttle bucket per e-mail). The response text reveals which account accepted the password. The attacker then logs in through the normal login.
- **Impact:** Account compromise, up to the root role if its password is weak or reused.
- **Remediation:**
  - Return the same generic error for "wrong password" and "wrong role".
  - Check the role **before** verifying the password (look up the user by e-mail, then reject non-SM users with the generic message after a dummy hash check).
  - Add a CAPTCHA to the System Management login, an IP-wide throttle in addition to the email+IP key, and per-account progressive lockout.
  - Require TOTP / WebAuthn MFA for the System Management and IT Support roles.
- **Verification:**
  - Feature test: a non-SM user with a correct password on `/system-management/login` gets exactly the same response as a wrong password.
  - Test that the 4th attempt from one IP with different e-mails is throttled.
  - Manual check that an SM login prompts for a second factor.

### FND-07 — No failed-authentication logging, no alerting, no log rotation or retention

- **OWASP:** A09 Security Logging and Alerting Failures
- **Severity:** Medium. Brute-force (FND-05/06), insider balance edits (FND-02) and privilege abuse (FND-11) would go unnoticed.
- **Status / Classification:** FAIL / Confirmed (static)
- **Files / observations:**

  | Area | Observation |
  |---|---|
  | **Audit trail** (exists) | `AuditService::catat` (`app/Services/Koperasi/AuditService.php`) records successful business actions with before/after, user, IP and UA. |
  | **Access log** (exists) | `RequestAuditService::record` (`app/Services/SystemManagement/RequestAuditService.php:41-56`) logs every request: method, route, status, user, IP, query **keys** only. |
  | **Failed authentication** (missing) | Failed web login (`LoginController.php:51-56`), failed System Management login (`SystemManagementController.php:52-56`), failed OTP (`RegisterController.php:182-185`, `ResetPasswordController.php:129-135`) and failed API token requests (`ApiTokenController.php:25-27`) write **no** security event. In the access log a failed login is a `302` indistinguishable from a successful one. |
  | **Alerting** (missing) | No notification channel (mail/Slack/WhatsApp) for security events anywhere in the code base; nothing watches the audit tables. |
  | **Retention** (missing) | `config/logging.php:56` routes `stack` to the `single` channel: one unbounded `laravel.log`, no rotation. No pruning of `system_access_logs` / `activity_logs`, so growth is unbounded and there is no defined retention period. |
  | **Privileged actions** (not audited) | User create/update/delete (`UserManagementController`), password resets by System Management (`SystemManagementController.php:229-250`), permission overrides (`:252-282`; only `updated_by` is stored) and bank-account changes (FND-17). |
- **Impact:** Attacks and insider fraud cannot be detected in time; incident investigation lacks data; storage exhaustion risk.
- **Remediation:**
  - Emit structured security events (`auth.login_failed`, `auth.otp_failed`, `auth.lockout`, `admin.user_deleted`, `admin.permission_changed`, `profile.bank_changed`, `ledger.manual_adjustment`) to a dedicated log channel.
  - Add threshold alerts, e.g. N failed logins per account/IP in M minutes, any root login, any permission change, any balance adjustment above X.
  - Switch to the `daily` channel (or ship logs to a SIEM) with a documented retention (e.g. 90 days hot, 1 year archive).
  - Add `model:prune` for access logs according to that policy.
- **Verification:** A test asserting a failed login creates a security-event record; manually triggering the alert threshold in staging and confirming delivery (MV-13).

### FND-08 — "One active loan" rule bypassable: unlimited pending applications, approval does not re-check eligibility or limit

- **OWASP:** A06 Insecure Design
- **Severity:** Medium. The business rule exists but is enforced only at submission time and does not count pending applications. A human approval step remains, which limits the impact.
- **Status / Classification:** FAIL / Confirmed (static)
- **Files:**
  - `app/Services/Koperasi/PinjamanEligibilityService.php:12-24`: `utangAktif()` counts only loans that are `Aktif/Menunggak` **or** `status_persetujuan = Disetujui`. A pending application (`Pengajuan` / `Menunggu`) does not count.
  - `app/Http/Controllers/Koperasi/MemberPortalController.php:76-145`: `storePinjaman` checks eligibility, then creates the loan (`:124`) with no lock and no "pending application exists" check.
  - `app/Http/Controllers/Koperasi/PinjamanController.php:168-246`: `acc` re-checks only `status === 'Pengajuan'`. It does **not** call `PinjamanEligibilityService` and does not re-check `PengaturanBunga::limitUntuk`.
  - `app/Http/Controllers/Koperasi/Api/PinjamanController.php:229-253` (`approval`) and `:124-227` (`update`, activation) behave the same.
- **Reproduction (staging):**
  1. As a member with no debt, submit a loan application.
  2. Submit a second application with different values (the `no_duplicate` middleware only blocks identical payloads within 10 s).
  3. Both are listed as pending.
  4. As admin, ACC both. The member now has two active loans.
- **Impact:** Over-lending beyond policy and member over-indebtedness. The approving admin may not notice because each application looks valid in isolation.
- **Remediation:**
  - Treat `Pengajuan` as blocking in `utangAktif` (or add a "pending application exists" rule).
  - Re-run eligibility and limit checks inside the `acc` / `approval` / activation transaction, after `lockForUpdate` on the member's loans.
  - Consider a unique partial index on (anggota_id) for open loans.
- **Verification:** Feature tests: a second application while one is pending is rejected; approving a loan while another is active is rejected inside the lock.

### FND-09 — API installment endpoint uses a different, manipulable calculation from the web flow

- **OWASP:** A06 Insecure Design (financial calculation integrity)
- **Severity:** Medium. An admin-only API, but it lets loan state diverge from policy and from the web flow.
- **Status / Classification:** FAIL / Confirmed (static)
- **Files:** `app/Http/Controllers/Koperasi/Api/PembayaranCicilanController.php`
  - `store` (`:25-86`): `nominal_pokok` is any integer ≥ 1 (`:29`), yet every call increments `jumlah_cicilan_dibayar` by one (`:61`) with no upper bound against `tenor`. `denda` is free input, not reconciled with the loan's accrued `denda`, and the loan's `denda` field is never cleared. Status is forced to `Aktif` even when arrears remain.
  - `update` (`:88-114`): edits `denda` / date / method of a recorded payment and rewrites its journal amount, but does not adjust `pinjaman.sisa_pinjaman`. No transaction or lock.
  - The web flow (`PinjamanController::bayar`, `app/Http/Controllers/Koperasi/PinjamanController.php:330-455`) computes the installment from the remaining balance, settles the accrued penalty and validates `cicilan_ke`. The two paths disagree.
- **Exploitation scenario:** Recording N payments of Rp 1 through the API marks N installments as paid. That moves the due date forward (`Pinjaman::hitungDenda` derives the due date from `jumlah_cicilan_dibayar`, `app/Models/Koperasi/Pinjaman.php:80-81`), so penalties stop accruing while almost nothing is repaid.
- **Impact:** Penalty avoidance, inaccurate arrears status, journal and balance mismatch.
- **Remediation:**
  - Have the API call the same domain service as the web flow: computed installment amount, `cicilan_ke` token, penalty settlement, bound `jumlah_cicilan_dibayar <= tenor`.
  - Make `update` a reversal-plus-new-entry operation inside a transaction.
  - Allow partial payments only as an explicit type that does not advance the installment counter.
- **Verification:** Feature tests: a Rp 1 API payment is rejected or does not advance `jumlah_cicilan_dibayar`; the 13th payment on a 12-month loan is rejected; after an API `update`, the journal total still equals the loan's paid amount.

### FND-10 — Report e-mail endpoint relays any client-supplied PDF to any address

- **OWASP:** A06 Insecure Design / A08 Data Integrity (also A01)
- **Severity:** Medium. It uses the organisation's mail server and name to send arbitrary content.
- **Status / Classification:** FAIL / Confirmed (static). This item was already listed as pending P2 work.
- **Files:**
  - `app/Http/Controllers/Koperasi/Api/LaporanController.php:104-134` (`kirimEmail`): validates `email` and an uploaded `pdf` (any PDF, up to 10 MB) and sends it (`:120`) to the given address.
  - Route `POST /koperasi/laporan/kirim-email` (`routes/koperasi.php:115-117`), permission `koperasi_laporan.read`. Roles with it: Admin Koperasi, **Pembina** (read-only role), IT Support, System Management. Throttle `email-relay` = 3/min per IP (`AppServiceProvider.php:141-143`).
- **Exploitation scenario:**
  - A Pembina (read-only) account, or a compromised session, sends a forged "Laporan Keuangan" PDF from the official mailbox to members or external parties, e.g. with fake bank details.
  - Alternatively, it exfiltrates real reports to a personal address.
- **Impact:** Phishing under the organisation's identity, data exfiltration, SPF/DKIM reputation damage. The PDF content is never server-generated, so its integrity is not guaranteed.
- **Remediation:**
  - Generate the PDF server-side from the requested period instead of accepting an upload.
  - Restrict recipients to an allow-list (registered member e-mails or configured addresses).
  - Require a write-level permission rather than `.read`, and log the recipient (already done) plus the content hash.
- **Verification:** A feature test that an uploaded `pdf` field is ignored or rejected, that a non-allow-listed recipient is rejected, and that Pembina receives 403.

### FND-11 — IT Support can delete System Management and other superadmin accounts; user CRUD is not audited

- **OWASP:** A01 Broken Access Control (also A09)
- **Severity:** Medium. It breaks the documented hierarchy, where only System Management may modify privileged accounts, and is not traceable in the business audit log.
- **Status / Classification:** FAIL / Confirmed (static)
- **Files:**
  - `app/Http/Controllers/User/UserManagementController.php:197-212` (`delete`) calls `UserService::deleteUser` (`app/Services/User/UserService.php:106-113`) with **no** `ensureCanModifyTargetUser` check.
  - Compare `update` (`:120-138`), which enforces `ensureCanModifyTargetUser` (`:235-245`): non-SM users cannot modify IT Support / System Management accounts.
  - Route `DELETE /user-database/{id}` requires `user_management.delete` (`routes/web.php:358-360`), granted to IT Support by `config/role_permission.php:11`.
  - No `AuditService::catat` call in `store`, `update`, `updatePassword` or `delete`. Only the generic access log records the HTTP request.
- **Reproduction (staging):** As IT Support, call `DELETE /user-database/{uuid-of-System-Management-user}` with a valid CSRF token. Expect 403; actual result is that the account is deleted.
- **Impact:** A lower-privileged admin can remove the root account (denial of administration) or other admins' accounts, with no business audit trail.
- **Remediation:** Call `ensureCanModifyTargetUser` (or a Policy) in `delete`. Forbid self-deletion and deletion of the last System Management account. Prefer soft-delete. Write `AuditService` entries for all user-management actions.
- **Verification:** A feature test that IT Support deleting a System Management user gets 403 and the row remains; that deletion creates an `activity_logs` entry.

### FND-12 — Stored XSS via unrestricted attachment uploads to the public disk

- **OWASP:** A05 Injection (XSS) (also A02)
- **Severity:** Medium. Requires an authenticated staff role to upload, but the payload executes in the application origin for any user who opens the link.
- **Status / Classification:** FAIL / Confirmed (dynamic file-naming test, EV-07). Exposure is Potential: it requires `public/storage` to be linked (`php artisan storage:link`, standard in deployments; absent locally). Resolve via MV-16.
- **Files:**
  - `app/Http/Requests/AnnouncementRequest.php:19`: `'attachment' => ['nullable', 'file', 'max:2048']` (no `mimes`). Stored on the **public** disk in `app/Http/Controllers/Admin/AnnouncementController.php:102` and `:162`.
  - `app/Http/Controllers/Admin/BlastController.php:1585` and `:2048`: `'attachments.*' => 'nullable|file|max:5120'` (no `mimes`). Stored on the public disk in `storeEmailAttachments` (`:3485-3495`).
  - Laravel's `store()` names the file `hashName()` with the extension guessed from content. EV-07 shows HTML content gets `.html` and SVG gets `.svg`; PHP content gets no extension, so it is not executable.
- **Exploitation scenario:** A Blasting or Admin user (or a compromised account) uploads an `.html` / `.svg` attachment containing JavaScript. Any staff member who opens `https://<host>/storage/announcements/<hash>.html` runs that script in the app origin. The script can read CSRF tokens from same-origin pages and perform actions as the victim, for example a System Management user.
- **Impact:** Privilege escalation from Blasting/Admin to any victim's role.
- **Remediation:**
  - Add an explicit allow-list (`mimes:pdf,jpg,jpeg,png,docx,xlsx`) to both rules.
  - Store attachments on a private disk and serve them through a controller with `Content-Disposition: attachment` and `X-Content-Type-Options: nosniff`.
  - Optionally serve user content from a separate cookieless domain.
- **Verification:** A feature test that uploading an HTML or SVG file is rejected; in staging, confirm `/storage/...` no longer serves `text/html` for uploads.

### FND-13 — WhatsApp gateway API key displayed in plaintext to Admin and Blasting roles

- **OWASP:** A02 Security Misconfiguration / A01
- **Severity:** Medium. Anyone holding the key can call the gateway directly, bypassing Laravel's authorization, rate limits and logging.
- **Status / Classification:** FAIL / Confirmed (static)
- **Files:**
  - `app/Http/Controllers/Admin/BlastController.php:159-180` (`whatsappManagePhone`): `'api_key_display' => $rawApiKey` (`:170`).
  - Rendered at `resources/views/admin/blast/whatsapp-manage.blade.php:282`.
  - Allowed roles (`hasWhatsappDeviceControlAccess`, `:4142-4151`): Admin, IT Support, System Management, Blasting.
  - `BlastController::whatsapp` (`:136`) also passes the raw key to its view; it is not rendered there, but it is in the view data.
- **Impact:** Credential disclosure to non-root roles. Combined with FND-04, it gives full gateway control outside the application.
- **Remediation:** Render only `api_key_masked` (already computed). Never pass the raw key to views. Rotate the key after the fix.
- **Verification:** View the page source as Blasting; the full key must not appear. `grep -rn "api_key_display" resources/views` returns nothing.

### FND-14 — No CSP `script-src`; unpinned CDN scripts without SRI; vulnerable SheetJS 0.18.5

- **OWASP:** A02 Security Misconfiguration / A03 Supply Chain
- **Severity:** Medium. Any compromise of `unpkg`, `jsdelivr`, `cdn.tailwindcss.com` or the `lucide@latest` package executes in every logged-in session, and there is no CSP to limit XSS impact.
- **Status / Classification:** FAIL / Confirmed (static, EV-12). Self-hosting with SRI was already listed as pending P2 work.
- **Files:**
  - `app/Http/Middleware/SecurityHeaders.php:29`: CSP is `frame-ancestors 'self'; base-uri 'self'; object-src 'none'`, with no `script-src` / `default-src`.
  - `resources/views/koperasi/layouts/app.blade.php`:
    - `:31` `https://cdn.tailwindcss.com` (a development JIT compiler, not for production);
    - `:54` `https://cdn.jsdelivr.net/npm/chart.js` (no version);
    - `:55` `https://unpkg.com/lucide@latest` (moving target).
  - `resources/views/auth/register.blade.php:14` and `resources/views/auth/verify-otp.blade.php:14`: `lucide@latest`.
  - `resources/views/admin/blast/whatsapp.blade.php:1190`: SheetJS `xlsx/0.18.5`, affected by CVE-2023-30533 (prototype pollution) and CVE-2024-22363 (ReDoS) when parsing untrusted spreadsheets.
  - 0 `integrity=` attributes in all views (EV-12).
- **Impact:** A third-party compromise leads to session hijack in the admin and member portals; client-side exploitation of crafted spreadsheets.
- **Remediation:**
  - Build assets locally with Vite (the project already has `vite.config.js`) or pin exact versions with `integrity` + `crossorigin`.
  - Upgrade SheetJS to ≥ 0.20.2 from the official CDN, or self-host it.
  - Then add a CSP with `script-src 'self' 'nonce-…'`, moving inline scripts to nonce-tagged blocks.
- **Verification:**
  - `grep -rn "@latest\|cdn.tailwindcss" resources/views` returns nothing.
  - Every remaining external `<script>` has `integrity`.
  - The response header includes `script-src`; the browser console shows no CSP violations on the main pages.

### FND-15 — Admin loan creation bypasses the approval workflow and accepts arbitrary initial state; no maker-checker

- **OWASP:** A06 Insecure Design (separation of duties)
- **Severity:** Medium. One person can create, approve and disburse a loan in one step, with any initial status.
- **Status / Classification:** FAIL / Confirmed (static). Whether a second approver is required is an **open business decision** (maker-checker for pelunasan/approval).
- **Files:** `app/Http/Controllers/Koperasi/PinjamanController.php:91-166` (`store`)
  - Accepts `status` ∈ {Aktif, Menunggak, **Lunas**} (`:98`) and any `jumlah_cicilan_dibayar`.
  - Sets `status_persetujuan = 'Disetujui'` immediately (`:155`).
  - Records a disbursement journal (`:162`).
  - A loan created as `Lunas` therefore has a disbursement journal entry, `sisa_pinjaman = 0`, and **no** repayment records.
  - The ACC rate override (`acc`, `:189-196`) requires a reason and is audited (P1 fix), but no second approver exists for ACC, settlement (`PelunasanController`) or manual payments.
- **Impact:** Fictitious "repaid" loans, disbursement without a second control, and a ledger that cannot be reconciled (repayments missing).
- **Remediation:**
  - Restrict manual creation to `Pengajuan` (pending) status; use a separate, audited "historical loan migration" flow for legacy data.
  - Implement maker-checker (a different user must approve disbursement and settlement) once the business decision is made.
- **Verification:** A feature test that `POST /koperasi/pinjaman` with `status=Lunas` is rejected; with maker-checker enabled, the creator cannot approve their own loan.

### FND-16 — PII and financial data stored unencrypted; real financial spreadsheets tracked in Git

- **OWASP:** A04 Cryptographic Failures
- **Severity:** Medium. NIK (national ID), bank account numbers, addresses and KTP images are high-value identity-fraud data.
- **Status / Classification:** FAIL / Confirmed (static). Repository visibility on GitHub is **not verified** (`gh` CLI unavailable, see MV-14).
- **Observations:**
  - `users.nik`, `users.no_rekening`, `users.alamat`, `users.no_hp` and `anggota_koperasi.nik` are stored in plaintext. There are no `encrypted` casts in `app/Models/User.php:43-49` or `app/Models/Koperasi/AnggotaKoperasi.php:206-209`.
  - Identity documents (`ProfileController::storeVerifikasi`, `app/Http/Controllers/Koperasi/ProfileController.php:49-83`) are stored unencrypted on the local disk under `storage/app/verifikasi`. Access control on download exists (PASS, A01-04).
  - Tracked files (EV-14) include what appear to be real organisational financial statements:
    - `docs/BUKU BESAR 2025 FIX.xlsx`
    - `docs/LABA RUGI 2025 FIX.xlsx`
    - `docs/LEMBAR SALDO 2025 FIX.xlsx`
    - `resources/finance-templates/*/…2025.xlsx`
    - `resources/asset-templates/computer/LIST KOMPUTER (REV) (3).xlsx`
  - The previous audit noted personal data in **Git history** (recipient templates replaced in P1). Purging history is an open owner decision.
- **Impact:** A database dump, backup leak or repository exposure discloses citizens' identity and banking data. Regulatory exposure under Indonesia's personal data protection law (UU PDP No. 27/2022).
- **Remediation:**
  - Apply Laravel `encrypted` casts (plus a blind-index column for NIK uniqueness and lookup) to NIK and bank account fields.
  - Store identity documents encrypted (`Crypt::encrypt` of contents, or an encrypted disk) with a retention period.
  - Remove real financial workbooks from the repository, keeping synthetic templates only.
  - Decide on history rewriting (`git filter-repo`) and rotate anything that was exposed.
- **Verification:** A raw DB `SELECT nik FROM users LIMIT 1` returns ciphertext. `git ls-files '*.xlsx'` lists only synthetic templates. MV-14 confirms repository visibility.

### FND-17 — Disbursement bank account can be changed without re-authentication, notification or audit

- **OWASP:** A07 Authentication Failures / A06 Insecure Design
- **Severity:** Medium. Loan funds are disbursed to the account in the profile; a hijacked session can redirect them silently.
- **Status / Classification:** FAIL / Confirmed (static)
- **Files:**
  - `app/Http/Controllers/Koperasi/ProfileController.php:20-47` (`update`): `nama_bank` and `no_rekening` are updated (`:39`) with no `password.confirm`, no OTP, no notification to the old e-mail or phone, and **no** `AuditService` entry.
  - Disbursement validation compares the requested account with the profile account (`BankPencairan::validationError`, called in `MemberPortalController.php` and `PinjamanController.php:110-115`), so changing the profile changes what counts as valid.
  - No route in the application uses the `password.confirm` middleware (grep).
- **Exploitation scenario:** An attacker with a stolen member session changes the bank account and then applies for a loan, or waits for an approved disbursement. The admin sees a "valid" matching account.
- **Impact:** Theft of loan disbursements; disputes with no audit evidence.
- **Remediation:**
  - Require re-authentication (password or OTP) for bank-account changes.
  - Notify the member through the previous e-mail/phone.
  - Log the change with before/after (masked) values.
  - Optionally apply a cooling-off period, or admin re-verification, before a new account can receive disbursements.
- **Verification:** A feature test that a bank change without a fresh password confirmation is redirected to the confirm page; that a successful change writes an `activity_logs` row and sends a notification.

### FND-18 — Several financial writes lack a transaction or row lock; GET endpoints mutate loan balances

- **OWASP:** A08 Data Integrity (race conditions) / A10 (rollback)
- **Severity:** Medium. The core payment, settlement and approval paths are correctly locked (PASS, A08-01), but the remaining paths can produce lost updates or partial writes under concurrency or failure.
- **Status / Classification:** PARTIAL / Confirmed (static)
- **Files:**
  - `PinjamanController::store` (`app/Http/Controllers/Koperasi/PinjamanController.php:144-162`): `Pinjaman::create` and `LedgerService::catatPencairanPinjaman` run outside a transaction, so a ledger failure leaves a loan with no journal.
  - `PinjamanController::tolak` (`:248-267`): no lock. A reject that races an ACC can overwrite an already-disbursed loan to `Ditolak`, leaving the disbursement journal orphaned.
  - `Api/PinjamanController::approval` (`:229-253`) and `batalkan` (`:274-297`): no lock / transaction.
  - `Api/PembayaranCicilanController::update` (`:88-114`): payment and journal updated without a transaction.
  - **GET side effects:**
    - `PinjamanController::show` (`:269-271`) calls `Pinjaman::sinkronDenda()` on every view.
    - The `index` methods call `PinjamanDendaService::sinkronHarianJikaPerlu()`.
    - `sinkronDenda` (`app/Models/Koperasi/Pinjaman.php:95-109`) writes `sisa_pinjaman` from the in-memory value without `lockForUpdate`. A page view that races a payment (which does lock) can write back a stale balance.
    - Read-only roles (Pembina) therefore trigger writes.
- **Impact:** Lost updates on loan balance, orphaned journal entries, inconsistent status. These are low-probability but high-impact on money.
- **Remediation:**
  - Wrap each multi-write operation in `DB::transaction` with `lockForUpdate` on the loan row.
  - Make `sinkronDenda` load the row with `lockForUpdate` inside a transaction, or compute penalties only in the scheduled job (`koperasi:hitung-denda`) and never on GET.
- **Verification:** A concurrency test (two parallel requests: ACC + tolak; payment + `show`) asserting the final state is consistent; a test that a GET request does not change `updated_at` on the loan.

---

## Low

### FND-19 — Raw exception messages returned to clients (30 call sites, including an unauthenticated endpoint)

- **OWASP:** A10 Mishandling of Exceptional Conditions
- **Severity:** Low. Information disclosure (SQL fragments, paths, internal hostnames from Guzzle errors); APP_DEBUG is already forced off.
- **Status / Classification:** FAIL / Confirmed (static, EV-13)
- **Files (examples):**
  - `app/Http/Controllers/Report/MaintenanceReportController.php:93-98` (`store`, **public** route `POST /maintenance-report/submit`).
  - `app/Http/Controllers/Koperasi/SimpananController.php:253` ("Import gagal: " + message).
  - `app/Http/Controllers/User/UserManagementController.php:80-85, 112-117, 132-137, 189-194, 206-211`.
  - `app/Http/Controllers/SystemManagementController.php` (API tester / AI executor bodies).
  - `app/Http/Controllers/Admin/BlastController.php` (gateway exception messages).
  - Full list in EV-13. Several also pass `$e->getCode()` as the HTTP status. A `QueryException` code such as `"23000"` is not a valid status, which turns a handled error into an unhandled 500.
- **Remediation:** Log the exception with `report($e)` and return a generic message plus a correlation ID. Map only known domain exceptions to user-facing text; never use `getCode()` as an HTTP status.
- **Verification:** Force a DB error in staging on `/maintenance-report/submit`; the response must not contain SQL or exception text.

### FND-20 — Registration OTP attempt counter is not atomic; resend cooldown is session-bound

- **OWASP:** A07
- **Severity:** Low. 6-digit code, 5-minute TTL, IP throttle 10/min; the impact is verifying an e-mail address the attacker does not own.
- **Status / Classification:** PARTIAL / Confirmed (static)
- **Files:**
  - `app/Http/Controllers/Auth/RegisterController.php:164-185`: reads `attempts` (`:172`), then increments after a failed check (`:183`). Parallel requests all pass the `< 5` check. The password-reset flow does this correctly with an atomic conditional increment (`ResetPasswordController.php:121-126`).
  - `resendRegisterOtp` (`:255-326`): the 60-second cooldown is stored in the session (`:275`) and resets attempts with a new code, so a fresh session bypasses the cooldown (bounded only by `throttle:otp`).
- **Remediation:** Reuse the atomic `where('attempts','<',5)->increment()` pattern. Key the resend cooldown and an hourly cap by e-mail through `RateLimiter`, as the reset flow does (`ResetPasswordController.php:211-225`).
- **Verification:** A test firing 10 concurrent wrong OTPs yields at most 5 evaluated attempts; a resend from a new session within 60 s is refused.

### FND-21 — Account and NIK enumeration via registration; login timing difference

- **OWASP:** A07
- **Severity:** Low. Confirms whether an e-mail or a national ID number (NIK) is registered.
- **Status / Classification:** PARTIAL / Confirmed (static)
- **Files:**
  - `app/Http/Controllers/Auth/RegisterController.php:53` ("NIK ini sudah terdaftar di sistem.") and `:56` ("Email ini sudah terdaftar.").
  - `app/Http/Controllers/Auth/LoginController.php:51`: when the e-mail does not exist, no bcrypt check runs, so the response is measurably faster.
  - The password-reset flow is correctly uniform (`ResetPasswordController.php:34, 200-258`, PASS).
- **Remediation:** Use a uniform registration response ("If the data is valid, an OTP has been sent"), sending an "account exists" e-mail instead. Run a dummy `Hash::check` when the user is not found.
- **Verification:** Registration responses are identical for new and existing e-mail/NIK; login timing for unknown vs. known users is within noise.

### FND-22 — Weak password policy (length 8 only, no breach check)

- **OWASP:** A07
- **Severity:** Low
- **Status / Classification:** PARTIAL / Confirmed (static)
- **Files:**
  - `RegisterController.php:45`, `ResetPasswordController.php:175` and `UserManagementController.php:151`: `min:8` plus the known-default blocklist.
  - System Management resets use `min:12` (`SystemManagementController.php:237`).
  - No `Password::defaults()->uncompromised()` or mixed-character rules.
- **Remediation:** Define `Password::defaults(fn () => Password::min(10)->uncompromised())` in `AppServiceProvider` and use `Password::defaults()` everywhere; require 12+ for privileged roles.
- **Verification:** A test that `Password123` (a known breached password) is rejected.

### FND-23 — Admin password-change endpoint always fails (namespace error)

- **OWASP:** A10
- **Severity:** Low. Availability only; it fails closed.
- **Status / Classification:** FAIL / Confirmed (dynamic, EV-08)
- **Files:** `app/Http/Controllers/User/UserManagementController.php:151`: `Rule::notIn(App\Support\DefaultPassword::all())` inside `namespace App\Http\Controllers\User;` resolves to the non-existent class `App\Http\Controllers\User\App\Support\DefaultPassword`. Every `POST /user-database/{id}/password` raises a fatal `Error` (HTTP 500) before validation. Introduced in `7faf7a5`; the existing test (`PasswordResetOtpTest::test_admin_can_still_set_password_directly`) calls the service directly, so it does not catch this.
- **Impact:** Superadmins cannot set passwords from User Management; they may fall back to less controlled workarounds.
- **Remediation:** Use `\App\Support\DefaultPassword` (leading backslash) or a `use` import. Add an HTTP-level test.
- **Verification:** A feature test posting to `/user-database/{id}/password` as IT Support returns 200 and changes the hash.

### FND-24 — API bearer-token lifecycle gaps

- **OWASP:** A07
- **Severity:** Low
- **Status / Classification:** PARTIAL / Confirmed (static)
- **Files:** `app/Http/Controllers/Koperasi/Api/ApiTokenController.php:15-49`
  - Good: tokens are 64 random characters, stored as SHA-256 (`:33-40`), expire after 30 days (`:39`), and are revoked on password change (`User::revokeTokens`, PASS).
  - Gaps:
    - no logout/revocation endpoint;
    - no scopes (a token has the full power of the role);
    - unlimited tokens per user;
    - failed token requests are not logged (FND-07);
    - `last_used_at` is written on every request (`ApiTokenAuthentication.php:61`) but there is no idle expiry.
- **Remediation:** Add `DELETE /api/v1/tokens/current`, an idle timeout (e.g. 7 days unused), a per-user token cap, and scopes for write endpoints.
- **Verification:** Tests for revocation and idle expiry.

### FND-25 — System Management API tester can reach internal networks (SSRF); the private-network guard is bypassable

- **OWASP:** A01 Broken Access Control (SSRF)
- **Severity:** Low. Root role only, but it turns a root-session compromise into internal-network access.
- **Status / Classification:** PARTIAL / Confirmed code. Production setting Potential (MV-03).
- **Files:**
  - `app/Http/Controllers/SystemManagementController.php:450-521` (`sendApiRequest`) and `:931-956` (`isAllowedApiTesterUrl`).
  - Local `.env` sets `SYSTEM_API_TESTER_ALLOW_PRIVATE_NETWORK=true` (EV-15).
  - Even when it is false:
    - the in-code fallback default is `true` (`:940`, used if the config key is ever removed);
    - redirects are followed by the HTTP client, so a public URL redirecting to `169.254.169.254` passes;
    - the DNS check and the request resolve separately (rebinding).
  - Full response headers and body are returned to the browser.
- **Remediation:** Disable redirects (`withoutRedirecting()`), resolve once and pin the IP for the request, block link-local/metadata ranges unconditionally, default the fallback to `false`, and log every API-tester call (target, status) with `AuditService`.
- **Verification:** In staging with the flag `false`, a request to a URL that 302-redirects to `http://127.0.0.1` is refused.

### FND-26 — `User` model mass-assignment guard covers only `id`

- **OWASP:** A08
- **Severity:** Low (defence in depth; no current exploit path found).
- **Status / Classification:** PARTIAL / Confirmed (static)
- **Files:** `app/Models/User.php:29-31`: `$guarded = ['id']`, so `role`, `email_verified_at` and `password` are mass-assignable. All current writes use explicit arrays (`UserService`, `RegisterController`, `ProfileController`). A grep for `$request->all()` / `fill($request…)` found none (static). The Koperasi models use `$fillable` (PASS).
- **Remediation:** Switch to an explicit `$fillable` list that excludes `role`, `email_verified_at` and `remember_token`; set those via `forceFill` in the few places that need them.
- **Verification:** A unit test that `User::make(['role' => 'Sistem Management'])->role` is null.

### FND-27 — Vulnerable root build tooling, an untracked autoloaded package, no automated dependency scanning

- **OWASP:** A03
- **Severity:** Low. Build-time only, plus a provenance gap.
- **Status / Classification:** FAIL / Confirmed
- **Observations:**
  - Root `npm audit` (EV-04): 11 advisories in devDependencies (`vite@4`, `esbuild`, `rollup`, `postcss`, `axios`, `form-data`, …); 0 in production dependencies. The esbuild dev-server issue matters only when `npm run dev` is exposed.
  - `composer.json` autoloads `"Silvanix\\Wablas\\": "plugin-wablas/src/"`, but `/plugin-wablas/` is git-ignored and absent from this working copy (EV-14). Code that may run in production is not under version control or integrity verification.
  - No CI configuration (`.github/` absent), so no automated `composer audit` / `npm audit`.
  - Backup lockfiles (`composer.lock.before-laravel1x.bak`) are tracked (noise, informational).
- **Remediation:**
  - Update Vite and its plugins.
  - Vendor `plugin-wablas` as a proper Composer package (path or VCS repository with a pinned reference), or remove the autoload entry if it is unused.
  - Add CI running `composer audit` and `npm audit --audit-level=high` for both packages.
- **Verification:** CI shows a green audit; `composer validate` passes; the `plugin-wablas` source is tracked or the entry is removed.

### FND-28 — Unverified member payment proof overwrites the loan's recorded proof

- **OWASP:** A08
- **Severity:** Low
- **Status / Classification:** FAIL / Confirmed (static)
- **Files:** `app/Http/Controllers/Koperasi/MemberPortalController.php:147-196` (`bayarPinjaman`). At `:183`, `$pinjaman->update(['bukti_transfer' => $buktiPath])` runs **before** admin verification. The loan's "proof" field (shown to admins in Pelunasan, `PelunasanController.php:39`) now points to an unverified member upload, replacing the admin-recorded proof. Approving a `Pembayaran` verification does not post an installment (`VerifikasiController::setujui` handles only `Setoran` and `Identitas`). Auto-posting is an **open business decision**.
- **Remediation:** Keep member proofs only on `pengajuan_verifikasi.file_path`; never overwrite `pinjaman.bukti_transfer` from the member flow. Show pending proofs in the admin UI separately.
- **Verification:** A test that a member proof upload leaves `pinjaman.bukti_transfer` unchanged.

---

## Informational

### FND-29 — Interest/penalty setting changes apply retroactively to existing loans

- **OWASP:** A06
- **Status:** PARTIAL (the change is audited; `PengaturanBungaController.php:17-37`).
- **Files:** `app/Models/Koperasi/Pinjaman.php:73`: `hitungDenda()` reads the **current** `denda_persen` for the category, so changing the penalty rate re-prices penalties on all existing loans. Interest is snapshotted per loan (PASS).
- **Recommendation:** Snapshot `denda_persen` onto the loan at disbursement, as is already done for `persentase_bunga`.

### FND-30 — Route shadowing makes recipient bulk-delete / delete-all endpoints unreachable

- **OWASP:** A10
- **Status:** FAIL (functional; fails closed with 404)
- **Files:** `routes/web.php:1016` (`DELETE /employees/{id}`) is registered before `:1019` (`/employees/delete-all`) and `:1022` (`/employees/bulk-delete`); the same applies to `employees-ypik` at `:1025` vs `:1028` / `:1044`. Laravel matches in registration order, so `delete-all` is treated as an `{id}` and `findOrFail` returns 404. Static analysis only; not executed.
- **Recommendation:** Register the static paths first, or constrain `{id}` with `->whereUuid('id')`.
