<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno as AlumnoModel;

class Alumno extends Controller
{
    public function vista($id = 0)
    {
        $alumno = AlumnoModel::findOrNew($id);
        $alumnos = AlumnoModel::all();
        return view('vista.frmAlumno', compact('alumno', 'alumnos', 'id'));
    }
    public function guardar(Request $request, $id = 0)
    {
        $data = $request->all();

        AlumnoModel::updateOrCreate(['id' => $id], $data);

        return redirect()->route('alumno.vista', $id)/* ->with('mensaje', 'Legajo guardado con éxito') */ ;
    }
}
