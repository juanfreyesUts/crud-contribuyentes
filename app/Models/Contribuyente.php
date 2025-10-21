<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contribuyente extends Model
{

    protected $fillable = [
        'id',
        'tipo_documento',
        'documento',
        'nombres',
        'apellidos',
        'telefono',
        'celular',
        'email',
        'direccion',
        'usuario',
    ];
}
