@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2.css') }}">
@endsection

@section('contenedor')
    <div class="card">
        <form action="{{ route('datosPersonales.store') }}" method="POST" enctype="multipart/form-data">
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
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $Datos->NomAsp) }}" onchange="acento(this,'name')"
                                    oninput="mayusculas(this);" placeholder="SOLO Nombres">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="apellido_paterno" class="form-label">Apellido Paterno:</label><br>
                                <input type="text" name="apellido_paterno" id="apellido_paterno"
                                    value="{{ old('apellido_paterno', $Datos->ApePatAsp) }}"
                                    class="form-control @error('apellido_paterno') is-invalid @enderror"
                                    onchange="acento(this,'apellido_paterno')" oninput="mayusculas(this);">
                                @error('apellido_paterno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="apellido_materno" class="form-label">Apellido Materno:</label><br>
                                <input type="text" name="apellido_materno" id="apellido_materno"
                                    value="{{ old('apellido_materno', $Datos->ApeMatAsp) }}"
                                    class="form-control @error('apellido_materno') is-invalid @enderror"
                                    onchange="acento(this,'apellido_materno')" oninput="mayusculas(this);">
                                @error('apellido_materno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3" id='div-apellido'>
                                <label for="fecha_de_nacimiento" class="form-label">Fecha de Nacimiento:<span
                                        class="red">***</span></label><br>
                                <input type="date" name="fecha_de_nacimiento" id="fecha_de_nacimiento"
                                    value="{{ old('fecha_de_nacimiento', $Datos->FecNac) }}"
                                    class="form-control @error('fecha_de_nacimiento') is-invalid @enderror">
                                @error('fecha_de_nacimiento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="estado_de_nacimiento" class="form-label">Entidad de Nacimiento:<span
                                        class="red">***</span></label><br>
                                <select name="estado_de_nacimiento" id="estado_de_nacimiento"
                                    value="{{ old('estado_de_nacimiento') }}"
                                    class="form-select @error('estado_de_nacimiento') is-invalid @enderror">
                                </select>
                                @error('estado_de_nacimiento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3" id="MuNa">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3" id="localidad_de_nacimientos">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="nacionalidad" class="form-label">Nacionalidad:</label><br>
                                <select name="nacionalidad" id="nacionalidad" value="{{ old('nacionalidad') }}"
                                    class="form-select @error('nacionalidad') is-invalid @enderror">
                                    <option value="0">Seleccione</option>
                                    <option value="Mexicana">Mexicana</option>
                                    <option value="Estaunidense">Estaunidense</option>
                                    <option value="1">Otra</option>
                                </select>
                                @error('nacionalidad')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="sexo" class="form-label">Sexo:<span class="red">***</span></label><br>
                                <select name="sexo" id="sexo" value="{{ old('sexo') }}"
                                    class="form-select @error('sexo') is-invalid @enderror">
                                    <option value="0">Seleccione</option>
                                    <option value="Masculino" {{ $Datos->SexAsp == 'Masculino' ? 'selected' : '' }}>Masculino
                                    </option>
                                    <option value="Femenino" {{ $Datos->SexAsp == 'Femenino' ? 'selected' : '' }}>Femenino
                                    </option>
                                    <option value="1">Otro</option>
                                </select>
                                @error('sexo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="peso" class="form-label">Peso(kg):<span
                                        class="red">***</span></label><br>
                                <input type="number" name="peso" id="peso" value="{{ old('peso') }}"
                                    class="form-control @error('peso') is-invalid @enderror"
                                    placeholder="KG. completos Eje.: 80"><br>
                                @error('peso')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="estatura" class="form-label">Estatura(metros):<span
                                        class="red">***</span></label><br>
                                <input type="text" name="estatura" id="estatura" value="{{ old('estatura') }}"
                                    class="form-control @error('estatura') is-invalid @enderror"
                                    placeholder="Ejemplo: 1.70"><br>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="tipo_de_sangre" class="form-label">Tipo de sangre:</label>
                                <select name="tipo_de_sangre" id="tipo_de_sangre" value="{{ old('tipo_de_sangre') }}"
                                    class="form-select @error('tipo_de_sangre') is-invalid @enderror">
                                    <option value="0">Seleccione</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                    <option value="DESCONOCIDA">DESCONOCIDA</option>
                                </select>
                                @error('tipo_de_sangre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="vive_estado" class="form-label">Vive con:</label>
                                <select name="vive_estado" id="vive_estado" value="{{ old('vive_estado') }}"
                                    class="form-select @error('vive_estado') is-invalid @enderror">
                                    <option value="0">Seleccione</option>
                                    <option value="SUS PADRES">Sus Padres</option>
                                    <option value="SU FAMILIA">Su Familia</option>
                                    <option value="PARIENTES">Parientes</option>
                                    <option value="SOLO">Solo</option>
                                    <option value="1">Otros</option>
                                </select>
                                @error('vive_estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="estado_civil" class="form-label">Estado civil:<span
                                        class="red">***</span></label>
                                <select name="estado_civil" id="estado_civil" value="{{ old('estado_civil') }}"
                                    class="form-select @error('estado_civil') is-invalid @enderror">
                                    <option value="0">Seleccione</option>
                                    <option value="SOLTERO(A)">Soltero(a)</option>
                                    <option value="CASADO(A)">Casado(a)</option>
                                    <option value="DIVORCIADO(A)">Divorciado(a)</option>
                                    <option value="SEPARADO(A) O EN PROCESO JUDICIAL">Separado(a) o en Proceso Judicial
                                    </option>
                                    <option value="VIUDO(A)">Viudo(a)</option>
                                    <option value="CONCUBINATO O UNIÓN LIBRE">Concubinato o Unión Libre</option>
                                    <option value="1">Otro</option>
                                </select>
                                @error('estado_civil')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="indigena" class="form-label">Grupo Indigena:<span
                                        class="red">***</span></label>
                                <select name="indigena" id="indigena" value="{{ old('indigena') }}"
                                    class="form-select @error('indigena') is-invalid @enderror">
                                    <option value="0">Seleccione</option>
                                    <option value="No Aplica">No Aplica</option>
                                    <option value="Coras">Coras</option>
                                    <option value="Huichol">Huichol</option>
                                    <option value="Tepehuanos">Tepehuanos</option>
                                    <option value="1">Otros</option>
                                </select>
                                @error('indigena')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <label for="img_usuario" class="form-label">Foto:<span
                                        class="red">***</span></label><br>
                                <input id="img_usuario" name ="img_usuario" type="file"
                                    value="{{ old('img_usuario') }}"
                                    class="form-control @error('indigena') is-invalid @enderror">
                                @error('img_usuario')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-3">
                        <div class="card" style="width: 18rem;">
                            <img src="{{ asset('imagenes/SinUser.png') }}" class="card-img-top" alt="Sin Imagen"
                                id="fotAct">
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
                    <a href="{{ route('dashboard.index2') }}" class="btn btn-outline-danger" id="salirT">Cancelar y
                        Salir</a>
                </div>
            </div>
        </form>
    </div>
    <br>
    <div class="card">
        <div class="card-header">
            <h3>Informacion de Llenado <span class="red">***</span></h3>
        </div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item list-group-item-danger">PESO(KG): kg. completos ejemplo: 80, 95, etc. SIN la
                    palabra kilos</li>
                <li class="list-group-item list-group-item-danger">ESTATURA(METROS): Ejemplo: 1.60, 1.84, etc. SIN la
                    palabra metros</li>
            </ul>

        </div>
        <div class="card-footer">

        </div>
    </div>
@endsection
@section('scriptPropios')    
    <script src="{{ asset('js/select.js') }}"></script>
    <script src="{{ asset('js/scripts_Generales/select2.js') }}"></script>
    <script src="{{ asset('js/imagen.js') }}"></script>
    <script src="{{ asset('js/texto.js') }}"></script>
@endsection
