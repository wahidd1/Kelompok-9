<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanPengguna extends Model
{
    protected $table = 'jawaban_pengguna';
<<<<<<< HEAD

    protected $primaryKey = 'id_jawaban';

    public $timestamps = false;

    protected $fillable = [
        'id_hasil',
        'id_pengguna',
        'id_pertanyaan',
        'id_pilihan',
        'waktu_jawab',
    ];

    protected $casts = [
        'waktu_jawab' => 'datetime',
    ];
=======
    protected $primaryKey = 'id_jawaban';
    public $timestamps = false;

    protected $fillable = ['id_hasil', 'id_pengguna', 'id_pertanyaan', 'id_pilihan', 'waktu_jawab'];

    protected $casts = ['waktu_jawab' => 'datetime'];
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

    public function hasil()
    {
        return $this->belongsTo(HasilKuis::class, 'id_hasil', 'id_hasil');
    }

<<<<<<< HEAD
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

=======
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    public function pertanyaan()
    {
        return $this->belongsTo(Pertanyaan::class, 'id_pertanyaan', 'id_pertanyaan');
    }

    public function pilihan()
    {
        return $this->belongsTo(PilihanJawaban::class, 'id_pilihan', 'id_pilihan');
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
