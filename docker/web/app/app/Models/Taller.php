<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nombre',
    'hora_apertura',
    'hora_cierre',
    'dias_abiertos',
    'telefono_contacto',
    'correo_contacto',
    'url_ubicacion'
])]

class Taller extends Model
{
    protected function casts(): array
    {
        return [
            'dias_abiertos' => 'array',
        ];
    }
}
