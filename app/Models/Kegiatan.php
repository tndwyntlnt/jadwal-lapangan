<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $fillable = ['nama', 'kode_lokasi', 'waktu', 'cuaca'];
    protected $casts = ['waktu' => 'datetime', 'dikonfirmasi_pada' => 'datetime'];
}