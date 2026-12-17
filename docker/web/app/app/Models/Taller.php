<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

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
    use HasUuids;

    protected $table = 'talleres';

    protected function casts(): array
    {
        return [
            'dias_abiertos' => 'array',
        ];
    }
}
