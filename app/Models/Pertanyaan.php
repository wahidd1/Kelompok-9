<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    protected $table = 'pertanyaan';
<<<<<<< HEAD

    protected $primaryKey = 'id_pertanyaan';

    public $timestamps = false;

    protected $fillable = [
        'id_kuis',
        'pertanyaan',
        'tipe',
    ];
=======
    protected $primaryKey = 'id_pertanyaan';
    public $timestamps = false;

    protected $fillable = ['id_kuis', 'pertanyaan', 'tipe'];
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

    public function kuis()
    {
        return $this->belongsTo(Kuis::class, 'id_kuis', 'id_kuis');
    }

    public function pilihan()
    {
<<<<<<< HEAD
        return $this->hasMany(PilihanJawaban::class, 'id_pertanyaan', 'id_pertanyaan');
    }
}
=======
        return $this->hasMany(PilihanJawaban::class, 'id_pertanyaan', 'id_pertanyaan')
            ->orderBy('id_pilihan');
    }
}
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
