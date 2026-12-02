<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'email',
        'password',
        'gender',
        'umur',
        'tanggal_daftar',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'umur' => 'integer',
        'tanggal_daftar' => 'datetime',
    ];

    public function tokens()
    {
        return $this->morphMany(PersonalAccessToken::class, 'tokenable');
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class, 'id_pengguna', 'id_pengguna');
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class, 'id_pengguna', 'id_pengguna');
    }
}
