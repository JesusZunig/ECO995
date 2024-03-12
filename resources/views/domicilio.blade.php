@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('domicilio.guardar')}}" method="POST" encty>
    @csrf
    <div class="card">
        <div class="card-header">
            <h3>Domicilio</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="Entidad_de_nacimiento" class="form-label">Estado:</label><br>
                    <select name="Entidad_de_nacimiento" id="Entidad_de_nacimiento" class="form-select">
                    </select><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3" id="MuNa">
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3" id="localidad_de_nacimientos">
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3" id="colonia">
            </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="calle" class="form-label">Calle:</label>
                    <input type="text" name="calle" id="calle" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="n_interior" class="form-label">Número Interior # :</label>
                    <input type="text" name="n_interior" id="n_interior" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="n_exterior" class="form-label">Número Exterior # :</label>
                    <input type="text" name="n_exterior" id="n_exterior" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="calle_1" class="form-label">Entre Calle 1:</label>
                    <input type="text" name="calle_1" id="calle_1" class="form-control"  ><br>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="calle_2" class="form-label">Entre Calle 2:</label>
                    <input type="text" name="calle_2" id="calle_2" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="referencias_c" class="form-label">Referencias:</label>
                    <input type="text" name="referencias_c" id="referencias_c" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="coordenadas_x" class="form-label">Longitud (Coordenas X):</label>
                    <input type="text" name="coordenadas_y" id="coordenadas_y" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="coordenadas_y" class="form-label">Longitud (Coordenas Y):</label>
                    <input type="text" name="coordenadas_y" id="coordenadas_y" class="form-control"  ><br>
                </div>
                
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="codigo_postal" class="form-label">Código Postal:</label>
                    <input type="text" name="codigo_postal" id="codigo_postal" class="form-control"  ><br>
                </div>
            </div>
            </div>
            <div class="card-footer">
                {{--  <button type="button" id='btn-apellido' class="mb-2 mr-2 btn btn-info">Registar Apellido</button> --}}
                    <button type="submit" class="mb-2 mr-2 btn btn-success">Guardar Información</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
@section('scriptPropios')
<script src="{{asset('js/domicilio.js')}}"></script>
@endsection