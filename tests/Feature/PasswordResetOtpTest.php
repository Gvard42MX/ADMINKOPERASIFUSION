<?php

namespace Tests\Feature;

use App\Enums\User\UserRole;
use App\Mail\Koperasi\OtpMail;
use App\Models\Koperasi\OtpVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetOtpTest extends TestCase
{
    use RefreshDatabase;

    private const NEW_PASSWORD = 'PasswordBaru-123';

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    private function user(string $role = 'Anggota Koperasi', string $email = 'otp.reset@example.test'): User
    {
        return User::create([
            'name' => 'Uji OTP',
            'nama_lengkap' => 'Uji OTP',
            'email' => $email,
            'email_verified_at' => now(),
            'password' => Hash::make('PasswordLama-123'),
            'role' => $role,
        ]);
    }

    private function requestOtp(User $user, string $route = 'password.email'): string
    {
        $this->post(route($route), ['email' => $user->email])->assertRedirect(route('password.otp'));

        $otp = null;
        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$otp) {
            $otp = $mail->otp;

            return $mail->type === 'reset_password';
        });

        return $otp;
    }

    private function newPassword(): array
    {
        return ['password' => self::NEW_PASSWORD, 'password_confirmation' => self::NEW_PASSWORD];
    }

    public function test_password_changes_only_after_otp_is_verified(): void
    {
        $user = $this->user();
        $otp = $this->requestOtp($user);
        $this->get(route('password.otp'))->assertOk()->assertSee($user->email);

        // Belum verifikasi: form dan submit password baru ditolak.
        $this->get(route('password.otp.reset'))->assertRedirect(route('password.request'));
        $this->post(route('password.otp.update'), $this->newPassword())->assertRedirect(route('password.request'));
        $this->assertTrue(Hash::check('PasswordLama-123', $user->fresh()->password));

        $this->post(route('password.otp.verify'), ['otp' => $otp])->assertRedirect(route('password.otp.reset'));
        $this->get(route('password.otp.reset'))->assertOk()->assertSee(route('password.otp.update'));
        $this->post(route('password.otp.update'), $this->newPassword())->assertRedirect(route('login'));

        $this->assertTrue(Hash::check(self::NEW_PASSWORD, $user->fresh()->password));
        $this->assertSame(0, OtpVerification::count());

        // Verifikasi hanya berlaku sekali.
        $this->get(route('password.otp.reset'))->assertRedirect(route('password.request'));
    }

    public function test_reset_link_sent_by_admin_still_requires_otp(): void
    {
        $user = $this->user();
        $token = \Illuminate\Support\Facades\Password::createToken($user);
        $link = route('password.reset', ['token' => $token, 'email' => $user->email]);

        $this->get($link)->assertRedirect(route('password.request', ['email' => $user->email]));
        $this->get(route('password.request', ['email' => $user->email]))->assertOk()->assertSee($user->email);
        Mail::assertNothingSent();

        // Jalur lama yang mengganti password cukup dengan token sudah ditutup.
        $this->post('/reset-password', ['token' => $token, 'email' => $user->email] + $this->newPassword())
            ->assertNotFound();
        $this->assertTrue(Hash::check('PasswordLama-123', $user->fresh()->password));
    }

    public function test_admin_can_still_set_password_directly(): void
    {
        $user = $this->user();

        app(\App\Services\User\UserService::class)->updatePassword($user->id, 'PasswordAdmin-123');

        $this->assertTrue(Hash::check('PasswordAdmin-123', $user->fresh()->password));
    }

    public function test_wrong_or_expired_otp_is_rejected(): void
    {
        $user = $this->user();
        $otp = $this->requestOtp($user);

        $this->post(route('password.otp.verify'), ['otp' => $otp === '000000' ? '111111' : '000000'])
            ->assertSessionHasErrors('otp');

        $this->travel(6)->minutes();
        $this->post(route('password.otp.verify'), ['otp' => $otp])->assertSessionHasErrors('otp');
        $this->get(route('password.otp.reset'))->assertRedirect(route('password.request'));
    }

    public function test_otp_is_locked_after_five_wrong_attempts(): void
    {
        $user = $this->user();
        $otp = $this->requestOtp($user);
        $wrong = $otp === '000000' ? '111111' : '000000';

        foreach (range(1, 5) as $ignored) {
            $this->post(route('password.otp.verify'), ['otp' => $wrong])->assertSessionHasErrors('otp');
        }

        $this->post(route('password.otp.verify'), ['otp' => $otp])->assertSessionHasErrors('otp');
    }

    public function test_verification_expires_before_new_password_is_saved(): void
    {
        $user = $this->user();
        $this->post(route('password.otp.verify'), ['otp' => $this->requestOtp($user)]);

        $this->travel(11)->minutes();
        $this->post(route('password.otp.update'), $this->newPassword())->assertRedirect(route('password.request'));
        $this->assertTrue(Hash::check('PasswordLama-123', $user->fresh()->password));
    }

    public function test_resend_has_cooldown_and_unknown_email_gets_same_response(): void
    {
        $this->post(route('password.email'), ['email' => 'tidak.ada@example.test'])
            ->assertRedirect(route('password.otp'))
            ->assertSessionHas('success');
        Mail::assertNothingSent();

        $this->post(route('password.otp.resend'))->assertSessionHas('error');

        $this->travel(61)->seconds();
        $this->post(route('password.otp.resend'))->assertSessionHas('success');
    }

    public function test_system_management_reset_uses_otp_and_ignores_other_roles(): void
    {
        $this->user();
        $this->post(route('system-management.password.email'), ['email' => 'otp.reset@example.test']);
        Mail::assertNothingSent();

        $admin = $this->user(UserRole::SYSTEM_MANAGEMENT->value, 'sm.otp@example.test');
        $otp = $this->requestOtp($admin, 'system-management.password.email');
        $this->post(route('password.otp.verify'), ['otp' => $otp])->assertRedirect(route('password.otp.reset'));
        $this->post(route('password.otp.update'), $this->newPassword())->assertRedirect(route('system-management.login'));
    }
}
