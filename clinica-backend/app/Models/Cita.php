<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $fillable = [
        'rut',
        'nombre',
        'apellido',
        'telefono',
        'email',
        'sucursal',
        'profesional',
        'box',
        'hora',
        'fecha',
        'procedimiento',
        'duracion',
        'valor_tratamiento'
    ];
}
