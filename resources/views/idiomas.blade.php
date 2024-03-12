@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('idioma.guardar')}}" method="POST" encty>
    @csrf
    <div class="card">
        <div class="card-header">
            <h3>Idiomas</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-2 col-lg-2">
                    <label for="estado_idioma_maneja" class="form-label">Habla un idioma:</label><br>
                    <select name="estado_idioma_maneja" id="estado_idioma_maneja" class="form-select" >
                        <option value="si" >Si</option>
                        <option value="no" >No</option>
                    </select><br>
                </div>
                
                <div class="col-sm-12 col-md-4 col-lg-4">
                    <label for="estado_idioma" class="form-label">Idomas que domina:</label><br>
                    <select name="estado_idioma" id="estado_idioma" class="form-select" >
                        <option value="Ingles" >Inglés</option>
                        <option value="Aleman" >Alemán</option>
                        <option value="Chino" >Chino</option>
                        <option value="Frances" >Francés</option>
                        <option value="Italiano" >Italiano</option>
                        <option value="Portugues" >Portugués</option>
                        <option value="Otro" >Otro</option>
                    </select><br>
                </div>
                <div class="col-sm-12 col-md-2 col-lg-2">
                    <label for="nivel_idioma_h" class="form-label">Nivel Hablado:</label><br>
                    <input type="number" name="nivel_idioma" id="nivel_idioma" class="form-control">
                </div>
                <div class="col-sm-12 col-md-2 col-lg-2">
                    <label for="nivel_idioma_e" class="form-label">Nivel Escrito:</label><br>
                    <input type="number" name="nivel_idioma_e" id="nivel_idioma_e" class="form-control">
                </div>
                <div class="col-sm-12 col-md-2 col-lg-2">
                    <label for="nivel_idioma_l" class="form-label">Nivel Leido:</label><br>
                    <input type="number" name="nivel_idioma_l" id="nivel_idioma_l" class="form-control">
                </div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="certificacion" class="form-label">¿Cuantas con alguna cetificación??</label><br>
                <select name="certificacion" id="certificacion" class="form-select" >
                    <option value="si">Si</option>
                    <option value="no">No</option>                      
                </select><br>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="certificacion_tipo" class="form-label">Cuál?</label><br>
                <input type="text" name="certificacion_tipo" id="certificacion_tipo" class="form-control">
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="fecha_certificacion" class="form-label">Día, Mes y Año de Certificación</label>
                <input type="text" name="anos_certificacion" id="anos_certificacion" class="form-control"  ><br>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="anos_certificacion" class="form-label">Años que dura la Certificación:</label><br>
                <select name="anos_certificacion" id="anos_certificacion" class="form-select" >
                    <option value="" >2 años</option>
                    <option value="" >5 años</option>
                    <option value="" >10 años o más</option>
                    <option value="" >Otro</option>
                </select><br>
            </div>
        </div>
        <div class="card-footer">
        {{--  <button type="button" id='btn-apellido' class="mb-2 mr-2 btn btn-info">Registar Apellido</button> --}}
            <button type="submit" class="mb-2 mr-2 btn btn-success">Guardar</button>
        </div>
    </div>
</form>
@endsection
