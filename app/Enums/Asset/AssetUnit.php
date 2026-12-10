<?php

namespace App\Enums\Asset;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ValueError;

/**
 * Unit bisnis pemilik aset. Daftarnya disimpan di tabel asset_units sehingga
 * superadmin bisa menambah unit baru tanpa mengubah kode.
 *
 * Bentuknya dibuat mirip enum (value, name, cases, from, tryFrom) agar kode lama tetap jalan.
 */
final class AssetUnit implements \JsonSerializable, \Stringable
{
    public const DEFAULTS = ['TK', 'SD', 'Yayasan'];

    public readonly string $name;

    public function __construct(public readonly string $value)
    {
        $this->name = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    /**
     * @return array<int, self>
     */
    public static function cases(): array
    {
        $names = Schema::hasTable('asset_units')
            ? DB::table('asset_units')->orderBy('id')->pluck('name')->all()
            : [];

        return array_map(static fn (string $name) => new self($name), $names ?: self::DEFAULTS);
    }

    public static function tryFrom(?string $value): ?self
    {
        $needle = mb_strtolower(trim((string) $value));

        foreach (self::cases() as $unit) {
            if (mb_strtolower($unit->value) === $needle) {
                return $unit;
            }
        }

        return null;
    }

    public static function from(string $value): self
    {
        return self::tryFrom($value) ?? throw new ValueError("Unit bisnis '{$value}' tidak dikenal.");
    }

    /**
     * Cari unit yang namanya disebut di dalam teks (mis. judul sheet import).
     * Nama terpanjang dicek lebih dulu supaya yang paling spesifik menang.
     */
    public static function findInText(string $text): ?self
    {
        $units = self::cases();
        usort($units, static fn (self $a, self $b) => mb_strlen($b->value) <=> mb_strlen($a->value));

        foreach ($units as $unit) {
            if (preg_match('/(?<![\p{L}\p{N}])' . preg_quote($unit->value, '/') . '(?![\p{L}\p{N}])/iu', $text) === 1) {
                return $unit;
            }
        }

        return null;
    }
}
