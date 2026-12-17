<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno as AlumnoModel;
use App\Http\Requests\alumnoRequest;

class Alumno extends Controller
{
    public function vista($id = 0)
    {
        $alumno = AlumnoModel::findOrNew($id);

        $alumnos = AlumnoModel::all();
        return view('vista.frmAlumno', compact('alumno', 'alumnos', 'id'));
    }
    public function guardar(alumnoRequest $request, $id = 0)
    {
        $data = $request->all();

        AlumnoModel::updateOrCreate(['id' => $id], $data);

        if ($id == 0) {
            return redirect()->route('alumno.vista')->with('success', 'Registro guardado correctamente.');
        } else {
            return redirect()->route('alumno.vista')->with('act', 'Registro actualizado correctamente.');
        }
    }

    public function delete($id)
    {
        $alumno = AlumnoModel::findOrFail($id);
        $alumno->delete();

        return redirect()->route('alumno.vista')/* ->with('mensaje', 'Legajo eliminado con éxito') */ ;
    }
}
