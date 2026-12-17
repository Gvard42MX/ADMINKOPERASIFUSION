<?php

namespace App\Models\TirtaJatikPers;

use Illuminate\Database\Eloquent\Model;

class LanggananUser extends Model
{
    protected $table = 'langganan_user';

    protected $fillable = [
        'user_id',
        'paket_id',
        'nama_paket',
        'harga',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status',
        'mulai_pada',
        'berakhir_pada',
        'catatan_admin',
    ];

    protected $casts = [
        'harga' => 'float',
        'mulai_pada' => 'datetime',
        'berakhir_pada' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    public function paket()
    {
        return $this->belongsTo(PaketLangganan::class, 'paket_id', 'id');
    }

    public function isActive(): bool
    {
        return $this->status === 'aktif' && $this->berakhir_pada && $this->berakhir_pada->isFuture();
    }
}
