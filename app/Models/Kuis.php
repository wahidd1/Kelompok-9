<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    protected $table = 'kuis';

    protected $primaryKey = 'id_kuis';

    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'judul',
        'deskripsi',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function pertanyaan()
    {
        return $this->hasMany(Pertanyaan::class, 'id_kuis', 'id_kuis');
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class, 'id_kuis', 'id_kuis');
    }
}
