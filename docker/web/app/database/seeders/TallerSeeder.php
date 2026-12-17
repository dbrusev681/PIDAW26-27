<?php

namespace Database\Seeders;

use App\Models\Taller;
use Illuminate\Database\Seeder;

class TallerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $talleres = [
            [
                'nombre' => 'Taller Mecánico Sevilla',
                'hora_apertura' => '08:00',
                'hora_cierre' => '19:00',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'],
                'telefono_contacto' => 954123456,
                'correo_contacto' => 'info@tallersevilla.es',
                'url_ubicacion' => 'https://maps.google.com/?q=Sevilla',
            ],
            [
                'nombre' => 'Auto Repair Center',
                'hora_apertura' => '09:00',
                'hora_cierre' => '18:00',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
                'telefono_contacto' => 955234567,
                'correo_contacto' => 'contacto@autorepair.es',
                'url_ubicacion' => 'https://maps.google.com/?q=Dos+Hermanas',
            ],
            [
                'nombre' => 'Taller Los Remedios',
                'hora_apertura' => '08:30',
                'hora_cierre' => '20:00',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'],
                'telefono_contacto' => 956345678,
                'correo_contacto' => 'info@losremedios.es',
                'url_ubicacion' => null,
            ],
            [
                'nombre' => 'Mecánica Express',
                'hora_apertura' => '07:30',
                'hora_cierre' => '15:30',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'],
                'telefono_contacto' => 957456789,
                'correo_contacto' => null,
                'url_ubicacion' => 'https://maps.google.com/?q=Alcala+de+Guadaira',
            ],
            [
                'nombre' => 'Taller San Pablo',
                'hora_apertura' => '09:00',
                'hora_cierre' => '14:00',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
                'telefono_contacto' => 958567890,
                'correo_contacto' => 'sanpablo@talleres.es',
                'url_ubicacion' => null,
            ],
            [
                'nombre' => 'Motor Andalucía',
                'hora_apertura' => '08:00',
                'hora_cierre' => '18:30',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'],
                'telefono_contacto' => 959678901,
                'correo_contacto' => 'info@motorandalucia.es',
                'url_ubicacion' => 'https://maps.google.com/?q=Utrera',
            ],
            [
                'nombre' => 'Taller Nervión',
                'hora_apertura' => '08:00',
                'hora_cierre' => '20:00',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
                'telefono_contacto' => 951789012,
                'correo_contacto' => 'nervion@talleres.es',
                'url_ubicacion' => null,
            ],
            [
                'nombre' => 'Automóviles del Sur',
                'hora_apertura' => '09:00',
                'hora_cierre' => '19:00',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'],
                'telefono_contacto' => 952890123,
                'correo_contacto' => 'contacto@automovilesdelsur.es',
                'url_ubicacion' => 'https://maps.google.com/?q=La+Rinconada',
            ],
            [
                'nombre' => 'Taller Triana',
                'hora_apertura' => '08:30',
                'hora_cierre' => '17:30',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'],
                'telefono_contacto' => 953901234,
                'correo_contacto' => null,
                'url_ubicacion' => 'https://maps.google.com/?q=Triana+Sevilla',
            ],
            [
                'nombre' => 'Mecánica Integral Sur',
                'hora_apertura' => '08:00',
                'hora_cierre' => '14:00',
                'dias_abiertos' => ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
                'telefono_contacto' => 954012345,
                'correo_contacto' => 'info@mecanicasur.es',
                'url_ubicacion' => null,
            ],
        ];

        foreach ($talleres as $taller) {
            Taller::create($taller);
        }
    }
}