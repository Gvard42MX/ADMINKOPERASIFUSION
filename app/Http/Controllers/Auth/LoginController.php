<?php

namespace App\Http\Controllers\Auth;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AuthenticationRequest;
use App\Models\LoginHistory;
use App\Models\User;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\CaptchaService;
use App\Services\SystemManagement\ClientContextService;
use App\Support\DefaultPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Throwable;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function captcha()
    {
        return response(CaptchaService::renderSvg(), 200, [
            'Content-Type' => 'image/svg+xml; charset=utf-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function authenticate(AuthenticationRequest $request)
    {
        if (!CaptchaService::validate($request->input('captcha'))) {
            return redirect()
                ->route('login')
                ->withErrors(['captcha' => 'Kode captcha tidak cocok atau telah kedaluwarsa. Silakan coba lagi.'])
                ->withInput($request->only('email', 'remember'));
        }

        $email = (string) $request->validated('email');
        $password = (string) $request->validated('password');
        $remember = $request->boolean('remember');

        $user = User::query()->where('email', $email)->first();

        if (!$user) {
            Hash::check($password, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
        }

        if (!$user || !Hash::check($password, $user->password)) {
            \Illuminate\Support\Facades\Log::channel('security')->warning('auth.login_failed', [
                'email' => strtolower(trim($email)),
                'ip' => $request->ip(),
            ]);

            return redirect()
                ->route('login')
                ->with('auth_failed', 'Email atau password salah!')
                ->withInput($request->only('email', 'remember'));
        }

        if ($user->role === UserRole::SYSTEM_MANAGEMENT->value) {
            return redirect()
                ->route('system-management.login')
                ->with('auth_failed', 'Akun Sistem Management wajib masuk dari halaman khusus.');
        }

        if (is_null($user->email_verified_at)) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Email Anda belum diverifikasi. Silakan verifikasi OTP terlebih dahulu.'])
                ->withInput($request->only('email', 'remember'));
        }

        if (DefaultPassword::blocksLogin($password)) {
            return redirect()
                ->route('password.request', ['email' => $user->email])
                ->with('success', 'Akun ini masih memakai password bawaan. Demi keamanan, buat password baru lewat kode OTP.');
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        $this->storeLoginHistory($request);

        if (Schema::hasTable('activity_logs')) {
            try {
                AuditService::catat('login', $user, null, null, 'User berhasil login.');
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return redirect()->intended($this->redirectPathForRole($user->role));
    }

    private function redirectPathForRole(string $role): string
    {
        return match ($role) {
            UserRole::BLASTING->value => route('admin.blast.index'),
            UserRole::SYSTEM_MANAGEMENT->value => route('system-management.index'),
            UserRole::ADMIN_KOPERASI->value => route('koperasi.dashboard'),
            UserRole::ADMIN_PELUNASAN->value => route('koperasi.pelunasan.index'),
            UserRole::PENGAWAS_KOPERASI->value => route('koperasi.pengawas.dashboard'),
            UserRole::ANGGOTA_KOPERASI->value => route('koperasi.member.dashboard'),
            default => '/',
        };
    }

    private function storeLoginHistory(AuthenticationRequest $request): void
    {
        if (!Auth::check() || !Schema::hasTable('login_histories')) {
            return;
        }

        try {
            LoginHistory::query()->create([
                ...app(ClientContextService::class)->fromRequest($request),
                'user_id' => (string) Auth::id(),
                'session_id' => (string) $request->session()->getId(),
                'locale' => (string) app()->getLocale(),
                'logged_in_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
