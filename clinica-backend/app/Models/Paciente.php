<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = [
        'rut',
        'nombre',
        'apellido',
        'telefono',
        'email'
    ];
}
