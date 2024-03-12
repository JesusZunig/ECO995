<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class CatalogoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            ['estado' => 'AGUASCALIENTES'],
            ['estado' => 'BAJA CALIFORNIA'],
            ['estado' => 'BAJA CALIFORNIA SUR'],
            ['estado' => 'CAMPECHE'],
            ['estado' => 'CHIAPAS'],
            ['estado' => 'CHIHUAHUA'],
            ['estado' => 'COAHUILA'],
            ['estado' => 'COLIMA'],
            ['estado' => 'CIUDAD DE MÉXICO'],
            ['estado' => 'DURANGO'],
            ['estado' => 'GUANAJUATO'],
            ['estado' => 'GUERRERO'],
            ['estado' => 'HIDALGO'],
            ['estado' => 'JALISCO'],
            ['estado' => 'ESTADO DE MÉXICO'],
            ['estado' => 'MICHOACÁN'],
            ['estado' => 'MORELOS'],
            ['estado' => 'NAYARIT'],
            ['estado' => 'NUEVO LEÓN'],
            ['estado' => 'OAXACA'],
            ['estado' => 'PUEBLA'],
            ['estado' => 'QUERÉTARO'],
            ['estado' => 'QUINTANA ROO'],
            ['estado' => 'SAN LUIS POTOSÍ'],
            ['estado' => 'SINALOA'],
            ['estado' => 'SONORA'],
            ['estado' => 'TABASCO'],
            ['estado' => 'TAMAULIPAS'],
            ['estado' => 'TLAXCALA'],
            ['estado' => 'VERACRUZ'],
            ['estado' => 'YUCATÁN'],
            ['estado' => 'ZACATECAS'],
            ['estado' => 'CHIHUAHUA']
        ];
        DB::table('CatalogoEstados')->insert($estados);


        $municipios = [
            ['municipio' => 'ACAPONETA'],
            ['municipio' => 'AHUACATLÁN'],
            ['municipio' => 'AMATLÁN DE CAÑAS'],
            ['municipio' => 'COMPOSTELA'],
            ['municipio' => 'HUAJICORI'],
            ['municipio' => 'IXTLÁN DEL RÍO'],
            ['municipio' => 'JALA'],
            ['municipio' => 'XALISCO'],
            ['municipio' => 'DEL NAYAR'],
            ['municipio' => 'ROSAMORADA'],
            ['municipio' => 'RUÍZ'],
            ['municipio' => 'SAN BLAS'],
            ['municipio' => 'SAN PEDRO LAGUNILLAS'],
            ['municipio' => 'SANTA MARÍA DEL ORO'],
            ['municipio' => 'SANTIAGO IXCUINTLA'],
            ['municipio' => 'TECUALA'],
            ['municipio' => 'TEPIC'],
            ['municipio' => 'TUXPAN'],
            ['municipio' => 'LA YESCA'],
            ['municipio' => 'BAHÍA DE BANDERAS'],
        ];
        DB::table('CatalogoMunicipios')->insert($municipios);

        
    }
}
