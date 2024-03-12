<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Colonias;

class ColoniasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Colonias::truncate();

        $archivoCsv = fopen(base_path("database/data/colonias.csv"), "r");

        $primeraLinea = true;

        while (($data = fgetcsv($archivoCsv, 2000, ",")) !== FALSE) {
            if (!$primeraLinea) {
                Colonias::create([
                    'clave_municipio'   => $data['1'],
                    'municipio'         => $data['2'],
                    'tipo_colonia'      => $data['3'],
                    'colonia'           => $data['4'],
                    'localidad'         => $data['5'],
                    'coordenada_x'      => $data['6'],
                    'coordenada_y'      => $data['7']
                ]);
            }

            $primeraLinea = false;
        }
    }
}
