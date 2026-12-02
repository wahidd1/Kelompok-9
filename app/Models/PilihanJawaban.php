<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PilihanJawaban extends Model
{
    protected $table = 'pilihan_jawaban';
<<<<<<< HEAD

    protected $primaryKey = 'id_pilihan';

    public $timestamps = false;

    protected $fillable = [
        'id_pertanyaan',
        'opsi',
        'is_benar',
    ];

    protected $casts = [
        'is_benar' => 'boolean',
    ];
=======
    protected $primaryKey = 'id_pilihan';
    public $timestamps = false;

    protected $fillable = ['id_pertanyaan', 'opsi', 'is_benar'];

    protected $casts = ['is_benar' => 'boolean'];
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

    public function pertanyaan()
    {
        return $this->belongsTo(Pertanyaan::class, 'id_pertanyaan', 'id_pertanyaan');
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
