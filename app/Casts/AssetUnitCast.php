<?php

namespace App\Casts;

use App\Enums\Asset\AssetUnit;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class AssetUnitCast implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?AssetUnit
    {
        return filled($value) ? new AssetUnit((string) $value) : null;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value instanceof AssetUnit) {
            return $value->value;
        }

        return filled($value) ? (string) $value : null;
    }
}
