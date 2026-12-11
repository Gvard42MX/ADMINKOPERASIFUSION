<?php

namespace App\Providers;

use App\Contracts\Messaging\EmailProviderInterface;
use App\Contracts\Messaging\WhatsappProviderInterface;
use App\Providers\Messaging\SmtpEmailProvider;
use App\Providers\Messaging\FonnteWhatsappProvider;
use App\Providers\Messaging\GatewayWhatsappProvider;
use App\Providers\Messaging\WablasWhatsappProvider;
use App\Services\Blast\WhatsAppProviderSelector;

use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

use App\Services\AccessControl\PermissionService;
use App\Enums\Portal\PortalPermission;
use App\Models\FinanceCategory;
use App\Services\Recipient\RecipientNormalizer;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ======================
        // EMAIL PROVIDER
        // ======================
        $this->app->bind(
            EmailProviderInterface::class,
            SmtpEmailProvider::class
        );

        // ======================
        // WHATSAPP PROVIDER
        // ======================
        $whatsappProvider = strtolower(
            (string) (new WhatsAppProviderSelector())->getProvider()
        );

        $this->app->bind(
            WhatsappProviderInterface::class,
            match ($whatsappProvider) {
                'fonnte' => FonnteWhatsappProvider::class,
                'gateway', 'baileys', 'node' => GatewayWhatsappProvider::class,
                default => WablasWhatsappProvider::class,
            }
        );

        // ======================
        // RECIPIENT NORMALIZER
        // (INI YANG HILANG KEMARIN)
        // ======================
        $this->app->singleton(RecipientNormalizer::class);
    }

    public function boot(): void
    {
        // Detail error hanya boleh tampil di komputer lokal / pengujian. Di lingkungan lain
        // (production, staging, salah ketik APP_ENV) debug selalu dimatikan.
        if (!$this->app->environment(['local', 'testing'])) {
            config(['app.debug' => false]);
        }

        if (config('app.force_https')) {
            URL::forceScheme('https');
        }

        Paginator::useBootstrapFive();

        RateLimiter::for('blast-email', function () {
            $perMinute = max(
                1,
                (int) config('blast.rate_limits.email_per_minute', 90)
            );

            return Limit::perMinute($perMinute)->by('blast-channel-email');
        });

        RateLimiter::for('blast-whatsapp', function () {
            $perMinute = max(
                1,
                (int) config('blast.rate_limits.whatsapp_per_minute', 45)
            );

            return Limit::perMinute($perMinute)->by('blast-channel-whatsapp');
        });

        RateLimiter::for('public-maintenance-submission', function (Request $request) {
            $assetId = (string) $request->input('asset_id', 'unknown-asset');
            $key = sprintf(
                'public-maintenance:%s:%s',
                (string) $request->ip(),
                $assetId
            );

            return Limit::perMinute(3)
                ->by($key)
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Terlalu banyak pengiriman laporan maintenance. Silakan coba lagi dalam beberapa menit.',
                    ], 429, $headers);
                });
        });

        RateLimiter::for('password-reset', function (Request $request) {
            $key = sprintf(
                'password-reset:%s:%s',
                strtolower((string) $request->input('email', 'unknown')),
                (string) $request->ip()
            );

            return Limit::perMinute(3)
                ->by($key)
                ->response(function (Request $request, array $headers) {
                    return back()
                        ->withErrors(['email' => 'Permintaan reset password terlalu banyak. Tunggu sebentar lalu coba lagi.'])
                        ->withInput($request->only('email'))
                        ->withHeaders($headers);
                });
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('otp', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('api-token', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('email-relay', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('system-management-login', function (Request $request) {
            $key = sprintf(
                'system-management-login:%s:%s',
                strtolower((string) $request->input('email', 'unknown')),
                (string) $request->ip()
            );

            $response = function (Request $request, array $headers) {
                return back()
                    ->with('auth_failed', 'Percobaan login terlalu banyak. Tunggu sebentar lalu coba lagi.')
                    ->withInput($request->only('email'))
                    ->withHeaders($headers);
            };

            return [
                Limit::perMinute(3)->by($key)->response($response),
                Limit::perMinute(10)->by('sm-ip:' . (string) $request->ip())->response($response),
            ];
        });

        Blade::if('permission', function (string $permission) {
            return auth()->check()
                && app(PermissionService::class)
                    ->checkAccess(
                        auth()->user(),
                        PortalPermission::from($permission)->value
                    );
        });

        View::composer('finance.*', function ($view): void {
            $categories = collect();
            if (Schema::hasTable('finance_categories')) {
                $columns = ['id', 'name', 'status'];
                foreach (['category_type', 'source_type', 'sort_order'] as $column) {
                    if (Schema::hasColumn('finance_categories', $column)) {
                        $columns[] = $column;
                    }
                }

                $query = FinanceCategory::query()
                    ->active();

                if (Schema::hasColumn('finance_categories', 'sort_order')) {
                    $query->orderBy('sort_order');
                }

                $query->orderBy('name');

                $categories = $query->get($columns);
            }

            $view->with('financeCategoryOptions', $categories);
        });
    }
}
