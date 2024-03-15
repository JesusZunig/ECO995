<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create(
            [
                'user' => '1',
                'name' => 'DESARROLLO',
                'email' => 'cibernetica@sspcnay.gob.mx',
                'apellido_paterno' => 'POLICIA',
                'apellido_materno' => 'CIBERNETICA',
                'sexo' => 'MASCULINO',
                'email_verified_at' => now(),
                'password' => '$2y$12$KDx8RFXM2oM6ddz5KDsp8ui.DmaYCGU8jhKV7uq.LgQlk1kMfUgP6',
                'remember_token' => Str::random(10),
                'created_at' => now()
            ]
        );
        User::create(
            [
                'user' => '2',
                'name' => 'USUARIO',
                'email' => 'USUARIO@sspcnay.gob.mx',
                'apellido_paterno' => 'POLICIA',
                'apellido_materno' => 'CIBERNETICA',
                'sexo' => 'MASCULINO',
                'email_verified_at' => now(),
                'password' => '$2y$12$KDx8RFXM2oM6ddz5KDsp8ui.DmaYCGU8jhKV7uq.LgQlk1kMfUgP6',
                'remember_token' => Str::random(10),
                'created_at' => now()
            ]
        );
    }
}
