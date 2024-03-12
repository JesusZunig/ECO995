@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('registro.guardar')}}" method="POST" encty>
    @csrf
<div class="card">
    <div class="card-header">
        <h3>Datos Familiares</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="nivel_de_estudio" class="form-label">Parentesco</label><br>
                <select name="nivel_de_estudio" id="nivel_de_estudio" class="form-select" >
                    <option value="padre">Padre</option>
                    <option value="madre">Madre</option>  
                    <option value="esposos">Esposa(o)</option>
                    <option value="hermanos">Hermano(a)</option>
                    <option value="hijos">Hijo(a)</option>
                    <option value="tios">Tío(a)</option>
                    <option value="abuelos">Abuela(o)</option>
                    <option value="sobrinos">Sobrino(a)</option>
                    <option value="bisabuelos">Bisabuelo(a)</option>
                    <option value="otro">Otro</option>                   
                </select><br>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="depende" class="form-label">Depende de Usted:</label><br>
                <select name="depende" id="depende" class="form-select" >
                    <option value="concluido">Si</option>
                    <option value="no_concluido">No</option>                     
                </select><br>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="depende" class="form-label">Estado:</label><br>
                <select name="depende" id="depende" class="form-select" >
                    <option value="concluido">Vive</option>
                    <option value="no_concluido">Afinado</option>                     
                </select><br>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="depende" class="form-label">Sexo:</label><br>
                <select name="depende" id="depende" class="form-select" >
                    <option value="mujer">Femenino</option>
                    <option value="hombre">Masculino</option> 
                    <option value="hombre">Otro</option>                    
                </select><br>
            </div>
    


            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="lastname" class="form-label">Nombres:</label><br>
                <input type="text" name="name" id="name" class="form-control" value="{{old('name')}}" class="@error('name') is-invalid @enderror" ><br>
                @error('name')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>  
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="name" class="form-label">Apellido Paterno:</label><br>
                <input type="text" name="lastname_p" id="lastname_p" class="form-control" value="{{old('name')}}" class="@error('name') is-invalid @enderror" ><br>
                @error('name')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror

            </div>
            <div class="col-sm-12 col-md-3 col-lg-3" id='div-apellido' >
                <label for="lastname" class="form-label">Apellido Materno:</label><br>
                <input type="text" name="lastname_m" id="lastname" class="form-control" value="{{old('name')}}" class="@error('name') is-invalid @enderror" ><br>
                @error('name')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3" id='div-apellido' >
                <label for="date_born" class="form-label">Fecha de Nacimiento:</label><br>
                <input type="date" name="date_born" id="date_born" class="form-control" ><br>
            </div>
        

            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="ocupacion_familiar" class="form-label">Ocupación:</label><br>
                <textarea name="ocupacion_familiar" id="ocupacion_familiar" cols="40" rows="3"  class="form-control"></textarea>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="antecedentes_penales" class="form-label">Antecedentes penales:</label><br>
                <textarea name="antecedentes_penales" id="antecedentes_penales" cols="40" rows="3"  class="form-control"></textarea>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="motivo" class="form-label">Motivo:</label><br>
                <textarea name="motivo" id="motivo" cols="40" rows="3"  class="form-control"></textarea>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="anexo" class="form-label">Anexo:</label><br>
                <textarea name="anexo" id="anexo" cols="40" rows="3" class="form-control"></textarea>
            </div>
        
    </div>
    <div class="card-header">
        <h3>Domicilio Familiar</h3>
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
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="calle_2" class="form-label">Entre Calle 2:</label>
                <input type="text" name="calle_2" id="calle_2" class="form-control"  ><br>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="calle_2" class="form-label">Referencias:</label>
                <input type="text" name="calle_2" id="calle_2" class="form-control"  ><br>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="coordenadas_x" class="form-label">Longitud (Coordenas X):</label>
                <input type="text" name="coordenadas_y" id="coordenadas_y" class="form-control"  ><br>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="coordenadas_y" class="form-label">Longitud (Coordenas Y):</label>
                <input type="text" name="coordenadas_y" id="coordenadas_y" class="form-control"  ><br>
            </div>
            
            <div class="col-sm-12 col-md-3 col-lg-3">
                <label for="codigo_postal" class="form-label">Código Postal:</label>
                <input type="text" name="codigo_postal" id="codigo_postal" class="form-control"  ><br>
            </div>
        </div>
        </div>
        <div class="card-header">
            <h3>Contacto Familiar</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="celular" class="form-label">Teléfono Celular:</label>
                    <input type="text" name="celular" id="celular" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="t_casa" class="form-label">Teléfono de Casa:</label>
                    <input type="text" name="t_casa" id="t_casa" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="t_alterno" class="form-label">Teléfono alterno:</label>
                    <input type="text" name="t_alterno" id="t_alterno" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="email" class="form-label">Correo Eléctronico:</label>
                    <input type="email" name="email" id="email" class="form-control"  ><br>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="facebook" class="form-label">Facebook:</label>
                    <input type="text" name="facebook" id="facebook" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="calle_2" class="form-label">Instagram:</label>
                    <input type="text" name="calle_2" id="instagram" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="twitter" class="form-label">Twitter:</label>
                    <input type="text" name="twitter" id="twitter" class="form-control"  ><br>
                </div>
                
            </div>
            </div>
            <div class="card-footer">
                {{--  <button type="button" id='btn-apellido' class="mb-2 mr-2 btn btn-info">Registar Apellido</button> --}}
                    <button type="submit" class="mb-2 mr-2 btn btn-success">Guardar</button>
                </div>
            </div>
        </div>
</div>
</form>
@endsection
@section('scriptPropios')
<script src="{{asset('js/domicilio.js')}}"></script>
@endsection