<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

#[Fillable([
    'fecha_cita',
    'descripcion_cita',
    'matricula_vehiculo'
])]

class Cita extends Model
{
    use HasUuids;

    protected $table = 'citas';
}
