<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'fecha_cita',
    'descripcion_cita',
    'matricula_vehiculo'
])]

class Cita extends Model
{
    //
}
