@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('registro.guardar')}}" method="POST" encty>
    @csrf
    <div class="card">
        <div class="card-header">
            <h3>Información Personal</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <label for="name" class="form-label">Nombres:</label><br>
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
                <div class="col-sm-12 col-md-3 col-lg-3" id='div-apellido' >
                    <label for="apellido_materno" class="form-label">Apellido Materno:</label><br>
                    <input type="text" name="apellido_materno" id="apellido_materno"  value="{{old('apellido_materno')}}" class="form-control @error('apellido_materno') is-invalid @enderror" ><br>
                    @error('apellido_materno')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                
            </div>  
            <div class="row">
                    <div class="col-sm-12 col-md-3 col-lg-3" id='div-apellido' >
                        <label for="fecha_de_nacimiento" class="form-label">Fecha de Nacimiento:</label><br>
                        <input type="date" name="fecha_de_nacimiento" id="fecha_de_nacimiento"  value="{{old('date')}}" class="form-control @error('date') is-invalid @enderror" ><br>
                        @error('date')
                            <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>

               {{--  <div class="col-sm-12 col-md-6 col-lg-6">
                    <label for="password" class="form-label">Password:</label><br>
                    <input name="password" type="password" id="password" class="form-control"  value="{{old('password')}}" class="@error('password') is-invalid @enderror" ><br>
                    @error('password')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div> --}}
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="estado_de_nacimiento" class="form-label">Entidad de Nacimiento:</label><br>
                    <select name="estado_de_nacimiento" id="estado_de_nacimiento" class="form-select">
                    </select><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3" id="MuNa">
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3" id="localidad_de_nacimientos">
                </div>
    
            </div>
            <div class="row">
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

                {{--  <div class="col-sm-12 col-md-6 col-lg-6">
                    <select name="escuela" id="sel-escuela"> 
                    </select>
                </div> --}}
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="tipo_de_sangre" class="form-label">Tipo de sangre:</label>
                    <select class="form-select" name="tipo_de_sangre" id="tipo_de_sangre">
                        <option value="A+" {{-- {{ $id->TipSan == 'A+' ? 'selected' : '' }} --}}>A+</option>
                        <option value="A-" {{-- {{ $id->TipSan == 'A-' ? 'selected' : '' }} --}}>A-</option>
                        <option value="B+"{{--  {{ $id->TipSan == 'B+' ? 'selected' : '' }} --}}>B+</option>
                        <option value="B-" {{-- {{ $id->TipSan == 'B-' ? 'selected' : '' }} --}}>B-</option>
                        <option value="AB+" {{-- {{ $id->TipSan == 'AB+' ? 'selected' : '' }} --}}>AB+</option>
                        <option value="AB-" {{-- {{ $id->TipSan == 'AB-' ? 'selected' : '' }} --}}>AB-</option>
                        <option value="O+" {{-- {{ $id->TipSan == 'O+' ? 'selected' : '' }} --}}>O+</option>
                        <option value="O-"{{--  {{ $id->TipSan == 'O-' ? 'selected' : '' }} --}}>O-</option>
                    </select>
                </div>

                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="vive_estado" class="form-label">Vive con:</label>
                    <select class="form-select" name="vive_estado" id="vive_estado">
                        <option value="SUS PADRES"{{--  {{ $id->ViveCon == 'SUS PADRES' ? 'selected' : '' }} --}}>Sus
                            Padres
                        </option>
                        <option value="SU FAMILIA"{{--  {{ $id->ViveCon == 'SU FAMILIA' ? 'selected' : '' }} --}}>Su
                            Familia
                        </option>
                        <option value="PARIENTES" {{-- {{ $id->ViveCon == 'PARIENTES' ? 'selected' : '' }} --}}>
                            Parientes
                        </option>
                        <option value="SOLO" {{-- {{ $id->ViveCon == 'SOLO' ? 'selected' : '' }} --}}>Solo</option>
                        <option value="OTROS" {{-- {{ $id->ViveCon == 'OTROS' ? 'selected' : '' }} --}}>Otros</option>
                    </select>
                </div>

                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="estado_civil" class="form-label">Estado civil:</label>
                    <select class="form-select" name="estado_civil" id="estado_civil">
                        <option value="SIN INFORMACIÓN" {{-- {{ $id->EstCiv == 'EstCiv' ? 'selected' : '' }} --}}>
                            Sin
                            Información</option>
                        <option value="SOLTERO(A)" {{-- {{ $id->EstCiv == 'SOLTERO(A)' ? 'selected' : '' }} --}}>
                            Soltero(a)
                        </option>
                        <option value="CASADO(A)" {{-- {{ $id->EstCiv == 'CASADO(A)' ? 'selected' : '' }} --}}>Casado(a)
                        </option>
                        <option value="DIVORCIADO(A)" {{-- {{ $id->EstCiv == 'DIVORCIADO(A)' ? 'selected' : '' }} --}}>
                            Divorciado(a)</option>
                        <option value="SEPARADO(A) O EN PROCESO JUDICIAL"
                           {{--  {{ $id->EstCiv == 'SEPARADO(A) O EN PROCESO JUDICIAL' ? 'selected' : '' }} --}}>
                            Ssparado(a)
                            o en Proceso
                            Judicial
                        </option>
                        <option value="VIUDO(A)" {{-- {{ $id->EstCiv == 'VIUDO(A)' ? 'selected' : '' }} --}}>Viudo(a)
                        </option>
                        <option value="CONCUBINATO O UNIÓN LIBRE"
                           {{--  {{ $id->EstCiv == 'CONCUBINATO O UNIÓN LIBRE' ? 'selected' : '' }} --}}>Concubinato o
                            Unión
                            Libre</option>
                        <option value="Otro" {{-- {{ $id->EstCiv == 'Otro' ? 'selected' : '' }} --}}>Otro</option>
                    </select>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="indigena" class="form-label">Grupo Indigena:</label>
                    <select class="form-select" name="indigena" id="indigena">
                        <option value="SUS PADRES"{{--  {{ $id->ViveCon == 'SUS PADRES' ? 'selected' : '' }} --}}>No Aplica
                        </option>
                        <option value="Coras"{{--  {{ $id->ViveCon == 'SU FAMILIA' ? 'selected' : '' }} --}}>Coras
                        </option>
                        <option value="Huichol"{{--  {{ $id->ViveCon == 'SU FAMILIA' ? 'selected' : '' }} --}}>Huichol
                        </option>
                        <option value="Tepehuanos" {{-- {{ $id->ViveCon == 'PARIENTES' ? 'selected' : '' }} --}}>
                           Tepehuanos
                        </option>
                        <option value="SOLO" {{-- {{ $id->ViveCon == 'SOLO' ? 'selected' : '' }} --}}>Mexicaneros</option>
                        <option value="OTROS" {{-- {{ $id->ViveCon == 'OTROS' ? 'selected' : '' }} --}}>Otros</option>
                    </select>
                </div>

            </div>
            <div class="row">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <label for="img_usuario" class="form-label">Foto:</label><br>
                    <input name ="img_usuario" type="file" class="form-control">
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <button type="submit" class="mb-3 btn btn-success mr-2">Guardar Información</button>
            <button type="submit" class="mb-3 btn btn-success">Editar Información</button>
            <div class="divider"></div>
            <button type="submit" class="mb-3 btn btn-danger ml-auto">Eliminar</button>
        </div>
        
        
        
</form>
@endsection
@section('scriptPropios')
<script src="{{asset('js/select.js')}}"></script>
@endsection