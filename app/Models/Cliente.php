<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'curp',
        'fecha_nacimiento',
        'genero',
        'rol',
        'activo',
    ];
}
