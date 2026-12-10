<?php

namespace App\Services\Report;

use App\DataTransferObjects\BlastAttachment;
use App\DataTransferObjects\BlastPayload;
use App\Enums\Asset\AssetCategory;
use App\Models\Asset\Asset;
use App\Models\Log\MaintenanceLog;
use App\Models\MaintenanceNotificationRecipient;
use App\Services\Blast\EmailBlastService;
use App\Support\AssetPublicUrl;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MaintenanceNotificationService
{
    public const MASTER_RECIPIENT = 'Ridodwikurniawan@gmail.com';

    public function __construct(
        private EmailBlastService $emailBlastService
    ) {}

    private const MASTER_SETTING_KEY = 'maintenance_master_email';

    /**
     * Email utama bisa diganti dari dashboard; MASTER_RECIPIENT hanya nilai awal.
     */
    public function getMasterRecipient(): string
    {
        $email = \App\Models\AppSetting::query()->where('key', self::MASTER_SETTING_KEY)->first()?->value['email'] ?? null;

        return filled($email) ? (string) $email : self::MASTER_RECIPIENT;
    }

    public function setMasterRecipient(string $email): void
    {
        \App\Models\AppSetting::query()->updateOrCreate(
            ['key' => self::MASTER_SETTING_KEY],
            ['value' => ['email' => $email]]
        );

        // Alamat yang jadi email utama tidak perlu tercatat lagi sebagai tambahan.
        MaintenanceNotificationRecipient::query()->where('email', $email)->delete();
    }

    public function sendForLog(
        MaintenanceLog $log,
        bool $manuallyTriggered = false,
        array $manualRecipients = [],
        ?array $selectedAdditionalRecipientIds = null
    ): array {
        $log->loadMissing(['asset', 'maintenanceDocumentations']);

        $asset = $log->asset;
        if (!$asset instanceof Asset) {
            throw new RuntimeException('Aset untuk laporan maintenance tidak ditemukan.');
        }

        $recipients = $this->resolveRecipients($manualRecipients, $selectedAdditionalRecipientIds);
        if ($recipients === []) {
            throw new RuntimeException('Email tujuan notifikasi maintenance belum dikonfigurasi.');
        }

        $subject = $this->buildSubject($log, $asset, $manuallyTriggered);
        $payload = $this->buildPayload($log, $asset, $manuallyTriggered);

        foreach ($recipients as $recipient) {
            $sent = $this->emailBlastService->send($recipient, $subject, $payload);
            if (!$sent) {
                throw new RuntimeException('Email notifikasi maintenance gagal dikirim ke ' . $recipient . '.');
            }
        }

        Log::info('[MAINTENANCE EMAIL SENT]', [
            'maintenance_log_id' => (string) $log->id,
            'asset_id' => (string) $asset->id,
            'recipients' => $recipients,
            'mode' => $manuallyTriggered ? 'manual' : 'automatic',
        ]);

        return $recipients;
    }

    public function formatRecipients(array $recipients): string
    {
        return implode(', ', $recipients);
    }

    public function getRecipientPayload(): array
    {
        $masterRecipient = $this->getMasterRecipient();
        $storedRecipients = $this->getAdditionalRecipients();
        $storedRecipientPayload = $storedRecipients
            ->map(function (MaintenanceNotificationRecipient $recipient): array {
                $label = $recipient->name
                    ? $recipient->name . ' (' . $recipient->email . ')'
                    : $recipient->email;

                return [
                    'id' => (string) $recipient->id,
                    'name' => $recipient->name,
                    'email' => $recipient->email,
                    'label' => $label,
                ];
            })
            ->values()
            ->all();

        $allRecipients = $this->resolveRecipients();

        return [
            'master' => $masterRecipient,
            'stored' => $storedRecipientPayload,
            'selectedStoredIds' => array_map(
                static fn (array $recipient): string => (string) $recipient['id'],
                $storedRecipientPayload
            ),
            'storedDisplay' => implode(', ', array_map(
                static fn (array $recipient): string => (string) $recipient['email'],
                $storedRecipientPayload
            )),
            'all' => $allRecipients,
            'allDisplay' => $this->formatRecipients($allRecipients),
            'additionalCount' => count($storedRecipientPayload),
            'totalCount' => count($allRecipients),
        ];
    }

    public function createAdditionalRecipient(
        array $attributes,
        ?string $actorId = null
    ): MaintenanceNotificationRecipient {
        return MaintenanceNotificationRecipient::query()->create([
            'name' => ($attributes['name'] ?? null) ?: null,
            'email' => strtolower(trim((string) $attributes['email'])),
            'created_by' => $actorId,
        ]);
    }

    public function deleteAdditionalRecipient(MaintenanceNotificationRecipient $recipient): void
    {
        $recipient->delete();
    }

    /**
     * @return Collection<int, MaintenanceNotificationRecipient>
     */
    public function getAdditionalRecipients(): Collection
    {
        return MaintenanceNotificationRecipient::query()
            ->orderBy('name')
            ->orderBy('email')
            ->get();
    }

    private function buildSubject(
        MaintenanceLog $log,
        Asset $asset,
        bool $manuallyTriggered
    ): string {
        $mode = $manuallyTriggered ? 'Manual' : 'Otomatis';
        $dateLabel = $log->date?->format('d-m-Y') ?? now()->format('d-m-Y');

        return sprintf(
            '[%s] Notifikasi Maintenance Aset %s - %s',
            $mode,
            (string) $asset->account_code,
            $dateLabel
        );
    }

    private function buildPayload(
        MaintenanceLog $log,
        Asset $asset,
        bool $manuallyTriggered
    ): BlastPayload {
        $documentationUrls = $log->maintenanceDocumentations
            ->map(fn ($documentation) => $documentation->url)
            ->values()
            ->all();

        $lines = [
            'Notifikasi maintenance aset berhasil terdeteksi oleh sistem.',
            'Mode pengiriman: ' . ($manuallyTriggered ? 'Manual' : 'Otomatis'),
            'ID laporan: ' . (string) $log->id,
            'Status laporan: ' . (string) ($log->status?->value ?? 'Pending'),
            '',
            'Data aset',
            '- Kode aset: ' . (string) $asset->account_code,
            '- Kategori: ' . $this->resolveCategoryLabel($asset->category),
            '- Lokasi: ' . ((string) $asset->location !== '' ? (string) $asset->location : '-'),
            '- Tahun pembelian: ' . ((string) ($asset->purchase_year ?? '') !== '' ? (string) $asset->purchase_year : '-'),
            '- Link detail aset: ' . AssetPublicUrl::detailUrl((string) $asset->id),
            '',
            'Data maintenance',
            '- Nama pekerja: ' . (string) $log->worker_name,
            '- Tanggal pengerjaan: ' . ($log->date?->format('d-m-Y') ?? '-'),
            '- PIC: ' . (string) $log->pic,
            '- Biaya: ' . (string) $log->cost_formatted,
            '- Masalah aset: ' . (string) $log->issue_description,
            '- Deskripsi pengerjaan: ' . (string) $log->working_description,
            '',
            'Dokumentasi',
            '- Jumlah lampiran: ' . number_format($log->maintenanceDocumentations->count(), 0, ',', '.'),
        ];

        foreach ($documentationUrls as $index => $documentationUrl) {
            $lines[] = sprintf('- URL dokumentasi %d: %s', $index + 1, $documentationUrl);
        }

        $payload = new BlastPayload(implode(PHP_EOL, $lines));
        $payload
            ->setMeta('maintenance_log_id', (string) $log->id)
            ->setMeta('asset_id', (string) $asset->id)
            ->setMeta('notification_mode', $manuallyTriggered ? 'manual' : 'automatic');

        foreach ($log->maintenanceDocumentations as $index => $documentation) {
            $absolutePath = storage_path('app/public/' . ltrim((string) $documentation->document_path, '/\\'));
            if (!is_file($absolutePath)) {
                continue;
            }

            $payload->addAttachment(new BlastAttachment(
                $absolutePath,
                'dokumentasi-maintenance-' . ($index + 1) . '.jpg',
                'image/jpeg'
            ));
        }

        return $payload;
    }

    private function resolveCategoryLabel(mixed $category): string
    {
        if ($category instanceof AssetCategory) {
            return $category->label();
        }

        $value = trim((string) $category);

        return $value !== '' ? $value : '-';
    }

    /**
     * @param array<int, string> $manualRecipients
     * @return array<int, string>
     */
    private function resolveRecipients(
        array $manualRecipients = [],
        ?array $selectedAdditionalRecipientIds = null
    ): array
    {
        $additionalRecipients = $this->resolveAdditionalRecipientEmails($selectedAdditionalRecipientIds);

        $candidates = array_merge(
            [$this->getMasterRecipient()],
            $additionalRecipients,
            $manualRecipients
        );

        $uniqueRecipients = [];

        foreach ($candidates as $candidate) {
            $recipient = trim((string) $candidate);
            if ($recipient === '' || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
                continue;
            }

            $normalizedKey = strtolower($recipient);
            if (!array_key_exists($normalizedKey, $uniqueRecipients)) {
                $uniqueRecipients[$normalizedKey] = $recipient;
            }
        }

        return array_values($uniqueRecipients);
    }

    /**
     * @param array<int, string>|null $selectedAdditionalRecipientIds
     * @return array<int, string>
     */
    private function resolveAdditionalRecipientEmails(?array $selectedAdditionalRecipientIds = null): array
    {
        $query = MaintenanceNotificationRecipient::query()
            ->orderBy('name')
            ->orderBy('email');

        if (is_array($selectedAdditionalRecipientIds)) {
            if ($selectedAdditionalRecipientIds === []) {
                return [];
            }

            $query->whereIn('id', $selectedAdditionalRecipientIds);
        }

        return $query
            ->pluck('email')
            ->map(static fn ($email): string => trim((string) $email))
            ->filter(static fn (string $email): bool => $email !== '')
            ->values()
            ->all();
    }
}
