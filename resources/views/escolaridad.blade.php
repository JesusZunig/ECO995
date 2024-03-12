@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('escolaridad.guardar')}}" method="POST" encty>
    @csrf
<div class="card">
    <div class="card-header">
        <h3>Escolaridad</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12 col-md-4 col-lg-4">
                <label for="nivel_de_estudio" class="form-label">Nivel de Estudios</label><br>
                <select name="nivel_de_estudio" id="nivel_de_estudio" class="form-select" >
                    <option value="s/n">Sin Información</option>
                    <option value="Preescolar">Preescolar</option>  
                    <option value="primaria">Primaria</option>
                    <option value="secundaria">Secundaria</option>
                    <option value="tecnologo">Tecnologo</option>
                    <option value="b_genera">Bachillerato General</option>
                    <option value="b_tecnologico">Bachillerato Tecnologico</option>
                    <option value="p_tecnico">Profecional Tecnico</option>
                    <option value="t_superior_uni">Tecnico Superior Universitario</option>
                    <option value="licenciatura">Licenciatura</option>
                    <option value="especializacion">Especialización</option> 
                    <option value="maestria">Maestria</option>
                    <option value="dictorado">Doctorado</option>
                    <option value="otro">Otro</option>                   
                </select><br>
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4">
                <label for="proceso" class="form-label">Proceso:</label><br>
                <select name="proceso" id="proceso" class="form-select" >
                    <option value="concluido">Concluido</option>
                    <option value="no_concluido">No Concluido</option>  
                    <option value="enproceso">En Proceso</option>                    
                </select><br>
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4">
                <label for="nombre_escuela" class="form-label">Nombre de la escuela:</label>
                <input type="text" name="nombre_escuela" id="nombre_escuela" class="form-control"  ><br>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-4 col-lg-4">
                <label for="direccion_escuela" class="form-label">Dirección de la escuela:</label>
                <input type="text" name="direccion_escuela" id="direccion_escuela" class="form-control"  ><br>
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4">
                <label for="fecha_inicio_escuela" class="form-label">Fecha de Inicio:</label>
                <input type="date" name="fecha_inicio_escuela" id="fecha_inicio_escuela" class="form-control"  ><br>
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4" id="fecha_terminacion">
                <label for="fecha_terminacion" class="form-label">Fecha de termino:</label>
                <input type="date" name="fecha_terminacion" id="fecha_terminacion" class="form-control">
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-4 col-lg-4">
                <label for="titulo" class="form-label">Titulo:</label>
                <input type="text" name="titulo" id="titulo" class="form-control"  ><br>
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4">
                <label for="documento_recibido" class="form-label">Documento Recibido:</label>
                <input type="text" name="documento_recibido" id="documento_recibido" class="form-control"  ><br>
            </div>
        </div>
    </div>
    <div class="card-footer">
            <button type="submit" class="mb-2 mr-2 btn btn-success">Guardar Información</button>
        </div>
</div>
</form>
@endsection
@section('scriptPropios')
<script src="{{asset('js/escolaridad.js')}}"></script>
@endsection