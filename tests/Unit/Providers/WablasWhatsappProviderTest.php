<?php

namespace Tests\Unit\Providers;

use App\DataTransferObjects\BlastPayload;
use App\Providers\Messaging\WablasWhatsappProvider;
use Illuminate\Support\Facades\Http;
use Silvanix\Wablas\Check as WablasCheck;
use Silvanix\Wablas\Device as WablasDevice;
use Tests\TestCase;

class WablasWhatsappProviderTest extends TestCase
{
    public function test_send_text_uses_configured_wablas_endpoint_and_token(): void
    {
        config([
            'services.wablas.token' => 'wablas-token',
            'services.wablas.secret_key' => 'wablas-secret',
            'services.wablas.base_url' => 'https://jkt.wablas.com',
            'services.wablas.server' => null,
        ]);

        Http::fake(function ($request) {
            $this->assertSame('https://jkt.wablas.com/api/send-message', $request->url());
            $this->assertSame('POST', $request->method());
            $this->assertSame('wablas-token.wablas-secret', $request->header('Authorization')[0] ?? null);
            $this->assertSame('628123456789', $request['phone']);
            $this->assertSame('Halo', $request['message']);

            return Http::response([
                'status' => true,
                'message' => 'success',
                'data' => [
                    'messages' => [[
                        'status' => 'sent',
                    ]],
                ],
            ], 200);
        });

        $provider = new WablasWhatsappProvider();
        $payload = new BlastPayload('Halo');

        $result = $provider->send('628123456789', $payload);

        $this->assertTrue($result);
        $this->assertSame('success', $payload->meta['provider_message'] ?? null);
        $this->assertSame('sent', $payload->meta['provider_delivery_status'] ?? null);
        Http::assertSentCount(1);
    }

    public function test_pending_wablas_response_remains_pending_and_keeps_message_reference(): void
    {
        config([
            'services.wablas.token' => 'wablas-token',
            'services.wablas.secret_key' => 'wablas-secret',
            'services.wablas.base_url' => 'https://jkt.wablas.com',
            'services.wablas.server' => null,
        ]);

        Http::fake([
            'https://jkt.wablas.com/api/send-message' => Http::response([
                'status' => true,
                'message' => 'Message is pending and waiting to be processed',
                'data' => [
                    'messages' => [[
                        'id' => 'wablas-message-123',
                        'status' => 'pending',
                    ]],
                ],
            ], 200),
        ]);

        $payload = new BlastPayload('Halo');
        $result = (new WablasWhatsappProvider())->send('628123456789', $payload);

        $this->assertTrue($result);
        $this->assertSame('pending', $payload->meta['provider_delivery_status'] ?? null);
        $this->assertSame('wablas-message-123', $payload->meta['provider_reference'] ?? null);
        $this->assertSame('wablas-message-123', $payload->meta['provider_message_id'] ?? null);
    }

    public function test_send_returns_false_when_wablas_token_is_missing(): void
    {
        config([
            'services.wablas.token' => '',
            'services.wablas.secret_key' => '',
            'services.wablas.base_url' => 'https://jkt.wablas.com',
            'services.wablas.server' => null,
        ]);

        Http::fake();

        $provider = new WablasWhatsappProvider();
        $payload = new BlastPayload('Halo');

        $result = $provider->send('628123456789', $payload);

        $this->assertFalse($result);
        $this->assertSame('Wablas token belum dikonfigurasi.', $payload->meta['provider_error'] ?? null);
        Http::assertNothingSent();
    }

    public function test_string_false_status_is_not_treated_as_success(): void
    {
        config([
            'services.wablas.token' => 'wablas-token',
            'services.wablas.secret_key' => 'wablas-secret',
            'services.wablas.base_url' => 'https://jkt.wablas.com',
            'services.wablas.server' => null,
        ]);

        Http::fake([
            'https://jkt.wablas.com/api/send-message' => Http::response([
                'status' => 'false',
                'message' => 'device disconnected',
            ], 200),
        ]);

        $provider = new WablasWhatsappProvider();
        $payload = new BlastPayload('Halo');

        $result = $provider->send('628123456789', $payload);

        $this->assertFalse($result);
        $this->assertSame('device disconnected', $payload->meta['provider_error'] ?? null);
    }

    public function test_device_info_uses_raw_token_without_secret(): void
    {
        if (!class_exists(\Silvanix\Wablas\Device::class)) {
            $this->markTestSkipped('Paket plugin-wablas (Silvanix\Wablas) tidak terpasang di proyek ini.');
        }

        config([
            'services.wablas.token' => 'wablas-token',
            'services.wablas.secret_key' => 'wablas-secret',
            'services.wablas.base_url' => 'https://jkt.wablas.com',
            'services.wablas.server' => null,
        ]);

        Http::fake(function ($request) {
            $this->assertSame(
                'https://jkt.wablas.com/api/device/info?token=wablas-token',
                $request->url()
            );

            return Http::response([
                'status' => true,
                'data' => [
                    'status' => 'connected',
                ],
            ], 200);
        });

        $result = (new WablasDevice())->info();

        $this->assertTrue($result['status'] ?? false);
    }

    public function test_phone_check_uses_raw_token_and_wablas_host(): void
    {
        if (!class_exists(\Silvanix\Wablas\Check::class)) {
            $this->markTestSkipped('Paket plugin-wablas (Silvanix\Wablas) tidak terpasang di proyek ini.');
        }

        config([
            'services.wablas.token' => 'wablas-token',
            'services.wablas.secret_key' => 'wablas-secret',
            'services.wablas.base_url' => 'https://jkt.wablas.com',
            'services.wablas.server' => null,
        ]);

        Http::fake(function ($request) {
            $this->assertSame(
                'https://phone.wablas.com/check-phone-number?phones=628123456789',
                $request->url()
            );
            $this->assertSame('wablas-token', $request->header('Authorization')[0] ?? null);
            $this->assertSame('https://jkt.wablas.com', $request->header('Url')[0] ?? null);

            return Http::response([
                'status' => 'success',
                'message' => 'Success',
            ], 200);
        });

        $result = (new WablasCheck())->phone('628123456789');

        $this->assertSame('success', $result['status'] ?? null);
    }

    public function test_send_with_pak_alfian_device_uses_alfian_credentials(): void
    {
        config([
            'services.wablas.devices.pak_alfian.token' => 'alfian-token',
            'services.wablas.devices.pak_alfian.secret_key' => 'alfian-secret',
            'services.wablas.devices.pak_alfian.server' => 'jkt',
        ]);

        Http::fake(function ($request) {
            $this->assertSame('https://jkt.wablas.com/api/send-message', $request->url());
            $this->assertSame('alfian-token.alfian-secret', $request->header('Authorization')[0] ?? null);

            return Http::response([
                'status' => true,
                'message' => 'success',
                'data' => [
                    'messages' => [['status' => 'sent']],
                ],
            ], 200);
        });

        $provider = new WablasWhatsappProvider();
        $payload = new BlastPayload('Halo Pak Alfian');
        $payload->setMeta('device_id', 'pak_alfian');

        $result = $provider->send('6287888370352', $payload);

        $this->assertTrue($result);
        $this->assertSame('pak_alfian', $payload->meta['device_id'] ?? null);
        $this->assertSame('Perangkat Pak Alfian', $payload->meta['provider_device_name'] ?? null);
    }

    public function test_send_with_kak_reni_device_uses_reni_credentials(): void
    {
        config([
            'services.wablas.devices.kak_reni.token' => 'reni-token-123',
            'services.wablas.devices.kak_reni.secret_key' => 'reni-secret-456',
            'services.wablas.devices.kak_reni.server' => 'jkt',
        ]);

        Http::fake(function ($request) {
            $this->assertSame('https://jkt.wablas.com/api/send-message', $request->url());
            $this->assertSame('reni-token-123.reni-secret-456', $request->header('Authorization')[0] ?? null);

            return Http::response([
                'status' => true,
                'message' => 'success',
                'data' => [
                    'messages' => [['status' => 'sent']],
                ],
            ], 200);
        });

        $provider = new WablasWhatsappProvider();
        $payload = new BlastPayload('Halo Kak Reni');
        $payload->setMeta('device_id', 'kak_reni');

        $result = $provider->send('6287888370352', $payload);

        $this->assertTrue($result);
        $this->assertSame('kak_reni', $payload->meta['device_id'] ?? null);
        $this->assertSame('Perangkat Kak Reni', $payload->meta['provider_device_name'] ?? null);
    }

    public function test_send_with_yayasan_device_uses_yayasan_credentials(): void
    {
        config([
            'services.wablas.devices.yayasan.token' => 'yayasan-token-789',
            'services.wablas.devices.yayasan.secret_key' => 'yayasan-secret-012',
            'services.wablas.devices.yayasan.server' => 'jkt',
        ]);

        Http::fake(function ($request) {
            $this->assertSame('https://jkt.wablas.com/api/send-message', $request->url());
            $this->assertSame('yayasan-token-789.yayasan-secret-012', $request->header('Authorization')[0] ?? null);

            return Http::response([
                'status' => true,
                'message' => 'success',
                'data' => [
                    'messages' => [['status' => 'sent']],
                ],
            ], 200);
        });

        $provider = new WablasWhatsappProvider();
        $payload = new BlastPayload('Halo Yayasan');
        $payload->setMeta('device_id', 'yayasan');

        $result = $provider->send('6287888370352', $payload);

        $this->assertTrue($result);
        $this->assertSame('yayasan', $payload->meta['device_id'] ?? null);
        $this->assertSame('Perangkat Yayasan', $payload->meta['provider_device_name'] ?? null);
    }

    public function test_send_with_unconfigured_device_fails_gracefully(): void
    {
        config([
            'services.wablas.devices.kak_reni.token' => '',
            'services.wablas.devices.kak_reni.secret_key' => '',
        ]);

        Http::fake();

        $provider = new WablasWhatsappProvider();
        $payload = new BlastPayload('Halo Kak Reni');
        $payload->setMeta('device_id', 'kak_reni');

        $result = $provider->send('6287888370352', $payload);

        $this->assertFalse($result);
        $this->assertSame('Token Wablas untuk Perangkat Kak Reni belum dikonfigurasi.', $payload->meta['provider_error'] ?? null);
        Http::assertNothingSent();
    }

    public function test_device_aliases_are_normalized_correctly(): void
    {
        $provider = new WablasWhatsappProvider();

        $this->assertSame('pak_alfian', $provider->normalizeDeviceId('alfian'));
        $this->assertSame('pak_alfian', $provider->normalizeDeviceId('pak_alfian'));
        $this->assertSame('pak_alfian', $provider->normalizeDeviceId('perangkat_pak_alfian'));

        $this->assertSame('kak_reni', $provider->normalizeDeviceId('reni'));
        $this->assertSame('kak_reni', $provider->normalizeDeviceId('kak-reni'));
        $this->assertSame('kak_reni', $provider->normalizeDeviceId('perangkat_kak_reni'));

        $this->assertSame('yayasan', $provider->normalizeDeviceId('yayasan'));
        $this->assertSame('yayasan', $provider->normalizeDeviceId('perangkat_yayasan'));

        $this->assertNull($provider->normalizeDeviceId(''));
        $this->assertNull($provider->normalizeDeviceId('bawaan'));
        $this->assertNull($provider->normalizeDeviceId('default'));
    }
}
