<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';
<<<<<<< HEAD

    protected $primaryKey = 'id_feedback';

    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'id_pengguna',
        'isi_feedback',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
=======
    protected $primaryKey = 'id_feedback';
    public $timestamps = false;

    protected $fillable = ['id_admin', 'id_pengguna', 'isi_feedback', 'tanggal'];
    protected $casts = ['tanggal' => 'datetime'];
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
