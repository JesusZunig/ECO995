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
        // creacion de roles 1 por opcion del menu
        $NoExisteRol = Role::create(['name' => 'NoExisteRol']);
        /* $RolSinPrivilegios = Role::create(['name' => 'SinPrivilegios']);
        $RolDatosPersonales = Role::create(['name' => 'Datos Personales']);
        $RolDocumentacion = Role::create(['name' => 'Documentacion']);
        $RolSaludYHabitos = Role::create(['name' => 'Salud y Habitos']);
        $RolDomicilio = Role::create(['name' => 'Domicilio']);
        $RolDomicilioFiscal = Role::create(['name' => 'Domicilio Fiscal']);
        $RolContacto = Role::create(['name' => 'Contacto']);
        $RolFamiliares = Role::create(['name' => 'Familiares']);
        $RolEscolaridad = Role::create(['name' => 'Escolaridad']);
        $RolIdiomas = Role::create(['name' => 'Idiomas']);
        $RolHabitos = Role::create(['name' => 'Habilidades']);
        $RolEmpleosanteriores = Role::create(['name' => 'Empleos Anteriores']);
        $RolReferenciasPersonales = Role::create(['name' => 'Referencias Personales']);
        $RolFuerzasArmadas = Role::create(['name' => 'Fuerzas Armadas']);
        $RolFin = Role::create(['name' => 'FIN']); */



        // creacion de permisos 1 por opcion de menu
        /* $dashboard = Permission::create(['name' => 'dashboard']);
        $Permenu = Permission::create(['name' => 'menu']);
        $PerDatosPersonales = Permission::create(['name' => 'Datos Personales']);
        $PerDocumentacion = Permission::create(['name' => 'Documentacion']);
        $PerSaludyHabitos = Permission::create(['name' => 'Salud y Habitos']);
        $PerDomicilio = Permission::create(['name' => 'Domicilio']);
        $PerDomicilioFiscal = Permission::create(['name' => 'Domicilio Fiscal']);
        $PerContacto = Permission::create(['name' => 'Contacto']);
        $PerFamiliares = Permission::create(['name' => 'Familiares']);
        $PerEscolaridad = Permission::create(['name' => 'Escolaridad']);
        $PerIdioma = Permission::create(['name' => 'Idiomas']);
        $PerHabitos = Permission::create(['name' => 'Habilidades']);
        $PerEmpleosAnteriores = Permission::create(['name' => 'Empleos Anteriores']);
        $PerReferenciasPersonales = Permission::create(['name' => 'Referencias Personales']);
        $PerFuerzasArmadas = Permission::create(['name' => 'Fuerzas Armadas']); */





        //asignar los permisos a los roles
        //$arrayPermisos = array($dashboard);
        //$RolSinPrivilegios->syncPermissions($arrayPermisos); // solo puede entrar al escritorio

        //$arrayPermisos = array($dashboard, $Permenu, $PerDatosPersonales);
        //$RolDatosPersonales->syncPermissions($arrayPermisos); // solo puede entrar al escritorio, menu y la primera opcion = DatosPersonales

        /* $arrayPermisos = array($dashboard, $Permenu, $PerDocumentacion);
        $RolDocumentacion->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerSaludyHabitos);
        $RolSaludYHabitos->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerDomicilio);
        $RolDomicilio->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerDomicilioFiscal);
        $RolDomicilioFiscal->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerContacto);
        $RolContacto->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerFamiliares);
        $RolFamiliares->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerEscolaridad);
        $RolEscolaridad->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerIdioma);
        $RolIdiomas->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerHabitos);
        $RolHabitos->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerEmpleosAnteriores);
        $RolEmpleosanteriores->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerReferenciasPersonales);
        $RolReferenciasPersonales->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard, $Permenu, $PerFuerzasArmadas);
        $RolFuerzasArmadas->syncPermissions($arrayPermisos);

        $arrayPermisos = array($dashboard);
        $RolFin->syncPermissions($arrayPermisos);
 */


        //asiganr los roles a los usuarios                
        /* $captu = User::find(2);
        $captu->assignRole('SinPrivilegios');
*/
        $captu = User::find(1);
        $captu->assignRole('NoExisteRol'); 
    }
}
