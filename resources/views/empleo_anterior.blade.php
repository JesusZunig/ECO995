@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('empleo_anterior.guardar')}}" method="POST" encty>
    <div class="card">
    <div class="card-header">
        <h3>EMPLEO ANTERIOR O ACTUAL</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="fecha_inicio" class="form-label">Fecha de Inicio:</label>
                <input type="date" name="fecha_inicio_escuela" id="fecha_inicio_escuela" class="form-control"  ><br>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3" id="fecha_terminacion">
                <label for="fecha_terminacion" class="form-label">Fecha de termino:</label>
                <input type="date" name="fecha_terminacion" id="fecha_terminacion" class="form-control">
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4">
                <label for="nombre_compania" class="form-label">Nombre de la Compañia:</label>
                <input type="text" name="nombre_compania" id="nombre_compania" class="form-control"  ><br>
            </div>
            <div class="col-sm-12 col-md-2 col-lg-2" id="fecha_terminacion">
                <label for="tel_compania" class="form-label">Número tel de la compañia:</label>
                <input type="text" name="tel_compania" id="tel_compania" class="form-control">
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-3 col-lg-3" id="fecha_terminacion">
                <label for="d_compania" class="form-label">Dirección de la compañia:</label>
                <input type="text" name="d_compania" id="d_compania" class="form-control">
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3" id="fecha_terminacion">
                <label for="puesto" class="form-label">Puesto Desempeñado:</label>
                <input type="text" name="puesto_" id="puesto_" class="form-control">
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3" id="fecha_terminacion">
                <label for="sueldo_inicial" class="form-label">Sueldo Inicial:</label>
                <input type="text" name="sueldo_inicial" id="sueldo_inicial" class="form-control">
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3" id="fecha_terminacion">
                <label for="sueldo_final" class="form-label">Sueldo Final:</label>
                <input type="text" name="sueldo_final" id="sueldo_final" class="form-control">
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-3 col-lg-3" id="fecha_terminacion">
                <label for="separacion" class="form-label">Motivo de Separación:</label>
                <input type="text" name="separacion" id="separacion" class="form-control">
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3" id="fecha_terminacion">
                <label for="n_jefe" class="form-label">Nombre del Jefe (Anterior):</label>
                <input type="text" name="n_jefe" id="n_jefe" class="form-control">
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3" id="fecha_terminacion">
                <label for="puesto_jefe" class="form-label">Puesto del jefe:</label>
                <input type="text" name="puesto_jefe" id="puesto_jefe" class="form-control">
            </div>
        </div>
    </div>
    <div class="card-footer">
        {{--  <button type="button" id='btn-apellido' class="mb-2 mr-2 btn btn-info">Registar Apellido</button> --}}
            <button type="submit" class="mb-2 mr-2 btn btn-success">Guardar</button>
        </div>
    </div>
</form>
@endsection