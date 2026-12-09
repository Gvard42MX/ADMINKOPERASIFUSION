# Route & Access Matrix

**Audit date:** 2026-12-08  
**Route snapshot:** 383 routes total, 21 public/tokenless, 11 public state-changing.

---

## 1. Public / tokenless surface

The route matrix identified 21 routes reachable without a session or API token. Eleven of them accept state-changing requests:

| Method | Route | Purpose | Notes |
|---|---|---|---|
| POST | `api/v1/tokens` | Issue API token | Rate-limited 5/min/IP; requires verified email + password |
| POST | `forgot-password` | Request reset link | Rate-limited 3/min/email+IP |
| POST | `locale.update` | Change locale | Session/cookie state change |
| POST | `login` | Web login | Captcha + 5/min/IP |
| POST | `maintenance-report/submit` | Public maintenance report | Rate-limited 3/min/IP+asset; validates asset/image |
| POST | `register` | Registration | Captcha; **no POST throttle** |
| POST | `register/resend` | Resend OTP | OTP rate limits |
| POST | `register/verify` | Verify OTP | 5-minute OTP, 5 attempts |
| POST | `reset-password` | Consume reset token | **No POST throttle** |
| POST | `system-management/forgot-password` | SM reset link | SM-only lookup |
| POST | `system-management/login` | SM login | 3/min/email+IP; **no captcha/verification check** |

Other public routes include the landing/login/register/forgot-password views, the public asset detail page, and the announcement tracking pixel. They are documented in the security and QA reports where relevant.

---

## 2. Authentication flows

### 2.1 Web login (`/login`)

- Validates captcha, email, password.
- Blocks System Management accounts from the normal login.
- Blocks users with `email_verified_at = null`.
- Rate-limited to 5 attempts/min/IP.
- Session regenerated on success.

### 2.2 System Management login (`/system-management/login`)

- `Auth::attempt()` with email/password only.
- **No `email_verified_at` check.**
- **No captcha.**
- After authentication, role is checked to be `Sistem Management`; otherwise the user is logged out.
- Rate-limited to 3/min/email+IP.
- Reproduced: an unverified SM account with the seeded default password authenticated successfully (R-02).

### 2.3 Registration

- Hardcodes the new account role to `Anggota Koperasi`.
- Requires captcha.
- Creates a 5-minute OTP with 5 attempts and sends it by mail.
- Initial `POST /register` has no throttle; only OTP resend/verify paths have limits.

### 2.4 Password reset

- Link request is rate-limited 3/min/email+IP and returns a generic message for unknown emails.
- `POST /reset-password` has no throttle.
- The reset controller catches `Throwable` and reflects `$e->getMessage()` to the user (R-15).
- Broker config: 60-minute expiry, 60-second throttle, `password_reset_tokens` table.

### 2.5 API tokens

- `POST /api/v1/tokens` accepts email/password/name.
- Requires `email_verified_at` and a valid password.
- Issues a random 64-character plaintext token, stores only a SHA-256 hash, expires after 30 days.
- Rate-limited 5/min/IP.
- API middleware also rejects unverified users (401).

---

## 3. Role and API mapping

The application enum has 13 roles:

`User`, `Admin`, `IT Support`, `Asset Manager`, `Finance`, `Pembina`, `Blasting`, `QC`, `Sistem Management`, `Admin Koperasi`, `Admin Pelunasan`, `Pengawas Koperasi`, `Anggota Koperasi`.

`ApiRoleMiddleware` maps roles to API roles:

| Application role | API role |
|---|---|
| IT Support, System Management, Admin Koperasi | `admin` |
| Admin Pelunasan | `admin_pelunasan` |
| Pengawas Koperasi | `pengawas` |
| Anggota Koperasi | `customer` |
| Other roles | `null` (403) |

`routes/api.php` contains 18 koperasi API routes, all using `api.koperasi_token` + `api.koperasi_role`. The route role requirements use `admin`, `pengawas`, and `customer`; **no route accepts `admin_pelunasan`**. Result: an Admin Pelunasan can obtain a token (201) but every koperasi API call returns 403 (R-12).

---

## 4. Member portal isolation (positive)

`/koperasi/member/*` routes require `koperasi_member.read`; write actions require `koperasi_member.write`.

- `MemberPortalController` resolves the member via `auth()->user()->anggota` for dashboard, simpanan, pinjaman, riwayat, and profil.
- `bayarPinjaman()` additionally checks `pinjaman->anggota_id === $anggota->id` and aborts 403 otherwise.
- `ApiSimpananController::customerStore()` forces `anggota_id` to the authenticated member.
- Member pages do not expose another member's records in the tested flows.

This is a strong control and should be preserved during remediation.

---

## 5. Web route protection and proof downloads

- `routes/koperasi.php` uses `check_access:*` permissions for admin/pengawas/member areas.
- `bukti-transfer` / `bukti-potongan` routes require `auth` only, but the controller's `authorizeProofAccess()` restricts by role and ownership.
- The QA request `/koperasi/pinjaman/1/bukti-transfer` returned **404**, not 403: the QA loan has no `bukti_transfer` file, and the controller correctly aborts 404 after validating the stored path and checking existence. This is not an access-control failure.

---

## 6. Discussion route 404

`/discussion` returned 404 in the scratch database because `discussion_channels` was empty. The controller aborts 404 when no active channel exists. The production-like database has one active channel, so this is a data-state condition, not a routing defect.

Discussion routes require `auth` + a staff role (`User`, `Admin`, `IT Support`, `Asset Manager`, `Finance`, `Pembina`, `Blasting`, `QC`, `Sistem Management`). Attachment/voice-note endpoints do not verify channel membership or message ownership (R-23, Low).

---

## 7. Route-level observations

- `api/v1` is token-authenticated, not session-authenticated; CORS is `*` with credentials disabled.
- `public/assets/{id}` is intentionally tokenless for QR-based reporting, but exposes more asset fields than necessary (R-13).
- `announcement/track/{token}` is a public GET that mutates `open_count` (R-24).
- `maintenance-report/submit` is intentionally public for QR reporting; it validates the asset and evidence image and is rate-limited, but it is still an unauthenticated write path that should be monitored.
- The public asset controller catches `Throwable` and converts unknown failures to 500; this can mask root causes during QA.
