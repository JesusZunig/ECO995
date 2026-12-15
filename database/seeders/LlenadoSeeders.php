<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Intermedia;
use App\Models\Producto;

class LlenadoSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::insert([
            [
                'name' => 'Refrescos',
            ],
            [
                'name' => 'Frituras',
            ],
            [
                'name' => 'Dulces',
            ],
            [
                'name' => 'Panes',
            ]
        ]);

        Producto::insert([
            [
                'name' => 'Fanta',
                'price' => '20',
                'categorias_id' => '1'
            ],
            [
                'name' => 'Coca cola',
                'price' => '22',
                'categorias_id' => '1'
            ],
            [
                'name' => 'Manzanita',
                'price' => '19',
                'categorias_id' => '1'
            ],
            [
                'name' => 'Pepsi',
                'price' => '18',
                'categorias_id' => '1'
            ],
             [
                'name' => 'Cantarito',
                'price' => '17',
                'categorias_id' => '1'
            ],
            [
                'name' => 'Chetos',
                'price' => '20',
                'categorias_id' => '2'
            ],
            [
                'name' => 'Duritos',
                'price' => '25',
                'categorias_id' => '2'
            ],
            [
                'name' => 'Sabritones',
                'price' => '19',
                'categorias_id' => '2'
            ],
             [
                'name' => 'Takis',
                'price' => '20',
                'categorias_id' => '2'
            ],
            [
                'name' => 'Pringles',
                'price' => '30',
                'categorias_id' => '2'
            ],
            [
                'name' => 'Paleta',
                'price' => '2',
                'categorias_id' => '3'
            ],
            [
                'name' => 'Chicle',
                'price' => '1',
                'categorias_id' => '3'
            ],
             [
                'name' => 'Chocolate',
                'price' => '3',
                'categorias_id' => '3'
            ],
            [
                'name' => 'Kisses',
                'price' => '5',
                'categorias_id' => '3'
            ],
            [
                'name' => 'Mentas',
                'price' => '2',
                'categorias_id' => '3'
            ],
            [
                'name' => 'Concha',
                'price' => '10',
                'categorias_id' => '4'
            ],
             [
                'name' => 'Ojo de buey',
                'price' => '9',
                'categorias_id' => '4'
            ],
            [
                'name' => 'Librito',
                'price' => '10',
                'categorias_id' => '4'
            ],
            [
                'name' => 'Cuernito',
                'price' => '12',
                'categorias_id' => '4'
            ],
            [
                'name' => 'Rosquilla',
                'price' => '8',
                'categorias_id' => '4'
            ]
        ]);

       /*  Intermedia::insert([
            [
                'categorias_id' => '1',
                'product_id' => '1'
            ],
            [
                'categorias_id' => '1',
                'product_id' => '2'
            ],
            [
                'categorias_id' => '1',
                'product_id' => '3'
            ],
            [
                'categorias_id' => '1',
                'product_id' => '4'
            ],
             [
                'categorias_id' => '1',
                'product_id' => '5'
            ],
            [
                'categorias_id' => '2',
                'product_id' => '6'
            ],
            [
                'categorias_id' => '2',
                'product_id' => '7'
            ],
            [
                'categorias_id' => '2',
                'product_id' => '8'
            ],
             [
                'categorias_id' => '2',
                'product_id' => '9'
            ],
            [
                'categorias_id' => '2',
                'product_id' => '10'
            ],
            [
                'categorias_id' => '3',
                'product_id' => '11'
            ],
            [
                'categorias_id' => '3',
                'product_id' => '12'
            ],
             [
                'categorias_id' => '3',
                'product_id' => '13'
            ],
            [
                'categorias_id' => '3',
                'product_id' => '14'
            ],
            [
                'categorias_id' => '3',
                'product_id' => '15'
            ],
            [
                'categorias_id' => '4',
                'product_id' => '16'
            ],
             [
                'categorias_id' => '4',
                'product_id' => '17'
            ],
            [
                'categorias_id' => '4',
                'product_id' => '18'
            ],
            [
                'categorias_id' => '4',
                'product_id' => '19'
            ],
            [
                'categorias_id' => '4',
                'product_id' => '20'
            ]
        ]); */
    }
}
