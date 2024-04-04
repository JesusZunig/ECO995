<?php

namespace App\Http\Controllers;

use App\Models\FuerzasArmadas;
use App\Models\Grado;
use App\Models\InstitucionArmada;
use Illuminate\Http\Request;
use App\Http\Requests\FuerzasArmadasRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Sspcnayfuerzas_armadas;
use App\Models\sspcnayPersonals;
use Exception;

class FuerzasArmadasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $institucion = InstitucionArmada::all();
        return view('fuerzas_armadas', compact('institucion')); // enviar el formulario de fuerzas armadas a las que a pertenecido
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FuerzasArmadasRequest $request)
    {
        try {
            $armadas = new FuerzasArmadas();
            $armadas->id_usuarios = Auth::user()->id;
            $armadas->Institucion = $request->Institucion;
            $armadas->Grado = $request->Grado;
            $armadas->Antig = $request->Antig;
            $armadas->Arm_Serv = $request->Arm_Serv;
            $armadas->motivBaja = $request->motivBaja;
            $armadas->save();

            $idPersonal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();
            $RegistroFueArm = new Sspcnayfuerzas_armadas();
            $RegistroFueArm->id_personal = $idPersonal->id;
            $RegistroFueArm->Institucion = $request->Institucion;
            $RegistroFueArm->Grado = $request->Grado;
            $RegistroFueArm->Antig = $request->Antig;
            $RegistroFueArm->Arm_Serv = $request->Arm_Serv;
            $RegistroFueArm->motivBaja = $request->motivBaja;
            $RegistroFueArm->save();

            $id = Auth::user()->id;
            $user = User::find($id);
            $user->removeRole('Fuerzas Armadas');
            $user->assignRole('FIN');
            $roles = $user->getRoleNames();
            if ($roles != 'NoExisteRol') {
                $user->estatus = 0;
                $user->save();
                return redirect()->route('login');
            }
            //  $user->update(['status' => 0]);
            return redirect()->action('App\Http\Controllers\InicioController@index2');
        } catch (Exception $e) {
            return $e;
        }
    }
    public function index2()
    {
        try {
            $armadas = new FuerzasArmadas();
            $armadas->id_usuarios = Auth::user()->id;
            $armadas->Institucion = "NO APLICA";
            $armadas->Grado = "NO APLICA";
            $armadas->Antig = "0";
            $armadas->Arm_Serv = "NO APLICA";
            $armadas->motivBaja = "NO APLICA";
            $armadas->save();

            $idPersonal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();
            $RegistroFueArm = new Sspcnayfuerzas_armadas();
            $RegistroFueArm->id_personal = $idPersonal->id;
            $RegistroFueArm->Institucion = "NO APLICA";
            $RegistroFueArm->Grado = "NO APLICA";
            $RegistroFueArm->Antig = "0";
            $RegistroFueArm->Arm_Serv = "NO APLICA";
            $RegistroFueArm->motivBaja = "NO APLICA";
            $RegistroFueArm->save();

            $id = Auth::user()->id;
            $user = User::find($id);
            $user->removeRole('Fuerzas Armadas');
            $user->assignRole('FIN');
            return redirect()->action('App\Http\Controllers\InicioController@index2');

            $id = Auth::user()->id;
            $user = User::find($id);
            $user->removeRole('Fuerzas Armadas');
            $user->assignRole('FIN');
            $roles = $user->getRoleNames();
            if ($roles != 'NoExisteRol') {
                $user->estatus = 0;
                $user->save();
                return redirect()->route('login');
            }
            //  $user->update(['status' => 0]);
            return redirect()->action('App\Http\Controllers\InicioController@index2');
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(FuerzasArmadas $fuerzasArmadas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FuerzasArmadas $fuerzasArmadas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FuerzasArmadas $fuerzasArmadas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FuerzasArmadas $fuerzasArmadas)
    {
        //
    }

    public function ver($opcion)
    {
        return Grado::where('Institucion', '=', $opcion)->get();
    }
}
