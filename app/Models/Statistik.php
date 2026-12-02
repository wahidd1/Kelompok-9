<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistik extends Model
{
    protected $table = 'statistik';

    protected $primaryKey = 'id_statistik';

    public $timestamps = false;

    protected $fillable = [
        'indikator',
        'tahun',
        'nilai',
        'sumber',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'nilai' => 'float',
    ];
}
