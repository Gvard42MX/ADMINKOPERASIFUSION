<?php

namespace App\Models\TirtaJatikPers;

use Illuminate\Database\Eloquent\Model;

class Naskah extends Model
{
    protected $table = 'naskahs';

    protected $fillable = ['judul', 'sub_judul', 'sinopsis'];

    public function penuliss()
    {
        return $this->hasMany(Penulis::class, 'naskah_id')->orderBy('urutan', 'asc');
    }

    public function penulis()
    {
        return $this->penuliss();
    }
}
