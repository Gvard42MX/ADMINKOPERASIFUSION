<?php

namespace App\Support\Koperasi;

class NumberHelper
{
    public static function formatM(float|int $value): string
    {
        $absVal = abs($value);
        $sign = $value < 0 ? '-' : '';

        if ($absVal >= 1000000000) {
            $valInBillion = $absVal / 1000000000;
            return floor($valInBillion) == $valInBillion
                ? $sign . 'Rp ' . number_format($valInBillion, 0, ',', '.') . 'M'
                : $sign . 'Rp ' . number_format($valInBillion, 1, ',', '.') . 'M';
        }

        if ($absVal >= 1000000) {
            $valInMillion = $absVal / 1000000;
            return floor($valInMillion) == $valInMillion
                ? $sign . 'Rp ' . number_format($valInMillion, 0, ',', '.') . ' Jt'
                : $sign . 'Rp ' . number_format($valInMillion, 1, ',', '.') . ' Jt';
        }

        return $sign . 'Rp ' . number_format($absVal, 0, ',', '.');
    }
}
