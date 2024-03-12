<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CatalogoLocalidades;

class CatalogoLocalidadesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CatalogoLocalidades::truncate();

        $archivoCsv = fopen(base_path("database/data/localidades_nayarit.csv"), "r");

        $primeraLinea = true;

        while (($data = fgetcsv($archivoCsv, 2000, ",")) !== FALSE) {
            if (!$primeraLinea) {
                CatalogoLocalidades::create([
                    'municipio' => $data['0'],
                    'localidad' => $data['1'],
                    'latitud' => $data['2'],
                    'longitud' => $data['3'],
                    'clave_localidad' => $data['4']
                ]);
            }

            $primeraLinea = false;
        }
    }
}
