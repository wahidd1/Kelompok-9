<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilKuis extends Model
{
    protected $table = 'hasil_kuis';

    protected $primaryKey = 'id_hasil';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_kuis',
        'skor',
        'skor_benar',
        'skor_salah',
        'tanggal',
    ];

    protected $casts = [
        'skor' => 'integer',
        'skor_benar' => 'integer',
        'skor_salah' => 'integer',
        'tanggal' => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kuis()
    {
        return $this->belongsTo(Kuis::class, 'id_kuis', 'id_kuis');
    }

    public function jawaban()
    {
        return $this->hasMany(JawabanPengguna::class, 'id_hasil', 'id_hasil');
    }
}
