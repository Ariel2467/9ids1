<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membresias extends Model
{
    protected $table = 'membresias';

    protected $fillable = [
        'id_membresia',
        'tipo',
        'precio',
        'duracion_dias',
        'clases',
        'descripcion',
        'id_usuario'
    ];
}
