<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Persona;
use App\Models\Domicilio;
use App\Models\Clases;

class PersonaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Persona::insert([
            [
                'nombre' => 'JESUS FERNANDO',
            ],
            [
                'nombre' => 'MARTIN VIDAL',
            ],
            [
                'nombre' => 'MARCO ANTONIO',
            ],
            [
                'nombre' => 'FATIMA FLORES',
            ]
        ]);

        Domicilio::insert([
            [
                'persona_id' => 1,
                'domicilio' => 'JALA'
            ],
            [
                'persona_id' => 2,
                'domicilio' => 'JOMULCO'
            ],
            [
                'persona_id' => 3,
                'domicilio' => 'TEPIC'
            ],
            [
                'persona_id' => 4,
                'domicilio' => 'XALISCO'
            ]
        ]);

        Clases::insert([
            [
                'Materias' => 'CIENCIAS NATURALES',
            ],
            [
                'Materias' => 'MATEMATICAS',
            ],
            [
                'Materias' => 'GEOGRAFIA',
            ]
        ]);
    }
}
