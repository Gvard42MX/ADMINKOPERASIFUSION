<?php

namespace App\Services\Koperasi;

use App\Models\Koperasi\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    public static function catat(
        string $aktivitas,
        ?Model $subject = null,
        ?array $dataSebelum = null,
        ?array $dataSesudah = null,
        ?string $deskripsi = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => Auth::id(),
            'aktivitas' => $aktivitas,
            'deskripsi' => $deskripsi,
            'data_sebelum' => $dataSebelum,
            'data_sesudah' => $dataSesudah,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject ? (string) $subject->getKey() : null,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}
