<?php

namespace App\Models;

use App\Enums\User\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiscussionChannel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active',
        'roles',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        // Role anggota grup; null berarti terbuka untuk semua pengurus/staf.
        'roles' => 'array',
    ];

    /**
     * Role yang boleh memakai diskusi. Akun anggota koperasi tidak termasuk.
     *
     * @return array<int, string>
     */
    public static function staffRoles(): array
    {
        return array_values(array_diff(
            array_map(static fn (UserRole $role) => $role->value, UserRole::cases()),
            [UserRole::ANGGOTA_KOPERASI->value]
        ));
    }

    /**
     * Superadmin memantau dan mengelola semua grup.
     */
    public static function isSupervisor(?User $user): bool
    {
        return in_array($user?->role, [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value], true);
    }

    public function isAccessibleBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return self::isSupervisor($user)
            || ($this->is_active && ($this->roles === null || in_array($user->role, $this->roles, true)));
    }

    public function messages(): HasMany
    {
        return $this->hasMany(DiscussionMessage::class, 'channel_id');
    }
}
