# Security Audit

**Audit date:** 2026-12-08  
**Scope:** credentials, authentication, authorization, XSS/output, uploads, SSRF, gateway, browser hardening, logging, dependencies.  
**Safety:** read-only; no destructive exploitation; no real messages sent.

---

## 1. Credential and authentication findings

### 1.1 Default credentials in production-like data — **CRITICAL (R-01)**

A read-only bcrypt verification against `soy_ypik.users` found **19 of 23 accounts** still using known default passwords. All 23 accounts are verified.

> **Sensitive:** this table contains known/default credentials. Do not distribute outside the remediation team. Rotate all of them.

| Account | Role | Default credential |
|---|---|---|
| `user@ypik.local` | User | `Password-123!` |
| `admin@ypik.local` | Admin | `Password-123!` |
| `rido.dwi@pradita.ac.id` | Admin | `Password-123!` |
| `ariyapanna@outlook.com` | IT Support | `password` |
| `it.support@ypik.local` | IT Support | `Password-123!` |
| `renikusumawati0102@gmail.com` | IT Support | `Password-123!` |
| `asset.manager@ypik.local` | Asset Manager | `Password-123!` |
| `finance@ypik.local` | Finance | `Password-123!` |
| `erlanhidayat@gmail.com` | Pembina | `Password-123!` |
| `haryadi_priyohutomo@yahoo.com` | Pembina | `Password-123!` |
| `hasyimmuhammad102@gmail.com` | Pembina | `Password-123!` |
| `pbhernowo9@gmail.com` | Pembina | `Password-123!` |
| `pembina@ypik.local` | Pembina | `Password-123!` |
| `swkaderi@gmail.com` | Pembina | `Password-123!` |
| `syamsuromli247@gmail.com` | Pembina | `Password-123!` |
| `blasting@ypik.local` | Blasting | `Password-123!` |
| `qc@ypik.local` | QC | `Password-123!` |
| `ridodwikurniawan@gmail.com` | Sistem Management | `Password-123` |
| `sistem.management@ypik.local` | Sistem Management | `System-Management-123!` |

The same defaults are created by `database/seeders/UserSeeder.php` (`Password-123!`, `System-Management-123!`) and `SystemManagementRidoSeeder.php` (`Password-123`). `config/auth.php:126` and `app/Services/User/UserService.php:146` also default new users to `Password-123!`.

**Impact:** anyone with the source/seeders or prior knowledge can log in as Admin, Finance, Asset Manager, Blasting, QC, or System Management. The System Management account is the highest-privilege back office.

**Required action:** rotate every credential, force a reset for all users, remove default-password creation from production paths, add a bootstrap/one-time setup flow, and alert on SM logins.

### 1.2 System Management login bypasses email verification — **CRITICAL (R-02)**

`SystemManagementController::authenticate()`:

- validates email/password only;
- calls `Auth::attempt($credentials, false)`;
- checks role **after** authentication;
- does **not** check `email_verified_at`;
- has **no captcha**;
- is throttled only 3/min per email+IP.

A QA test posted the seeded SM credentials for an unverified account and received a redirect to the System Management dashboard; `assertAuthenticatedAs()` passed. This is a real policy bypass, not just a test artifact.

**Impact:** an unverified SM account — including a newly seeded or manually created one — can authenticate with a valid password. Combined with the known default SM password, this is a direct path to the highest-privilege console.

**Required action:** require `email_verified_at`, add captcha/MFA, keep the role check, add login alerting, and consider IP allowlisting for SM.

### 1.3 Web login is stronger

- Captcha enforced.
- SM accounts are blocked from the normal login.
- Unverified accounts are blocked.
- 5/min/IP limiter.

### 1.4 API tokens are well designed

- 64-character random plaintext token.
- Only `sha256(token)` is stored (`ApiAccessToken.token_hash`).
- 30-day expiry.
- `email_verified_at` required at issuance and in `ApiRoleMiddleware`.
- Token value is never stored in plaintext.

This is a positive control.

---

## 2. Authorization and access control

### 2.1 Admin Pelunasan API gap — **MEDIUM (R-12)**

`ApiRoleMiddleware` maps `Admin Pelunasan` to `admin_pelunasan`, but no `/api/v1` route accepts that role. QA confirmed:

```text
token pelunasan: 201
[api-pelunasan] simpanan: 403
```

The role can authenticate but cannot use the API. Either add the role to the intended routes or remove the mapping and document the limitation.

### 2.2 Member isolation is correct

`MemberPortalController` scopes every read through `auth()->user()->anggota`; `bayarPinjaman()` verifies loan ownership; `ApiSimpananController::customerStore()` forces the authenticated member's ID. No cross-member leak was found in the tested flows.

### 2.3 Discussion attachments — **LOW (R-23)**

`DiscussionController::attachment()`, `attachmentPreview()`, and `voiceNote()` require auth + a staff role, but do not verify that the caller can access the message's channel or that the message belongs to the caller. Any staff user who knows/guesses a message ID can fetch its attachment. IDs are sequential integers, so enumeration is feasible. Low severity because the audience is already staff, but it is a lateral-access gap.

### 2.4 Proof downloads are safe

`buktiTransfer()` / `buktiPotongan()` validate the stored path against a strict regex, check file existence, and call `authorizeProofAccess()` (roles + ownership). The QA 404 was a missing file, not a bypass.

---

## 3. Output handling / XSS

### 3.1 CMS custom CSS — **MEDIUM (R-14)**

- `SystemManagementController::sanitizeCustomCss()` only replaces `</style`, `<script`, `</script`.
- `resources/views/layouts/app.blade.php:92` renders `{!! $systemCmsCss !!}` raw.
- `@import` can load external CSS; `url()` can trigger requests/exfiltration; CSS can be used for UI redress/clickjacking-like effects.

The attacker must be a System Management user (or someone who compromises that account). Given R-01/R-02, that is not a high bar. Recommendation: remove free-form CSS or use a strict allowlist/sanitizer, and add CSP.

### 3.2 Raw JSON in the koperasi report — **LOW/MEDIUM**

`resources/views/koperasi/laporan.blade.php:252`:

```blade
const realDataList = {!! json_encode($realTransactions) !!};
```

`json_encode()` without `JSON_HEX_TAG`/`JSON_HEX_AMP` can break out of the `<script>` context if a string contains `</script>`. The data includes `keterangan` from `transaksi_kas_usaha` and member names. Kas usaha is admin-entered, so this is primarily an admin-to-admin stored XSS vector, but it should still use `@json` or `Js::from()`.

### 3.3 Other raw sinks reviewed

- `qr_svg` is server-generated SVG, not user input.
- `nl2br(e($messageContent))` is escaped before `nl2br`.
- `asset-management/index.blade.php` uses escaped HTML fragments.
- `dashboard` / `login` translation sinks wrap escaped values in markup.
- Public asset view uses escaped `{{ }}` for values.

No other directly exploitable raw user-input sink was confirmed in the reviewed views.

---

## 4. Upload validation

Generally sound:

| Surface | Validation | Storage |
|---|---|---|
| Maintenance evidence | `required`, `image`, `jpeg/png/jpg/webp`, max 5 MB | local |
| Member verification | `jpg/jpeg/png/webp/pdf`, max 5 MB | local |
| Surat ketentuan | `pdf/jpg/jpeg/png`, max 5 MB | local |
| Discussion attachment | allowlisted MIME, max 10 MB | default/local |
| Voice note | audio MIME or allowlisted extension, max 10 MB | default/local |
| Avatar | `image`, `jpeg/png/jpg/webp`, max 2 MB | public |

Residual risks:

- Discussion attachment filenames are stored as `getClientOriginalName()` and used in `Content-Disposition`; Symfony generally rejects CRLF, but filenames should be sanitized.
- PDFs are served as downloads, not inline, which limits active-content risk.
- `public/storage` is not linked in the current environment, so avatar URLs may 404 until deployment runs `storage:link` (R-17).

---

## 5. SSRF / outbound requests

### 5.1 System Management API tester — **MEDIUM, conditional (R-27)**

- `SYSTEM_API_TESTER_ALLOW_PRIVATE_NETWORK` defaults to **false** in code, which is correct.
- `.env.example` sets it to **true**.
- The current `.env` is false.
- If enabled, the tester can reach internal services, including the WhatsApp gateway on `127.0.0.1:3010`, cloud metadata endpoints, and internal admin panels.

Recommendation: keep false everywhere, add an allowlist, block link-local/metadata addresses, and log tester requests.

### 5.2 WhatsApp gateway — **CRITICAL (R-05)**

Static review of `whatsapp-gateway/`:

- `src/app.js:11`: `app.use(cors())` — all origins.
- `src/app.js:24`: auth middleware only runs `if (env.API_KEY)`.
- `src/config/env.js`: `API_KEY: process.env.API_KEY || ''` — blank disables auth.
- `.env.example`: `API_KEY=` blank.
- `server.js`: `server.listen(env.PORT, ...)` with no host restriction — Node binds all interfaces by default.
- Routes expose `/send-message`, `/send-file`, `/blast`, `/blast-custom`, `/blast-file`, `/devices`, `/devices/:id/connect`, `/devices/:id/disconnect`, `/devices/reset`, `/queue/clear`, `/queue/status`, `/reconnect`.

**Impact:** if reachable, an unauthenticated attacker can send messages, blast lists, reset/disconnect devices, and clear queues. The default configuration is unsafe.

**Dependencies:** `npm audit` in `whatsapp-gateway/` reports:

```text
critical: 3
high: 11
moderate: 10
total: 24
```

Critical packages include `@whiskeysockets/baileys`, `protobufjs`, and `proxy-addr`; high findings include `axios`, `body-parser`, `engine.io`, `brace-expansion`, `sharp`, `ws`, and `path-to-regexp`.

**Required action:** mandatory non-empty API key at boot, bind `127.0.0.1`, restrict CORS, upgrade/replace vulnerable packages, network-isolate the gateway, and add auth/negative tests.

---

## 6. Browser and session hardening

### 6.1 Security headers — **MEDIUM (R-16)**

No global middleware sets:

- `Content-Security-Policy`
- `Strict-Transport-Security`
- `X-Frame-Options`
- `X-Content-Type-Options`
- `Referrer-Policy`
- `Permissions-Policy`

Only finance download/report endpoints set `X-Content-Type-Options: nosniff`. Add a global security-headers middleware and enforce HTTPS/HSTS at the edge.

### 6.2 Session cookie — **MEDIUM (R-26)**

`config/session.php`:

- `secure => env('SESSION_SECURE_COOKIE')` — unset in `.env`.
- `http_only => true`.
- `same_site => 'lax'`.

Production must set `SESSION_SECURE_COOKIE=true` and force HTTPS. Consider `SameSite=strict` where compatible.

### 6.3 CORS — **LOW (R-25)**

`config/cors.php` allows all origins for `api/*`, with credentials disabled. Token auth limits impact, but restrict to known front-end origins.

---

## 7. Logging and PII

- `storage/logs/laravel.log` contains SMTP host/username and the maintenance recipient email.
- No passwords or API tokens were found in the log sample.
- `MaintenanceNotificationService::MASTER_RECIPIENT` hardcodes `Ridodwikurniawan@gmail.com`.
- `config/services.php` uses the same recipient as a default.
- Seeders contain personal emails and default passwords.

Recommendation: redact credentials/PII, restrict log access, define retention/rotation, and move recipients to environment configuration.

---

## 8. Error handling

- Password reset catches `Throwable` and returns `$e->getMessage()` to the user (R-15).
- The public asset controller converts unknown failures to 500, which can hide root causes.
- `APP_DEBUG=true` in the current environment exposes stack traces; production must set `APP_DEBUG=false`.

---

## 9. Dependency audit summary

| Scope | Result |
|---|---|
| Composer (`composer audit`) | No security advisories |
| Root npm (`npm audit`) | 0 vulnerabilities |
| Gateway npm (`whatsapp-gateway/`) | 24 vulnerabilities: 3 critical, 11 high, 10 moderate |

The gateway is the significant dependency risk. Root front-end dependencies are clean.

---

## 10. Security remediation priority

1. Rotate all default credentials; close the SM verification/captcha gap.
2. Secure the gateway (auth, bind, CORS, dependencies) or take it offline.
3. Add security headers and secure cookies.
4. Fix the CMS CSS sink and the raw JSON report sink.
5. Add throttles to registration/reset POST.
6. Fix password-reset error leakage.
7. Remove PII/default credentials from source and logs.
