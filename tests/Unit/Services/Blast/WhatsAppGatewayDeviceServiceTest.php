<?php

namespace Tests\Unit\Services\Blast;

use App\Services\Blast\WhatsAppDeviceLabelStore;
use App\Services\Blast\WhatsAppGatewayDeviceService;
use App\Services\Blast\WhatsAppProviderSelector;
use Tests\TestCase;

class WhatsAppGatewayDeviceServiceTest extends TestCase
{
    public function test_list_devices_returns_wablas_devices_when_provider_is_wablas(): void
    {
        config([
            'services.whatsapp.provider' => 'wablas',
            'services.wablas.default_device' => 'pak_alfian',
            'services.wablas.token' => 'token-alfian-test',
            'services.wablas.devices' => [
                'pak_alfian' => [
                    'name' => 'Perangkat Pak Alfian',
                    'token' => 'token-alfian-test',
                    'secret_key' => 'secret-alfian-test',
                ],
                'kak_reni' => [
                    'name' => 'Perangkat Kak Reni',
                    'token' => '',
                    'secret_key' => '',
                ],
                'yayasan' => [
                    'name' => 'Perangkat Yayasan',
                    'token' => '',
                    'secret_key' => '',
                ],
            ],
        ]);

        $mockProviderSelector = $this->createMock(WhatsAppProviderSelector::class);
        $mockProviderSelector->method('getProvider')->willReturn('wablas');

        $labelStore = $this->createMock(WhatsAppDeviceLabelStore::class);
        $service = new WhatsAppGatewayDeviceService($labelStore, $mockProviderSelector);

        $result = $service->listDevices();

        $this->assertTrue($result['success'] ?? false);
        $data = $result['data'] ?? [];
        $this->assertSame('wablas', $data['provider'] ?? null);
        $this->assertSame('pak_alfian', $data['activeDeviceId'] ?? null);

        $devices = $data['devices'] ?? [];
        $this->assertCount(3, $devices);

        $byDevice = [];
        foreach ($devices as $d) {
            $byDevice[$d['deviceId']] = $d;
        }

        $this->assertArrayHasKey('pak_alfian', $byDevice);
        $this->assertSame('Perangkat Pak Alfian', $byDevice['pak_alfian']['label']);
        $this->assertSame('connected', $byDevice['pak_alfian']['status']);
        $this->assertTrue($byDevice['pak_alfian']['isConfigured']);
        $this->assertTrue($byDevice['pak_alfian']['isActive']);

        $this->assertArrayHasKey('kak_reni', $byDevice);
        $this->assertSame('Perangkat Kak Reni', $byDevice['kak_reni']['label']);
        $this->assertSame('disconnected', $byDevice['kak_reni']['status']);
        $this->assertFalse($byDevice['kak_reni']['isConfigured']);
        $this->assertFalse($byDevice['kak_reni']['isActive']);

        $this->assertArrayHasKey('yayasan', $byDevice);
        $this->assertSame('Perangkat Yayasan', $byDevice['yayasan']['label']);
        $this->assertSame('disconnected', $byDevice['yayasan']['status']);
        $this->assertFalse($byDevice['yayasan']['isConfigured']);

        $labels = $data['labels'] ?? [];
        $this->assertSame('Perangkat Pak Alfian', $labels['pak_alfian'] ?? null);
        $this->assertSame('Perangkat Kak Reni', $labels['kak_reni'] ?? null);
        $this->assertSame('Perangkat Yayasan', $labels['yayasan'] ?? null);
    }

    public function test_configured_kak_reni_device_shows_connected(): void
    {
        config([
            'services.whatsapp.provider' => 'wablas',
            'services.wablas.devices.kak_reni.token' => 'reni-token-xyz',
            'services.wablas.devices.kak_reni.secret_key' => 'reni-secret-xyz',
            'services.wablas.devices.kak_reni.name' => 'Perangkat Kak Reni',
        ]);

        $mockProviderSelector = $this->createMock(WhatsAppProviderSelector::class);
        $mockProviderSelector->method('getProvider')->willReturn('wablas');

        $labelStore = $this->createMock(WhatsAppDeviceLabelStore::class);
        $service = new WhatsAppGatewayDeviceService($labelStore, $mockProviderSelector);

        $result = $service->listDevices();
        $devices = $result['data']['devices'] ?? [];

        $reni = null;
        foreach ($devices as $d) {
            if ($d['deviceId'] === 'kak_reni') {
                $reni = $d;
                break;
            }
        }

        $this->assertNotNull($reni);
        $this->assertSame('connected', $reni['status']);
        $this->assertTrue($reni['isConfigured']);
    }

    public function test_sanitize_device_id(): void
    {
        $labelStore = $this->createMock(WhatsAppDeviceLabelStore::class);
        $service = new WhatsAppGatewayDeviceService($labelStore);

        $this->assertSame('pak_alfian', $service->sanitizeDeviceId('pak_alfian'));
        $this->assertSame('kak_reni', $service->sanitizeDeviceId('KAK_RENI'));
        $this->assertSame('yayasan', $service->sanitizeDeviceId(' yayasan '));
        $this->assertSame('my_device-1', $service->sanitizeDeviceId('my_device-1!@#'));
        $this->assertNull($service->sanitizeDeviceId(''));
        $this->assertNull($service->sanitizeDeviceId('   '));
        $this->assertNull($service->sanitizeDeviceId(null));
    }
}
