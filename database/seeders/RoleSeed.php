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
    public function run()
    {
        //
        $NoExisteRol = Role::create(['name' => 'NoExisteRol']);
        $usuario = Role::create(['name' => 'USUARIO']);
        $dashboard = Permission::create(['name' => 'dashboard']);
        $menu = Permission::create(['name' => 'menu']);

        //asignar los permisos a los roles
        $arrayPermisos = array($dashboard);
        $usuario->syncPermissions($arrayPermisos); // solo puede entrar al escritorio

        //asiganr los roles a los usuarios                
        $captu = User::find(2);
        $captu->assignRole('USUARIO');

        $captu = User::find(1);
        $captu->assignRole('NoExisteRol');
    }
}
