<?php

namespace Tests\Feature;

use App\Models\Koperasi\ApiAccessToken;
use App\Models\User;
use App\Services\User\UserService;
use App\Support\DefaultPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['auth.allow_default_password_login' => false]);
    }

    private function user(string $password): User
    {
        return User::create([
            'name' => 'Uji Aman',
            'nama_lengkap' => 'Uji Aman',
            'email' => 'aman@example.test',
            'email_verified_at' => now(),
            'password' => Hash::make($password),
            'role' => 'Anggota Koperasi',
        ]);
    }

    private function login(User $user, string $password)
    {
        return $this->withSession(['captcha_code' => 'ABCDE'])
            ->post(route('login'), ['email' => $user->email, 'password' => $password, 'captcha' => 'ABCDE']);
    }

    public function test_default_password_cannot_be_used_to_log_in(): void
    {
        $user = $this->user('Password-123!');

        $this->login($user, 'Password-123!')
            ->assertRedirect(route('password.request', ['email' => $user->email]));
        $this->assertGuest();

        $this->postJson('/api/v1/tokens', ['email' => $user->email, 'password' => 'Password-123!'])
            ->assertStatus(422);
        $this->assertSame(0, ApiAccessToken::count());
    }

    public function test_local_machine_may_allow_default_password_but_production_never(): void
    {
        config(['auth.allow_default_password_login' => true]);
        $user = $this->user('Password-123!');

        $this->login($user, 'Password-123!');
        $this->assertAuthenticatedAs($user);

        $this->app['env'] = 'production';
        $this->assertTrue(DefaultPassword::blocksLogin('Password-123!'));
    }

    public function test_initial_password_is_random(): void
    {
        $service = app(UserService::class);
        $first = $service->generateInitialPassword();

        $this->assertNotSame($first, $service->generateInitialPassword());
        $this->assertFalse(DefaultPassword::is($first));
    }

    public function test_password_change_revokes_api_tokens(): void
    {
        $user = $this->user('PasswordLama-123');
        $token = $this->postJson('/api/v1/tokens', ['email' => $user->email, 'password' => 'PasswordLama-123'])
            ->assertCreated()
            ->json('data.token');

        app(UserService::class)->updatePassword($user->id, 'PasswordBaru-123');

        $this->assertSame(0, ApiAccessToken::count());
        $this->withToken($token)->getJson('/api/v1/simpanan')->assertUnauthorized();
    }

    public function test_existing_session_ends_after_password_change(): void
    {
        $user = $this->user('PasswordLama-123');
        $this->login($user, 'PasswordLama-123');
        $this->get(route('koperasi.member.dashboard'))->assertOk();

        // Password diganti dari tempat lain.
        User::find($user->id)->forceFill(['password' => Hash::make('PasswordBaru-123')])->save();
        Auth::forgetGuards();

        $this->get(route('koperasi.member.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
