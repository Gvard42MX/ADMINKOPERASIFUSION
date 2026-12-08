<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\KoperasiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Membuka setiap route GET koperasi dengan data demo dan memastikan tidak ada error server (5xx).
 */
class KoperasiSmokeTest extends TestCase
{
    use RefreshDatabase;

    private function firstId(string $table): mixed
    {
        return DB::table($table)->orderBy('id')->value('id');
    }

    private function routeParams(): array
    {
        return [
            'anggota' => $this->firstId('anggota_koperasi'),
            'transaction' => null, // diisi per prefix
            'pinjaman' => $this->firstId('pinjaman'),
            'surat' => $this->firstId('surat_ketentuan_pinjaman'),
            'verifikasi' => $this->firstId('pengajuan_verifikasi'),
            'format' => null,
        ];
    }

    public function test_every_koperasi_get_route_responds_without_server_error(): void
    {
        Mail::fake();
        $this->seed(KoperasiDemoSeeder::class);

        $users = [
            'admin' => User::where('email', 'admin.koperasi@ypik.local')->firstOrFail(),
            'pelunasan' => User::where('email', 'admin.pelunasan@ypik.local')->firstOrFail(),
            'pengawas' => User::where('email', 'pengawas.koperasi@ypik.local')->firstOrFail(),
            'member' => User::where('email', 'anggota.koperasi@ypik.local')->firstOrFail(),
        ];

        $params = $this->routeParams();
        $failures = [];
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();
            if (!str_starts_with($uri, 'koperasi/') || !in_array('GET', $route->methods(), true)) {
                continue;
            }

            $who = match (true) {
                str_starts_with($uri, 'koperasi/member') => 'member',
                str_starts_with($uri, 'koperasi/pengawas') => 'pengawas',
                default => 'admin',
            };

            $base = $uri;
            foreach ($route->parameterNames() as $name) {
                if ($name === 'format') {
                    continue;
                }
                $value = $params[$name] ?? null;
                if ($name === 'transaction') {
                    $value = str_starts_with($uri, 'koperasi/kas-usaha')
                        ? $this->firstId('transaksi_kas_usaha')
                        : $this->firstId('transaksi_simpanan');
                }
                if ($value === null) {
                    continue 2; // tidak ada data untuk parameter ini
                }
                $base = str_replace('{' . $name . '}', (string) $value, $base);
            }
            $urls = str_contains($base, '{format}')
                ? array_map(fn ($fmt) => str_replace('{format}', $fmt, $base), ['pdf', 'excel', 'csv'])
                : [$base];

            foreach ($urls as $url) {
                $this->app['auth']->forgetGuards();
                try {
                    $response = $this->actingAs($users[$who])->get('/' . $url);
                    $status = $response->getStatusCode();
                    if ($status >= 500) {
                        $exception = $response->exception;
                        $failures[] = sprintf('%s [%s] -> %d %s', $url, $who, $status,
                            $exception ? get_class($exception) . ': ' . $exception->getMessage() . ' @ ' . $exception->getFile() . ':' . $exception->getLine() : '');
                    }
                } catch (\Throwable $e) {
                    $failures[] = sprintf('%s [%s] -> THROW %s: %s', $url, $who, get_class($e), $e->getMessage());
                }
                $checked++;
            }
        }

        $this->assertGreaterThan(30, $checked, 'Terlalu sedikit route yang dicek');
        $this->assertSame([], $failures, implode("\n", $failures));
    }
}
