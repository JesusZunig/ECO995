@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section ('contenedor') 
    <div class="card">
        <form action="{{route('datosPersonales.store')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-header">
                <h3>Información Personal</h3>
            </div>
            <div class="card-body">
            
                    <div class="row">
                        <div class="col-sm-12 col-md-8 col-lg-9">
                            <div class="row">
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <label for="name" class="form-label">Nombres:<span class="red">***</span></label><br>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{old('name')}}" ><br>
                                    @error('name')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>  
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="apellido_paterno" class="form-label">Apellido Paterno:</label><br>
                                    <input type="text" name="apellido_paterno" id="apellido_paterno"  value="{{old('apellido_paterno')}}" class="form-control @error('apellido_paterno') is-invalid @enderror" ><br>
                                    @error('apellido_paterno')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                    
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="apellido_materno" class="form-label">Apellido Materno:</label><br>
                                    <input type="text" name="apellido_materno" id="apellido_materno"  value="{{old('apellido_materno')}}" class="form-control @error('apellido_materno') is-invalid @enderror" ><br>
                                    @error('apellido_materno')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3" id='div-apellido' >
                                    <label for="fecha_de_nacimiento" class="form-label">Fecha de Nacimiento:<span class="red">***</span></label><br>
                                    <input type="date" name="fecha_de_nacimiento" id="fecha_de_nacimiento"  value="{{old('date')}}" class="form-control @error('date') is-invalid @enderror" ><br>
                                    @error('date')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="estado_de_nacimiento" class="form-label">Entidad de Nacimiento:</label><br>
                                    <select name="estado_de_nacimiento" id="estado_de_nacimiento" class="form-select">
                                    </select><br>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3" id="MuNa">
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3" id="localidad_de_nacimientos">
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="nacionalidad" class="form-label">Nacionalidad:</label><br>
                                    <select name="nacionalidad" id="nacionalidad" class="form-select" >
                                        <option value="Mexicana" {{-- {{ $id->tipo_de_sexo == 'Masculino' ? 'selected' : '' }} --}}>Mexicana</option>
                                        <option value="Estaunidense" {{-- {{ $id->tipo_de_sexo == 'Masculino' ? 'selected' : '' }} --}}>Estaunidense</option>
                                        <option value="Otra" {{-- {{ $id->tipo_de_sexo == 'Masculino' ? 'selected' : '' }} --}}>Otra</option>
                                    </select><br>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="sexo" class="form-label">Sexo:</label><br>
                                    <select name="sexo" id="sexo" class="form-select" >
                                        <option value="Maculino" {{-- {{ $id->tipo_de_sexo == 'Masculino' ? 'selected' : '' }} --}}>Masculino</option>
                                        <option value="Femenino"{{--  {{ $id->tipo_de_sexo == 'Femenino' ? 'selected' : '' }} --}}>Femenino</option>
                                        <option value="OTROS" {{-- {{ $id->tipo_de_sexo == 'Otro' ? 'selected' : '' }} --}}>Otro</option>
                                    </select><br>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="peso" class="form-label">Peso(kg):</label><br>
                                    <input type="number" name="peso" id="peso"  value="{{old('peso')}}" class="form-control @error('peso') is-invalid @enderror" ><br>
                                    @error('peso')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="estatura" class="form-label">Estatura:</label><br>
                                    <input type="text" name="estatura" id="estatura"  value="{{old('estatura')}}" class="form-control @error('estatura') is-invalid @enderror" ><br>
                                    @error('name')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="tipo_de_sangre" class="form-label">Tipo de sangre:</label>
                                    <select class="form-select" name="tipo_de_sangre" id="tipo_de_sangre">
                                        <option value="0">Seleccione</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="vive_estado" class="form-label">Vive con:</label>
                                    <select class="form-select" name="vive_estado" id="vive_estado">
                                        <option value="0">Seleccione</option>
                                        <option value="SUS PADRES">Sus Padres</option>
                                        <option value="SU FAMILIA">Su Familia</option>
                                        <option value="PARIENTES">Parientes</option>
                                        <option value="SOLO">Solo</option>
                                        <option value="OTROS">Otros</option>
                                    </select>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="estado_civil" class="form-label">Estado civil:</label>
                                    <select class="form-select" name="estado_civil" id="estado_civil">
                                        <option value="0">Sin Información</option>
                                        <option value="SOLTERO(A)">Soltero(a)</option>
                                        <option value="CASADO(A)">Casado(a)</option>
                                        <option value="DIVORCIADO(A)">Divorciado(a)</option>
                                        <option value="SEPARADO(A) O EN PROCESO JUDICIAL">Separado(a) o en Proceso Judicial</option>
                                        <option value="VIUDO(A)">Viudo(a)</option>
                                        <option value="CONCUBINATO O UNIÓN LIBRE">Concubinato o Unión Libre</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="indigena" class="form-label">Grupo Indigena:</label>
                                    <select class="form-select" name="indigena" id="indigena">
                                        <option value="0">Seleccione</option>
                                        <option value="No Aplica">No Aplica</option>
                                        <option value="Coras">Coras</option>
                                        <option value="Huichol">Huichol</option>
                                        <option value="Tepehuanos">Tepehuanos</option>                        
                                        <option value="OTROS">Otros</option>
                                    </select>
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-6">
                                    <label for="img_usuario" class="form-label">Foto:</label><br>
                                    <input id="img_usuario" name ="img_usuario" type="file" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-4 col-lg-3">
                            <div class="card" style="width: 18rem;">
                                <img src="{{asset('imagenes/SinUser.png')}}" class="card-img-top" alt="Sin Imagen" id="fotAct">
                                <div class="card-body">
                                <p class="card-text" id="labeltexto"></p>
                                </div>
                            </div>
                        </div>
                    
                    </div>                                                    
            </div>
            <div class="card-footer d-flex bd-highlight">                                    
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <button type="submit" class="mb-2 mr-2 btn btn-success">Almacenar Informacion</button>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-6 text-end">
                    <a href="{{ route('dashboard.index2') }}" class="btn btn-outline-danger" id="salirT">Cancelar y Salir</a>
                </div>                           
        </div>
        </form>
    </div>
@endsection
@section('scriptPropios')
<script src="{{asset('js/select.js')}}"></script>
<script src="{{asset('js/imagen.js')}}"></script>
@endsection