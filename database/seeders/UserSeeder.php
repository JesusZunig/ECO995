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
                'name' => 'Laura Medina Torres',
                'usuario' => 'Admin',
                'permisos' => 'Todos',
                'email' => 'CentroFlores111@gmail.com',
                'email_verified_at' => now(),
                'password' => '123456789',
                'remember_token' => Str::random(10),
                'created_at' => now()
            ]
        );
    }
}
