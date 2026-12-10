<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\ApiAccessToken;
use App\Models\Koperasi\PengajuanVerifikasi;
use App\Models\Koperasi\PersetujuanSuratPinjaman;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\PersonalAccessToken;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasUuids, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [
        'id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getNamaLengkapAttribute(?string $value): string
    {
        return (string) ($value ?: $this->attributes['name'] ?? '');
    }

    /**
     * Hapus token API milik user. ID user berupa UUID sedangkan tokenable_id bertipe angka,
     * sehingga perbandingan langsung ditolak MySQL (error 1292).
     */
    public function revokeTokens(): void
    {
        PersonalAccessToken::query()
            ->where('tokenable_type', $this->getMorphClass())
            ->whereRaw('CAST(tokenable_id AS CHAR) = ?', [(string) $this->getKey()])
            ->delete();

        ApiAccessToken::query()->where('user_id', $this->getKey())->delete();
    }

    public function financeReports(): HasMany
    {
        return $this->hasMany(FinanceReport::class, 'generated_by');
    }

    public function financeInvoices(): HasMany
    {
        return $this->hasMany(FinanceInvoice::class, 'created_by');
    }

    public function financeInvoiceNotes(): HasMany
    {
        return $this->hasMany(FinanceInvoiceNote::class, 'user_id');
    }

    public function discussionMessages(): HasMany
    {
        return $this->hasMany(DiscussionMessage::class, 'user_id');
    }

    public function loginHistories(): HasMany
    {
        return $this->hasMany(LoginHistory::class, 'user_id');
    }

    public function anggota(): HasOne
    {
        return $this->hasOne(AnggotaKoperasi::class, 'user_id');
    }

    public function verifikasiPengajuan(): HasMany
    {
        return $this->hasMany(PengajuanVerifikasi::class, 'user_id');
    }

    public function persetujuanSurat(): HasMany
    {
        return $this->hasMany(PersetujuanSuratPinjaman::class, 'user_id');
    }
}
