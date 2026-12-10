<?php

namespace App\Http\Controllers\Auth;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Koperasi\OtpVerification;
use App\Models\User;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\OtpDeliveryService;
use App\Support\DefaultPassword;
use App\Services\User\UserService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ResetPasswordController extends Controller
{
    private const OTP_TYPE = 'reset_password';
    private const OTP_TTL_MINUTES = 5;
    private const OTP_MAX_ATTEMPTS = 5;
    private const OTP_RESEND_SECONDS = 60;
    private const OTP_MAX_PER_HOUR = 5;
    private const VERIFIED_TTL_MINUTES = 10;

    private const SESSION_EMAIL = 'password_reset_otp.email';
    private const SESSION_VERIFIED = 'password_reset_otp.verified';

    private const OTP_SENT_MESSAGE = 'Jika email terdaftar, kode OTP reset password telah dikirim.';
    private const OTP_INVALID_MESSAGE = 'Kode OTP salah atau sudah tidak berlaku. Periksa kembali atau kirim ulang kode.';

    public function __construct(
        private UserService $service
    ) {}

    /**
     * Tujuan link reset di email (mis. yang dikirim admin). Link saja tidak cukup untuk
     * mengganti password: pemilik akun tetap harus memverifikasi OTP.
     * OTP tidak dikirim otomatis agar pemindai link di email tidak memicunya.
     */
    public function index(Request $request)
    {
        return redirect()
            ->route('password.request', ['email' => $request->query('email')])
            ->with('success', 'Reset password wajib verifikasi OTP. Klik "Kirim Kode OTP" untuk melanjutkan.');
    }

    public function request()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        return $this->startOtpReset($request, (string) $validated['email']);
    }

    public function sendSystemManagementOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email Sistem Management wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        return $this->startOtpReset($request, (string) $validated['email'], UserRole::SYSTEM_MANAGEMENT->value);
    }

    public function showOtp(Request $request)
    {
        $email = $request->session()->get(self::SESSION_EMAIL);
        if (!$email) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-otp', [
            'email' => $email,
            'pageTitle' => 'Verifikasi Reset Password',
            'pageDescription' => 'Masukkan kode OTP sebelum membuat password baru.',
            'verifyAction' => route('password.otp.verify'),
            'resendAction' => route('password.otp.resend'),
            'backUrl' => route('password.request'),
            'backLabel' => 'Ganti email',
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit.',
        ]);

        $email = $request->session()->get(self::SESSION_EMAIL);
        if (!$email) {
            return redirect()->route('password.request');
        }

        $verification = OtpVerification::where('email', $email)
            ->where('type', self::OTP_TYPE)
            ->latest('id')
            ->first();
        $user = User::query()->where('email', $email)->first();

        // Jatah percobaan diambil secara atomik sebelum kode dicocokkan.
        $mayTry = $verification
            && $user
            && $verification->expires_at->isFuture()
            && OtpVerification::whereKey($verification->id)
                ->where('attempts', '<', self::OTP_MAX_ATTEMPTS)
                ->increment('attempts') === 1;

        // delete() hanya berhasil sekali, sehingga satu kode tidak bisa dipakai dua kali.
        if (
            !$mayTry
            || !Hash::check((string) $request->input('otp'), $verification->code)
            || OtpVerification::whereKey($verification->id)->delete() !== 1
        ) {
            return back()->withErrors(['otp' => self::OTP_INVALID_MESSAGE]);
        }

        $request->session()->regenerate();
        $request->session()->put(self::SESSION_VERIFIED, [
            'user_id' => $user->id,
            'password_fingerprint' => sha1((string) $user->password),
            'expires_at' => now()->addMinutes(self::VERIFIED_TTL_MINUTES)->getTimestamp(),
        ]);

        return redirect()->route('password.otp.reset');
    }

    public function resendOtp(Request $request)
    {
        $email = $request->session()->get(self::SESSION_EMAIL);
        if (!$email) {
            return redirect()->route('password.request');
        }

        return $this->startOtpReset($request, $email, $request->session()->get('password_reset_otp.role'));
    }

    public function showNewPasswordForm(Request $request)
    {
        $user = $this->verifiedUser($request);
        if (!$user) {
            return $this->verificationExpired();
        }

        return view('auth.reset-password', ['email' => $user->email]);
    }

    public function updatePasswordWithOtp(Request $request)
    {
        $user = $this->verifiedUser($request);
        if (!$user) {
            return $this->verificationExpired();
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed', Rule::notIn(DefaultPassword::all())],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.not_in' => 'Password bawaan tidak boleh dipakai.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        $user->revokeTokens();
        Password::deleteToken($user);
        $request->session()->forget('password_reset_otp');

        event(new PasswordReset($user));
        AuditService::catat('reset_password_otp', $user, null, ['email' => $user->email], 'Password direset setelah verifikasi OTP.');

        return redirect()
            ->route($this->loginRouteFor($user))
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }

    /**
     * Respons dibuat sama untuk email terdaftar maupun tidak, agar daftar akun tidak bocor.
     */
    private function startOtpReset(Request $request, string $email, ?string $role = null)
    {
        $email = strtolower(trim($email));

        $request->session()->forget('password_reset_otp');
        $request->session()->put(self::SESSION_EMAIL, $email);
        $request->session()->put('password_reset_otp.role', $role);

        $cooldownKey = 'password-otp-cooldown:' . $email;
        $hourlyKey = 'password-otp-hourly:' . $email;

        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            return redirect()->route('password.otp')
                ->with('error', 'Kode OTP baru saja diminta. Tunggu 60 detik sebelum meminta ulang.');
        }

        if (RateLimiter::tooManyAttempts($hourlyKey, self::OTP_MAX_PER_HOUR)) {
            return redirect()->route('password.otp')
                ->with('error', 'Terlalu banyak permintaan OTP. Coba lagi dalam satu jam.');
        }

        RateLimiter::hit($cooldownKey, self::OTP_RESEND_SECONDS);
        RateLimiter::hit($hourlyKey, 3600);

        $user = User::query()
            ->where('email', $email)
            ->when($role, fn ($query) => $query->where('role', $role))
            ->first();

        if ($user) {
            $otp = (string) random_int(100000, 999999);

            OtpVerification::where('email', $email)->where('type', self::OTP_TYPE)->delete();
            $verification = OtpVerification::create([
                'email' => $email,
                'code' => Hash::make($otp),
                'type' => self::OTP_TYPE,
                'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
                'attempts' => 0,
            ]);

            try {
                OtpDeliveryService::send($email, $otp, self::OTP_TYPE);
            } catch (\Throwable $e) {
                Log::error('OTP mail failed during password reset', ['email' => $email, 'error' => $e->getMessage()]);
                $verification->delete();
                RateLimiter::clear($cooldownKey);

                return redirect()->route('password.otp')->with('error', OtpDeliveryService::userFacingErrorMessage(
                    $e,
                    'Gagal mengirim kode OTP. Coba kirim ulang atau hubungi administrator.'
                ));
            }
        }

        return redirect()->route('password.otp')->with('success', self::OTP_SENT_MESSAGE);
    }

    private function verifiedUser(Request $request): ?User
    {
        $verified = $request->session()->get(self::SESSION_VERIFIED);
        if (!$verified || $verified['expires_at'] < now()->getTimestamp()) {
            return null;
        }

        $user = User::find($verified['user_id']);

        // Batal jika password sudah diganti lewat jalur lain sejak OTP diverifikasi.
        return $user && sha1((string) $user->password) === $verified['password_fingerprint'] ? $user : null;
    }

    private function verificationExpired()
    {
        return redirect()
            ->route('password.request')
            ->withErrors(['email' => 'Verifikasi OTP diperlukan sebelum reset password.']);
    }

    private function loginRouteFor(?User $user): string
    {
        return $user?->role === UserRole::SYSTEM_MANAGEMENT->value ? 'system-management.login' : 'login';
    }
}
