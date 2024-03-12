@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('fuerzasarmadas.guardar')}}" method="POST" encty>
    <div class="card">
        <div class="card-header">
            <h3>Fuerzas Armadas</h3>
        </div>
        <div class="card-body">
            <div class="col-sm-12 col-md-4 col-lg-4" id="otroCampo1" style="display: none;">
                <label for="institucion">Institución:</label>
                <input type="text" id="instituciom" name="institucion">
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="nivel_de_estudio" class="form-label">Grado:</label><br>
                <select name="nivel_de_estudio" id="nivel_de_estudio" class="form-select" >
                    <option value="sargento">Sargento Primero(Agente Mayor)</option>
                    <option value="soldado">Soldado</option>  
                    <option value="cabo">Cabo</option>
                    <option value="hermanos">Sagento 2/o</option>
                    <option value="hijos">Subteniente</option>
                    <option value="tios">Teniente</option>
                    <option value="abuelos">Capitán 2/o</option>
                    <option value="sobrinos">Capitán 1/o</option>
                    <option value="bisabuelos">Mayor</option>
                    <option value="otro">Teniente Coronel</option>   
                    <option value="otro">Coronel</option>  
                    <option value="otro">Teniente Coronel</option>                  
                </select><br>
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4" id="otroCampo1" style="display: none;">
                <label for="antiguedad">Antiguedad:</label>
                <input type="text" id="antiguedad" name="antiguedad">
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4" id="otroCampo1" style="display: none;">
                <label for="armas_servicio">Armas/Servicio:</label>
                <input type="text" id="armas_servicios" name="institucion">
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4" id="otroCampo1" style="display: none;">
                <label for="motivo_baja">Motivo de baja:</label>
                <input type="text" id="motivo_baja" name="motivo_baja">
            </div>
        </div>
    </div>
</form>
@endsection