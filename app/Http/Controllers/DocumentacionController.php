<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\documentacionRequest;
use App\Models\documentacion;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\aspirante;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Models\sspcnayPersonals;
use App\Models\sspcnayAspirantes;
use App\Models\sspcnayDocumentacion;
use Illuminate\Support\Facades\File;


class DocumentacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            if (sspcnayAspirantes::where('id', '=', Auth::user()->user)->exists()) { // si existen datos en la base de CIPE
                $Datos = sspcnayAspirantes::where('id', '=', Auth::user()->user)->first();    // Traer el Dato
            } else {
                $Datos = new sspcnayAspirantes();
                $Datos->NomAsp = "";
                $Datos->ApePatAsp = "";
                $Datos->ApeMatAsp = "";
                $Datos->FecNac = "";
                $Datos->SexAsp = "Femenino";
                $Datos->Curp = "";
            }
            return view('documentacion', compact('Datos')); // enviar el formulario de Documentacion
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(documentacionRequest $request)
    {
        try {
            $dif = Carbon::now()->locale('es')->format('YmdHi');
            // obtener el id de CIPE para almacenar nombre de fotos

            if (sspcnayAspirantes::where('id', '=', Auth::user()->user)->exists()) { // obtener el id del aspirante en CIpe
                $DatosASP = sspcnayAspirantes::where('id', '=', Auth::user()->user)->first();    // Traer el Dato
            } else {
                $DatosASP = new sspcnayAspirantes();
                $DatosASP->id = "0";
            }
            //  dd($DatosASP->id);
            if (sspcnayPersonals::where('ideAspi', '=', $DatosASP->id)->exists()) { // Obtener el id de personal en Cipe                                
                $Datos = sspcnayPersonals::where('ideAspi', '=', $DatosASP->id)->first();    // Traer el Dato                
            } else {
                $Datos = new sspcnayPersonals();
                $Datos->id = "00";
                $Datos->NomAsp = "Nombre";
                $Datos->ApePatAsp = "ApellidoPat";
                $Datos->ApeMatAsp = "ApellidoMat";
                $Datos->Curp = "Curp";
            }

            // nombre de aspirante quitando espacios
            $cadena =  $Datos->Nom . "_" . $Datos->ApePat . "_" . $Datos->ApeMat;
            $cadena = trim($cadena); // quitar espacios vacios
            $nombre = str_replace(" ", "_", $cadena);

            // verificar la carpeta del Aspiranbte
            $aspirLocal = aspirante::where('id_usuarios', '=', Auth::user()->id)->first();
            $nombreCarpeta = $aspirLocal->CapAlmPer;
            $ruta = 'File/' . $nombreCarpeta . '/DocumentosPersonales';
            if (!File::isDirectory('File/' . $nombreCarpeta)) { // sino existe la carpeta en la ruta 
                Storage::makeDirectory('File/' . $nombreCarpeta); // crear la carpeta del Aspirante   
            }

            // INE Frontal
            if ($request->img_ine == "") {
                $ineFrente = "SinINEFrontal.jpg";
            } else {
                $archivoaguardar = $request->file('img_ine');
                $extension = $archivoaguardar->getClientOriginalExtension();
                $ineFrente = "INE_FRE_USER_" . $Datos->id . "_ASPI_" . $nombre . "_" . $dif . "." . $extension; //nombre de archivo
                Storage::putFileAs('File/' . $nombreCarpeta . '/DocumentosPersonales', $request->img_ine, $ineFrente);
                Storage::disk('shared')->putFileAs($nombreCarpeta . '/DocumentosPersonales', $request->img_ine,  $ineFrente);
            }

            // INE Reverso
            if ($request->img_ine_rev == "") {
                $ineReverso = "SinIneReverso.jpg";
            } else {
                $archivoaguardar = $request->file('img_ine_rev');
                $extension = $archivoaguardar->getClientOriginalExtension();
                $ineReverso = "INE_REV_USER_" . $Datos->id . "_ASPI_" . $nombre . "_" . $dif . "." . $extension; //nombre de archivo
                Storage::putFileAs('File/' . $nombreCarpeta . '/DocumentosPersonales', $request->img_ine_rev,  $ineReverso);
                Storage::disk('shared')->putFileAs($nombreCarpeta . '/DocumentosPersonales', $request->img_ine_rev,  $ineReverso);
            }

            // CURP
            if ($request->img_curp == "") {
                $curps = "SinCurp.jpg";
            } else {
                $archivoaguardar = $request->file('img_curp');
                $extension = $archivoaguardar->getClientOriginalExtension();
                $curps = "CURP_USER_" . $Datos->id . "_ASPI_" . $nombre . "_" . $dif . "." . $extension; //nombre de archivo
                Storage::putFileAs('File/' . $nombreCarpeta . '/DocumentosPersonales', $request->img_curp,  $curps);
                Storage::disk('shared')->putFileAs($nombreCarpeta . '/DocumentosPersonales', $request->img_curp,  $curps);
            }

            // Cartilla servicio Militar
            if ($request->img_cartilla_militar == "") {
                $csmn = "SinCartillaMilitar.jpg";
            } else {
                $archivoaguardar = $request->file('img_cartilla_militar');
                $extension = $archivoaguardar->getClientOriginalExtension();
                $csmn = "CSM_USER_" . $Datos->id . "_ASPI_" . $nombre . "_" . $dif . "." . $extension; //nombre de archivo
                Storage::putFileAs('File/' . $nombreCarpeta . '/DocumentosPersonales', $request->img_cartilla_militar, $csmn);
                Storage::disk('shared')->putFileAs($nombreCarpeta . '/DocumentosPersonales', $request->img_cartilla_militar,  $csmn);
            }

            $documentacions = new documentacion();
            $documentacions->id_usuarios = Auth::user()->id;
            $documentacions->folio_ine = $request->folio_ine;
            $documentacions->Idciu_ine = $request->Idciu_ine;
            $documentacions->afore = $request->afore;
            $documentacions->curp = $request->curp;
            $documentacions->rfc_sin_homoclave = $request->rfc_sin_homoclave;
            $documentacions->homoclave_rfc = $request->homoclave_rfc;
            $documentacions->seguro_social = $request->seguro_social;
            $documentacions->cartilla_militar = $request->cartilla_militar;
            $documentacions->no_pasaporte = $request->no_pasaporte;
            $documentacions->tiene_licencia = $request->tiene_licencia;
            $documentacions->tipo_licencia = $request->tipo_licencia;
            $documentacions->FecVenLic = $request->FecVenLic;
            $documentacions->extranjero_documento = $request->extranjero_documento;

            $documentacions->img_ine = $ineFrente; // ine frontal
            $documentacions->img_ine_rev = $ineReverso;
            $documentacions->img_curp = $curps;
            $documentacions->img_cartilla_militar = $csmn;

            $documentacions->estatus = "1";
            $documentacions->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $documentacions->save();

            $ideUser = Auth::user()->user;


            $ide = sspcnayPersonals::where('ideAspi', '=', $ideUser)->first();

            // actualizar  registro
            $ide->update([
                'FolINE' => $request->folio_ine,
                'Idciu_ine' => $request->Idciu_ine,
                'CURP' => $request->curp,
                'AFORE' => $request->afore,
                'RFC' => $request->rfc_sin_homoclave,
                'Homoclave' => $request->homoclave_rfc,
                'NSS' => $request->seguro_social,
                'CSMNum' => $request->cartilla_militar,
                'Pasaporte' => $request->no_pasaporte,
                'ExiLic' => $request->tiene_licencia,
                'ClaseLinMan' => $request->tipo_licencia,
                'NoLinMan' => 'NULO',
                'Vigencia' => $request->FecVenLic,
                'DocExt' => $request->extranjero_documento,
            ]);
            // almacenar los documentos  en la tabla de documentos de cipe
            almacenaDocumentos($Datos->id, "INE_FRONTAL", $ineFrente, 'DocumentosPersonales', $ruta);
            almacenaDocumentos($Datos->id, "INE_POSTERIOR", $ineReverso, 'DocumentosPersonales', $ruta);
            almacenaDocumentos($Datos->id, "CURP", $curps, 'DocumentosPersonales', $ruta);
            almacenaDocumentos($Datos->id, "Cartilla Militar", $csmn, 'DocumentosPersonales', $ruta);
            // cambiar rol al usuario para avanzar al siguiente menu
            $id = Auth::user()->id;
            $user = User::find($id);
            $user->removeRole('Documentacion');
            $user->assignRole('Salud y Habitos');
            return redirect()->action('App\Http\Controllers\InicioController@index2');
        } catch (Exception $e) {
            return $e;
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(documentacion $documentacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(documentacion $documentacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, documentacion $documentacion)
    {
        //
    }

    public function destroy(documentacion $documentacion)
    {
        //
    }
}
function almacenaDocumentos($id, $tipo, $nombre, $carpeta, $ruta)
{
    $sspcDocumentos = new sspcnayDocumentacion();
    $sspcDocumentos->id_personal = $id;
    $sspcDocumentos->TipDoc = $tipo;
    $sspcDocumentos->fotoDoc =  $nombre;
    $sspcDocumentos->CarAlmPer = $carpeta;
    $sspcDocumentos->Ruta = $ruta;
    $sspcDocumentos->status = 1;
    $sspcDocumentos->aux = "";
    $sspcDocumentos->save();
}
