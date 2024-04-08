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

        $this->call(ContactoSeeder::class);
        $this->call(DocumentacionSeeder::class);
        $this->call(DomicilioSeeder::class);
        $this->call(EmpleoAnteriorSeeder::class);
        $this->call(EscolaridadSeeder::class);
        $this->call(FuerzasArmadasSeeder::class);
        $this->call(HabilidadesSeeder::class);
        $this->call(IdiomaSeeder::class);
        $this->call(ReferenciasPersonalesSeeder::class);
        $this->call(SaludSeeder::class);
        $this->call(AspiranteSeeder::class);
        $this->call(NivelEstudioSeeder::class);
    }
}
