<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FuerzasArmadasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('institucion_armadas')->insert([
            [
                'InstitucionArmada' => 'EJERCITO',
                'created_at' => now(),
            ],
            [
                'InstitucionArmada' => 'MARINA',
                'created_at' => now(),
            ],
            [
                'InstitucionArmada' => 'POLICIA FEDERAL',
                'created_at' => now(),
            ],
            [
                'InstitucionArmada' => 'FUERZA AEREA',
                'created_at' => now(),
            ],
            [
                'InstitucionArmada' => 'GUARDIA NACIONAL',
                'created_at' => now(),
            ],
            [
                'InstitucionArmada' => 'POLICIA MUNICIPAL',
                'created_at' => now(),
            ],
            [
                'InstitucionArmada' => 'NO APLICA',
                'created_at' => now(),
            ]

        ]);

        DB::table('grados')->insert([
            [
                'Grado' => 'SOLDADO',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'CABO',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'SARGENTO SEGUNDO',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'SARGENTO PRIMERO',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'SUBTENIENTE',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'TENIENTE',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'CAPITÁN SEGUNDO',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'CAPITÁN PRIMERO',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'MAYOR',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'TENIENTE CORONEL',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'CORONEL',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'GENERAL BRIGADIER',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'GENERAL DE BRIGADA',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'GENERAL DE DIVISIÓN',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'GENERAL SECRETARIO DE LA DEFENSA NACIONAL',
                'Institucion' => 'EJERCITO',
                'created_at' => now()
            ],
            [
                'Grado' => 'MARINO',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'CABO',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'TERCER MAESTRE',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'SEGUNDO MAESTRE',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'GUARDIAMARINA/PRIMER MAESTRE',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'TENIENTE DE CORBETA',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'TENIENTE DE FRAGATA',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'TENIENTE DE NAVÍO',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'CAPITÁN DE CORBETA',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'CAPITÁN DE FRAGATA',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'CAPITÁN DE NAVÍO',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'CONTRAALMIRANTE',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'VICEALMIRANTE',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'ALMIRANTE',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'ALMIRANTE SECRETARIO DE MARINA',
                'Institucion' => 'MARINA',
                'created_at' => now()
            ],
            [
                'Grado' => 'POLICIA',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'POLICIA TERCERO',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'POLICIA SEGUNDO',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'POLICIA PRIMERO',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'SUBOFICIAL',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'OFICIAL',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'SUBINSPECTOR',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'INSPECTOR',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'INSPECTOR EN JEFE',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'INSPECTOR GENERAL',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'COMISARÍO',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'COMISARÍO JEFE',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'COMISARÍO GENERAL',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'COMISIONADO GENERAL',
                'Institucion' => 'POLICIA FEDERAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'SOLDADO',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'CABO',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'SARGENTO SEGUNDO',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'SARGENTO PRIMERO',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'SUBTENIENTE',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'TENIENTE',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'CAPITÁN SEGUNDO',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'CAPITÁN PRIMERO',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'MAYOR',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'TENIENTE CORONEL',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'CORONEL',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'GENERAL DE GRUPO',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'GENERAL DE ALA',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'GENERAL DE DIVISIÓN',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'GENERAL SECRETARIO DE LA DEFENSA NACIONAL',
                'Institucion' => 'FUERZA AEREA',
                'created_at' => now()
            ],
            [
                'Grado' => 'GUARDIA NACIONAL',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'SUBAGENTE',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'AGENTE',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'AGENTE MAYOR',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'SUBOFICIAL',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'OFICIAL',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'SEGUNDO SUBINSPECTOR',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'PRIMER SUBINSPECTOR',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'INSPECTOR',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'INSPECTOR EN JEFE',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'INSPECTOR GENERAL',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'COMISARÍO',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'COMISARÍO EN JEFE',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'COMISARÍO GENERAL',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'COMISIONADO GENERAL',
                'Institucion' => 'GUARDIA NACIONAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'POLICIA',
                'Institucion' => 'POLICIA MUNICIPAL',
                'created_at' => now()
            ],
            [
                'Grado' => 'NO APLICA',
                'Institucion' => 'NO APLICA',
                'created_at' => now()
            ]

        ]);


    }
}
