<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NivelEstudioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '1.- SIN INFORMACIÓN',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '2.- PREESCOLAR',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '3.- PRIMARIA',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '4.- SECUNDARIA',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '5.- TECNOLOGO',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '6.- BACHILLERATO GENERAL',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '7.- BACHILLERATO TECNOLOGICO',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '8.- PROFESIONAL TECNICO',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '9.- TECNICO SUPERIOR UNIVERSITARIO',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '10.- LICENCIATURA',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '11.- ESPECIALIZACION',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '12.- MAESTRIA',
            'created_at' => now()
        ]);

        DB::table('nivel_estudios')->insert([
            'NivEstudios' => '13.- DOCTORADO',
            'created_at' => now()
        ]);
    }
}
