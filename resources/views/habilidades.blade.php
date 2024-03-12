@extends('layouts.app')
@section('contenedor')
<form action="{{route('registro.guardar')}}" method="POST" encty>
<div class="card">
    <div class="card-header">
        <h3>Habilidades</h3>
    </div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-12 col-md-4 col-lg-4">
            <label for="funcion_que_domina" class="form-label"> Función que Domina:</label><br>
            <input type="checkbox"> Paquetería de oficina<br>
            <input type="checkbox"> Atención telefónica<br>
            <input type="checkbox"> Clasificación y organización de documentos <br>
            <input type="checkbox"> Redacción de informes y otros documentos <br>
            <input type="checkbox" id="otro" name="otro"> Otros <br>
        </div>
        <div class="col-sm-12 col-md-4 col-lg-4">
            <label for="equipo_que_maneja" class="form-label"> Equipos de Oficina que Maneja:</label><br>
            <input type="checkbox"> Computadora <br>
            <input type="checkbox"> Impresora <br>
            <input type="checkbox"> Teléfono <br>
            <input type="checkbox" id="otro1" name="otro1"> Otros <br>
            <br>
        </div>
        <div class="col-sm-12 col-md-4 col-lg-4">
            <label for="software_que_maneja" class="form-label"> Software que Maneja:</label><br>
            <input type="checkbox" > Microsoft (Word, Excel y Power point)<br>
            <input type="checkbox"> Visual Studio<br>
            <input type="checkbox" id="otro2" name="otro2" > Otros <br>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-4 col-lg-4">
                <input type="hidden">
            </div>
          {{--   <div class="col-sm-12 col-md-4 col-lg-4" id="otroCampo" style="display: none;">
                <label for="campoTexto">Escribe algo:</label>
                <input type="text" id="campoTexto" name="campoTexto">
            </div> --}}
            <div class="col-sm-12 col-md-4 col-lg-4" id="otroCampo1" style="display: none;">
                <label for="campoTexto">¿Cuál Equipo?:</label>
                <input type="text" id="equipo" name="equipo">
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4" id="otroCampo2" style="display: none;">
                <label for="campoTexto">Cuál Software?:</label>
                <input type="text" id="c_software" name="c_software">
            </div>
        </div>
        <br>    
        <div class="row">
            <div class="col-sm-12 col-md-4 col-lg-4">
                <label for="meta_de_vida" class="form-label">¿Otras Funciones?</label>
                <textarea name="meta_de_vida" id="meta_de_vida" cols="60" rows="3"></textarea>
            </div>
        </div>
    </div>
</div>
</div>
</form>
@endsection
@section('scriptPropios')
<script src="{{asset('js/otro.js')}}"></script>
@endsection