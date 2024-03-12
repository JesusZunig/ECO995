<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class RoleSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(){
        //
        $NoExisteRol = Role::create(['name'=>'NoExisteRol']);
        $usuario = Role::create(['name'=>'USUARIO']);
        Permission::create(['name'=>'dashboard'])->syncRoles([$usuario]);
        Permission::create(['name'=>'documentacion'])->syncRoles([$usuario]);
    /*    Permission::create(['name'=>'registro.guardar'])->syncRoles([$usuario,$NoExisteRol]);
        Permission::create(['name'=>'registro.guarda'])->syncRoles([$usuario,$NoExisteRol]); */
        /* Permission::create(['name'=>'habilidades'])->syncRoles([$usuario]); */
        $captu =User::find(1);
        $captu->assignRole('NoExisteRol');

    }
}