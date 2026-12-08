<?php

namespace Tests\Feature;

use App\Enums\User\UserRole;
use App\Models\User;
use Database\Seeders\KoperasiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Membuka setiap halaman GET tanpa parameter (di luar koperasi, yang punya KoperasiSmokeTest)
 * untuk beberapa role dan memastikan tidak ada error server.
 */
class AllPagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    /** Endpoint yang memang membalas 502 jika layanan eksternal (gateway WhatsApp) tidak berjalan. */
    private const EXTERNAL_DEPENDENT = [
        'admin/blast/whatsapp/gateway-status',
        'admin/blast/whatsapp/gateway-queue',
    ];

    public function test_every_parameterless_get_page_responds_without_server_error(): void
    {
        Mail::fake();
        $this->seed(KoperasiDemoSeeder::class);

        $roles = [UserRole::SYSTEM_MANAGEMENT, UserRole::FINANCE, UserRole::BLASTING, UserRole::ASSET_MANAGER];
        $failures = [];
        $checked = 0;

        foreach ($roles as $i => $role) {
            $user = User::create([
                'name' => 'Smoke ' . $i,
                'nama_lengkap' => 'Smoke ' . $i,
                'email' => "smoke{$i}@example.test",
                'password' => Hash::make('SmokePass123'),
                'role' => $role->value,
                'email_verified_at' => now(),
            ]);

            foreach (Route::getRoutes() as $route) {
                $uri = $route->uri();
                if (!in_array('GET', $route->methods(), true)
                    || str_contains($uri, '{')
                    || str_starts_with($uri, 'koperasi')
                    || str_starts_with($uri, '_')
                    || str_starts_with($uri, 'api/')
                    || str_contains($uri, 'logout')
                    || in_array($uri, self::EXTERNAL_DEPENDENT, true)) {
                    continue;
                }

                $this->app['auth']->forgetGuards();
                $checked++;

                $response = $this->actingAs($user)->get('/' . $uri);
                if ($response->getStatusCode() >= 500) {
                    $e = $response->exception;
                    $failures[] = sprintf('%d /%s [%s] %s', $response->getStatusCode(), $uri, $role->value,
                        $e ? get_class($e) . ': ' . $e->getMessage() : '');
                }
            }
        }

        $this->assertGreaterThan(50, $checked);
        $this->assertSame([], $failures, implode("\n", $failures));
    }
}
