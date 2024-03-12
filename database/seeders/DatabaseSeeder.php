<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\CatalogoLocalidades;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(RoleSeed::class);
        $this->call(CatalogoLocalidadesSeeder::class);
        $this->call(CatalogoSeeder::class);
        $this->call(ColoniasSeeder::class);
   
        // \App\Models\User::factory(10)->create();
     /*    User::factory(10)->create()->each(function($user){
            $user->assingRole('Usuario')
        }); */

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
