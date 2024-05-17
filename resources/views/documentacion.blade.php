@extends('layouts.app')
@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection
@section('contenedor')
    <form action="{{ route('documentacion.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Documentación</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-8 col-lg-9">
                        <div class="row">
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="folio_ine" class="form-label">Folio INE (CIC):<span
                                        class="red">***</span></label><br>
                                <input type="text" name="folio_ine" id="folio_ine"
                                    class="form-control  @error('folio_ine') is-invalid @enderror"
                                    value="{{ old('folio_ine') }}" onchange="acento(this,'folio_ine')"
                                    oninput="mayusculas(this);" placeholder="123456789">
                                @error('folio_ine')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="Idciu_ine" class="form-label">INE Identificador Ciudadano:<span
                                        class="red">***</span></label><br>
                                <input type="text" name="Idciu_ine" id="Idciu_ine"
                                    class="form-control  @error('Idciu_ine') is-invalid @enderror"
                                    value="{{ old('Idciu_ine') }}" onchange="acento(this,'Idciu_ine')"
                                    oninput="mayusculas(this);" placeholder="123456789">
                                @error('Idciu_ine')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="afore" class="form-label">AFORE:</label><br>
                                <input type="text" name="afore" id="afore"
                                    class="form-control  @error('afore') is-invalid @enderror" value="{{ old('afore') }}"
                                    onchange="acento(this,'afore')" oninput="mayusculas(this);">
                                @error('afore')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="curp" class="form-label">CURP:<span class="red">***</span></label><br>
                                <input type="text" name="curp" id="curp"
                                    class="form-control @error('curp') is-invalid @enderror"
                                    value="{{ old('curp', $Datos->Curp) }}" onchange="acento(this,'curp')"
                                    oninput="mayusculas(this);" placeholder="ABCD112233ABCDEF##">
                                @error('curp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="rfc_sin_homoclave" class="form-label">RFC (Sin homoclave):<span
                                        class="red">***</span></label><br>
                                <input type="text" name="rfc_sin_homoclave" id="rfc_sin_homoclave"
                                    class="form-control @error('rfc_sin_homoclave') is-invalid @enderror"
                                    value="{{ old('rfc_sin_homoclave') }}" onchange="acento(this,'rfc_sin_homoclave')"
                                    oninput="mayusculas(this);" placeholder="ABCD112233">
                                @error('rfc_sin_homoclave')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="homoclave_rfc" class="form-label">Homoclave del RFC:</label><br>
                                <input type="text" name="homoclave_rfc" id="homoclave_rfc"
                                    class="form-control @error('homoclave_rfc') is-invalid @enderror"
                                    value="{{ old('homoclave_rfc') }}" onchange="acento(this,'homoclave_rfc')"
                                    oninput="mayusculas(this);" placeholder="123">
                                @error('homoclave_rfc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="seguro_social" class="form-label">Número de Seguridad Social:</label><br>
                                <input type="text" name="seguro_social" id="seguro_social"
                                    class="form-control  @error('seguro_social') is-invalid @enderror"
                                    value="{{ old('seguro_social') }}" onchange="acento(this,'seguro_social')"
                                    oninput="mayusculas(this);" placeholder="01234567890">
                                @error('seguro_social')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="cartilla_militar" class="form-label">Cartilla Servicio Militar No.:
                                    @if ($Datos->SexAsp == 'Masculino')
                                        <span class="red">***</span>
                                    @endif
                                </label><br>
                                <input type="text" name="cartilla_militar" id="cartilla_militar"
                                    class="form-control  @error('cartilla_militar') is-invalid @enderror"
                                    value="{{ old('cartilla_militar') }}" onchange="acento(this,'cartilla_militar')"
                                    oninput="mayusculas(this);" placeholder="X-1234567">
                                <input type="text" name="sexo" id="sexo" hidden class="form-control"
                                    value="{{ old('sexo', $Datos->SexAsp) }}">
                                @error('cartilla_militar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="no_pasaporte" class="form-label">Pasaporte No.:</label><br>
                                <input type="text" name="no_pasaporte" id="no_pasaporte"
                                    class="form-control  @error('no_pasaporte') is-invalid @enderror"
                                    value="{{ old('no_pasaporte') }}" onchange="acento(this,'no_pasaporte')"
                                    oninput="mayusculas(this);" placeholder="01234567890">
                                @error('no_pasaporte')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="tiene_licencia" class="form-label">¿Tiene Licencia de Manejo?:<span
                                        class="red">***</span></label><br>
                                <select name="tiene_licencia" id="tiene_licencia"
                                    class="form-select @error('tiene_licencia') is-invalid @enderror"
                                    value="{{ old('tiene_licencia') }}">
                                    <option value="0" {{ old('tiene_licencia') == '0' ? 'selected' : '' }}>Seleccione
                                    </option>
                                    <option value="SI" {{ old('tiene_licencia') == 'SI' ? 'selected' : '' }}>Si
                                    </option>
                                    <option value="NO" {{ old('tiene_licencia') == 'NO' ? 'selected' : '' }}>No
                                    </option>
                                </select><br>
                                @error('tiene_licencia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="tipo_licencia" class="form-label">Tipo de Licencia que tiene:</label><br>
                                <select name="tipo_licencia" id="tipo_licencia"
                                    class="form-select @error('tipo_licencia') is-invalid @enderror">
                                    <option value="0" {{ old('tipo_licencia') == '0' ? 'selected' : '' }}>Seleccione
                                    </option>
                                    <option value="Chofer en general"
                                        {{ old('tipo_licencia') == 'Chofer en general' ? 'selected' : '' }}>A) Chofer en
                                        general</option>
                                    <option value="Vehiculos particulares"
                                        {{ old('tipo_licencia') == 'Vehiculos particulares' ? 'selected' : '' }}>B)
                                        Vehículos particulares,livianos y sin
                                        actividad comercial</option>
                                    <option value="Motociclita"
                                        {{ old('tipo_licencia') == 'Motociclita' ? 'selected' : '' }}>C) Motociclistas
                                    </option>
                                    <option value="1" {{ old('tipo_licencia') == '1' ? 'selected' : '' }}>D) Otro
                                    </option>
                                </select>
                                @error('tipo_licencia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label for="FecVenLic" class="form-label">Fecha de Vencimiento:</label><br>
                                <input type="date" name="FecVenLic" id="FecVenLic"
                                    class="form-control @error('FecVenLic') is-invalid @enderror"
                                    value="{{ old('FecVenLic') }}">
                                @error('FecVenLic')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label for="extranjero_documento" class="form-label">Si es extranjero que documento le
                                    permite trabajar en México:</label><br>
                                <input type="text" name="extranjero_documento" id="extranjero_documento"
                                    class="form-control  @error('extranjero_documento') is-invalid @enderror"
                                    onchange="acento(this,'extranjero_documento')" oninput="mayusculas(this);"
                                    value="{{ old('extranjero_documento') }}">

                                @error('extranjero_documento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <!-- para el carrucel de la imagen -->
                    <div class="col-sm-12 col-md-4 col-lg-3">
                        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0"
                                    class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
                                    aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
                                    aria-label="Slide 3"></button>
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3"
                                    aria-label="Slide 4"></button>
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4"
                                    aria-label="Slide 5"></button>
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="5"
                                    aria-label="Slide 6"></button>
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="6"
                                    aria-label="Slide 7"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="{{ asset('imagenes/muestra/INE2.png') }}" class="d-block w-100"
                                        alt="INE">
                                    <div class="carousel-caption d-none d-md-block">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('') }}" class="d-block w-100" alt="AFORE">
                                    <div class="carousel-caption d-none d-md-block">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('imagenes/muestra/curp1.jpg') }}" class="d-block w-100"
                                        alt="CURP">
                                    <div class="carousel-caption d-none d-md-block">
                                        <p>imagen de muestra</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('imagenes/muestra/rfc1.png') }}" class="d-block w-100"
                                        alt="RFC">
                                    <div class="carousel-caption d-none d-md-block">
                                        <p>RFC Con Homoclave</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('imagenes/muestra/NoSeguridadSocial1.jpg') }}"
                                        class="d-block w-100" alt="NUMERO DE SEGURIDAD SOCIAL">
                                    <div class="carousel-caption d-none d-md-block">
                                        <p>numero de seguridad social</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('imagenes/muestra/CSM1.jpg') }}" class="d-block w-100"
                                        alt="CARTILLA DEL SERVICIO MILITAR">
                                    <div class="carousel-caption d-none d-md-block">
                                        <p>Cartilla del Servicio Militar</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('imagenes/muestra/Pasaporte1.jpg') }}" class="d-block w-100"
                                        alt="PASAPORTE">
                                    <div class="carousel-caption d-none d-md-block">
                                        <p>imagen de muestra</p>
                                    </div>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button"
                                data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-3">
                                <div class="col-sm-12 col-md-12 col-lg-12">
                                    <label for="img_ine" class="form-label">Foto INE Frontal:<span
                                            class="red">***</span></label><br>
                                    <input name ="img_ine" id="img_ine" type="file"
                                        class="form-control  @error('img_ine') is-invalid @enderror"
                                        value="{{ old('img_ine') }}">
                                    @error('img_ine')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-12 col-lg-12">
                                    <div class="card" style="width: 18rem;">
                                        <img src="{{ asset('imagenes/muestra/MuestraIne.jpg') }}" class="card-img-top"
                                            alt="Imagen de Muestra" id="IneFre">
                                        <div class="card-body">
                                            <p class="card-text">INE Frontal</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-3">
                                <div class="col-sm-12 col-md-12 col-lg-12">
                                    <label for="img_ine_rev" class="form-label">Foto INE Reverso:<span
                                            class="red">***</span></label><br>
                                    <input name ="img_ine_rev" id="img_ine_rev" type="file"
                                        class="form-control  @error('img_ine_rev') is-invalid @enderror"
                                        value="{{ old('img_ine_rev') }}">
                                    @error('img_ine_rev')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-12 col-lg-12">
                                    <div class="card" style="width: 18rem;">
                                        <img src="{{ asset('imagenes/muestra/INEReverso.jpg') }}" class="card-img-top"
                                            alt="Imagen de Muestra" id="IneRev">
                                        <div class="card-body">
                                            <p class="card-text">INE Reverso</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-3">
                                <div class="col-sm-12 col-md-12 col-lg-12">
                                    <label for="img_curp" class="form-label">Foto CURP:<span
                                            class="red">***</span></label><br>
                                    <input name ="img_curp" id="img_curp" type="file"
                                        class="form-control  @error('img_curp') is-invalid @enderror"
                                        value="{{ old('img_curp') }}">

                                    @error('img_curp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-12 col-lg-12">
                                    <div class="card" style="width: 18rem;">
                                        <img src="{{ asset('imagenes/muestra/CurpMuestra.jpg') }}" class="card-img-top"
                                            alt="Imagen de Muestra" id="Mue_img_curp">
                                        <div class="card-body">
                                            <p class="card-text">CURP</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-3">
                                <div class="col-sm-12 col-md-12 col-lg-12">
                                    <label for="img_cartilla_militar" class="form-label">Foto de la Cartilla Militar:<span
                                            class="red">***</span></label><br>
                                    <input name ="img_cartilla_militar" id="img_cartilla_militar" type="file"
                                        class="form-control  @error('tipo_licencia') is-invalid @enderror"
                                        value="{{ old('tipo_licencia') }}">
                                    @error('img_cartilla_militar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-12 col-lg-12">
                                    <div class="card" style="width: 18rem;">
                                        <img src="{{ asset('imagenes/muestra/CartillaServicioMilitarMuestra.jpg') }}"
                                            class="card-img-top" alt="Imagen de Muestra" style="height : 220px;"
                                            id="Mue_Img_CSM">
                                    </div>
                                </div>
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
        </div>
    </form>

    <br>

    <div class="card">
        <div class="card-header">
            <h3>Informacion de Llenado <span class="red">***</span></h3>
        </div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item list-group-item-danger">FOLIO INE (CIC): Se localiza en la Parte posterior de la
                    INE son 9 digitos despues de: IDMEX"123456789"X<<< /li>
                <li class="list-group-item list-group-item-danger">INE IDENTIFICADOR CIUDADANO: Sel localiza en la parte
                    posterior de la INE, son los ultimos digitos en la fila de IDMEX... despues de "<<"< /li>
                <li class="list-group-item list-group-item-info">AFORE: si cuenta con el identificador de su afere
                    agregarlo, sino DEJAR EN BLANCO </li>
                <li class="list-group-item list-group-item-info">RFC (SIN HOMOCLAVE): solo el RFC EXCLUIR la homoclave
                    EJEMPLO ABCD112233 </li>
                <li class="list-group-item list-group-item-info">HOMOCLAVE DEL RFC: SON LOS ULTIMOS 3 DIGITOS DEL RFC
                    DESPUES DE ABCD1122"33" el dia de nacimiento</li>
                <li class="list-group-item list-group-item-info">NUMERO DE SEGURIDAD SOCIAL:sino cuenta con el "DEJAR EN
                    BLANCO"</li>
                <li class="list-group-item list-group-item-danger">CARTILLA DEL SERVICIO MILITAR: En caso de ser mujer
                    agregar "NO APLICA"</li>
            </ul>

        </div>
        <div class="card-footer">

        </div>
    </div>
@endsection

@section('scriptPropios')
    <script src="{{ asset('js/imagen.js') }}"></script>
    <script src="{{ asset('js/texto.js') }}"></script>
@endsection
