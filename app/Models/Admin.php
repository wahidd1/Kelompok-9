<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function tokens()
    {
        return $this->morphMany(PersonalAccessToken::class, 'tokenable');
    }

    public function artikel()
    {
        return $this->hasMany(Artikel::class, 'id_admin', 'id_admin');
    }

    public function kuis()
    {
        return $this->hasMany(Kuis::class, 'id_admin', 'id_admin');
    }
}
