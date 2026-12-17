<?php

namespace App\Models\TirtaJatikPers;

use Illuminate\Database\Eloquent\Model;

class PaketLangganan extends Model
{
    protected $table = 'paket_langganan';

    protected $fillable = [
        'nama',
        'harga',
        'durasi_hari',
        'deskripsi',
        'fitur',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'harga' => 'float',
        'durasi_hari' => 'integer',
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
