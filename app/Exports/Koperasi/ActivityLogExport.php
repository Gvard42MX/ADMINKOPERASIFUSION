<?php

namespace App\Exports\Koperasi;

use App\Models\Koperasi\ActivityLog;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogExport
{
    public static function download(?string $search = null, ?string $aktivitas = null): StreamedResponse
    {
        $query = ActivityLog::with('user')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('aktivitas', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($aktivitas) {
            $query->where('aktivitas', $aktivitas);
        }

        $headers = ['ID', 'Waktu', 'User', 'Email', 'Aktivitas', 'Deskripsi', 'Data', 'Data Sebelum', 'Data Sesudah', 'IP Address', 'User Agent'];

        $rows = $query->get()->map(function ($log) {
            return [
                $log->id,
                $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
                $log->user?->nama_lengkap ?? 'Sistem',
                $log->user?->email ?? '-',
                ucwords(str_replace('_', ' ', (string) $log->aktivitas)),
                $log->deskripsi ?? '-',
                $log->subject_type && $log->subject_id ? class_basename($log->subject_type) . ' #' . $log->subject_id : '-',
                $log->data_sebelum ? json_encode($log->data_sebelum, JSON_UNESCAPED_UNICODE) : '-',
                $log->data_sesudah ? json_encode($log->data_sesudah, JSON_UNESCAPED_UNICODE) : '-',
                $log->ip_address ?? '-',
                $log->user_agent ?? '-',
            ];
        })->all();

        $filename = 'activity-log-' . now()->format('Y-m-d-His') . '.xlsx';

        return LaporanExport::downloadXlsx($headers, $rows, $filename, 'ActivityLog');
    }
}
