@extends('layouts.app')
@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endsection
@section('contenedor')
    @switch($roles)
        @case('[]')
            <h1>Hola {{ $usuario->name }} estas en el escritorio {{ $roles }}</h1>
            <br>
            <div class="card">
                <form>
                    @csrf
                    <div class="card-header">
                        <h3>
                            <center> {{ $usuario->name }} lee detenidamente esta información. Al finalizar, presiona el botón de
                                iniciar.</center>
                        </h3>
                    </div>

                    <div class="card-body ">
                        <h4>
                            <center>Se requiere documentación en formato de imagen PNG, PDF o JPG para completar la solicitud.
                            </center>
                        </h4>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/MuestraIne.jpg') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/CurpMuestra.jpg') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/CartillaServicioMilitarMuestra.jpg') }}"
                                            alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h5>
                                    <center>INE</center>
                                </h5>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <H5>
                                    <center>CURP</center>
                                </H5>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h5>
                                    <center>CARTILLA MILITAR</center>
                                </h5>
                            </div>
                        </div>
                        <br>
                        <h4>
                            <center> <b>Puntos a tomar en concideración</b></center>
                        </h4>
                        <p>
                            <center>Pase el mouse sobre las imágenes o haga clic en ellas para ver qué hacer si se encuentra en esa
                                situación</center>
                        </p>
                        <br>
                        <h5>
                            <center> <b>Campos</b></center>
                        </h5>
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <h6>
                                    <center>Campo Vacío</center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/llenada.png') }}" alt="">
                                        <div class="capa">
                                            <h3>No tiene texto</h3>
                                            <p>Se debe escribir en el campo cuando esté en esta condición.</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <h6>
                                    <center>Campo Completado:</center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/bien.png') }}" alt="">
                                        <div class="capa1">
                                            <h3>Campo con texto</h3>
                                            <p>El campo está listo para ser enviado.</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h5>
                            <center> <b>Formularios</b></center>
                        </h5>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario vacío:</center>
                                </h6>
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/formulario.png') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario Inclompleto:</center>
                                </h6>
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/fomulario_incompleto.png') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario completo:</center>
                                </h6>
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/formulario_lleno.png') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <h5>
                                <center><b>Información de llenado:</b></center>
                            </h5>
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <h6>
                                <center>Imagen de los Campos que se requieren</center>
                            </h6>
                            <div class="contenedor4">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/llenado.png') }}" alt="">
                                    <div class="capa">
                                        <h3>INE</h3>
                                        <p>Documento oficial que su identificación</p>
                                    </div>
                                </figure>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <h5>
                                <center><b>Como guardar información:</b></center>
                            </h5>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <h6>
                                <center>Botón para guardar:</center>
                            </h6>
                            <div class="contenedor1">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/boton.png') }}" alt="">
                                    <div class="capa1">
                                        <h3>Informacion Guardada</h3>
                                        <p>Si oprime este botón la información se guardara correctamente</p>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <h6>
                                <center>Botón para salir y cancelar:</center>
                            </h6>
                            <div class="contenedor1">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/boton1.png') }}" alt="">
                                    <div class="capa">
                                        <h3>Informacion No Guardada</h3>
                                        <h5>Si presionas el botón "Cancelar y Salir" se sladra y no guardara nada</h5>
                                    </div>
                                </figure>
                            </div>
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <h5>
                                <center><b>Campos Requeridos:</b></center>
                            </h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <h6>
                                <center>Campo requerido:</center>
                            </h6>
                            <div class="contenedor1">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/llenada.png') }}" alt="">
                                    <div class="capa1">
                                        <p>Si el campo tiene tres puntos rojos en la parte superior, significa que es obligatorio
                                            completarlo.</p>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <h6>
                                <center>Campo no requerido:</center>
                            </h6>
                            <div class="contenedor1">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/no.png') }}" alt="">
                                    <div class="capa">
                                        <p>Si el campo no tiene tres puntos rojos en la parte superior, significa que es volunario
                                            llenar.</p>
                                    </div>
                                </figure>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-12 texto-izquierda">
                            <h6 class="dudas">Si presenta una duda sobre la informacion anterior o requiere ayuda llamar al:
                                <b>311-234-24-34 </b>
                            </h6>
                        </div>
                    </div>
                    <div class="card-footer d-flex bd-highlight">
                        <h4>Por favor, haz clic aquí para comenzar -> <a
                                href="{{ route('dashboard.cambiarPermiso', $usuario->id) }}" class="btn btn-outline-success"
                                id="iniciar">INICIAR</a></h4>
                    </div>

                </form>
            </div>
        @break

        @case('["Datos Personales"]')
            <h1>ghhdjkhdjkhgdjlkhlkjg</h1>
        @break

        @case('["Documentacion"]')
            <h1>pppppfdsofdslkjfsjkg</h1>
        @break

        @default
    @endswitch
    {{--     @switch($ubicacion)
        @case('inicio')
            <h1>Hola {{ $usuario->name }} estas en el escritorio {{ $roles }}</h1>
            <br>
            <div class="card">
                <form>
                    @csrf
                    <div class="card-header">
                        <h3>
                            <center> {{ $usuario->name }} lee detenidamente esta información. Al finalizar, presiona el botón de
                                iniciar.</center>
                        </h3>
                    </div>

                    <div class="card-body ">
                        <h4>
                            <center>Se requiere documentación en formato de imagen PNG, PDF o JPG para completar la solicitud.
                            </center>
                        </h4>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/MuestraIne.jpg') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/CurpMuestra.jpg') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/CartillaServicioMilitarMuestra.jpg') }}"
                                            alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h5>
                                    <center>INE</center>
                                </h5>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <H5>
                                    <center>CURP</center>
                                </H5>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h5>
                                    <center>CARTILLA MILITAR</center>
                                </h5>
                            </div>
                        </div>
                        <br>
                        <h4>
                            <center> <b>Puntos a tomar en concideración</b></center>
                        </h4>
                        <p>
                            <center>Pase el mouse sobre las imágenes o haga clic en ellas para ver qué hacer si se encuentra en esa
                                situación</center>
                        </p>
                        <br>
                        <h5>
                            <center> <b>Campos</b></center>
                        </h5>
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <h6>
                                    <center>Campo Vacío</center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/llenada.png') }}" alt="">
                                        <div class="capa">
                                            <h3>No tiene texto</h3>
                                            <p>Se debe escribir en el campo cuando esté en esta condición.</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <h6>
                                    <center>Campo Completado:</center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/bien.png') }}" alt="">
                                        <div class="capa1">
                                            <h3>Campo con texto</h3>
                                            <p>El campo está listo para ser enviado.</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h5>
                            <center> <b>Formularios</b></center>
                        </h5>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario vacío:</center>
                                </h6>
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/formulario.png') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario Inclompleto:</center>
                                </h6>
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/fomulario_incompleto.png') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario completo:</center>
                                </h6>
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/formulario_lleno.png') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <h5>
                                <center><b>Información de llenado:</b></center>
                            </h5>
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <h6>
                                <center>Imagen de los Campos que se requieren</center>
                            </h6>
                            <div class="contenedor4">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/llenado.png') }}" alt="">
                                    <div class="capa">
                                        <h3>INE</h3>
                                        <p>Documento oficial que su identificación</p>
                                    </div>
                                </figure>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <h5>
                                <center><b>Como guardar información:</b></center>
                            </h5>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <h6>
                                <center>Botón para guardar:</center>
                            </h6>
                            <div class="contenedor1">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/boton.png') }}" alt="">
                                    <div class="capa1">
                                        <h3>Informacion Guardada</h3>
                                        <p>Si oprime este botón la información se guardara correctamente</p>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <h6>
                                <center>Botón para salir y cancelar:</center>
                            </h6>
                            <div class="contenedor1">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/boton1.png') }}" alt="">
                                    <div class="capa">
                                        <h3>Informacion No Guardada</h3>
                                        <h5>Si presionas el botón "Cancelar y Salir" se sladra y no guardara nada</h5>
                                    </div>
                                </figure>
                            </div>
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <h5>
                                <center><b>Campos Requeridos:</b></center>
                            </h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <h6>
                                <center>Campo requerido:</center>
                            </h6>
                            <div class="contenedor1">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/llenada.png') }}" alt="">
                                    <div class="capa1">
                                        <p>Si el campo tiene tres puntos rojos en la parte superior, significa que es obligatorio
                                            completarlo.</p>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <h6>
                                <center>Campo no requerido:</center>
                            </h6>
                            <div class="contenedor1">
                                <figure>
                                    <img src="{{ asset('imagenes/muestra/no.png') }}" alt="">
                                    <div class="capa">
                                        <p>Si el campo no tiene tres puntos rojos en la parte superior, significa que es volunario
                                            llenar.</p>
                                    </div>
                                </figure>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-12 texto-izquierda">
                            <h6 class="dudas">Si presenta una duda sobre la informacion anterior o requiere ayuda llamar al:
                                <b>311-234-24-34 </b>
                            </h6>
                        </div>
                    </div>
                    <div class="card-footer d-flex bd-highlight">
                        <h4>Por favor, haz clic aquí para comenzar -> <a
                                href="{{ route('dashboard.cambiarPermiso', $usuario->id) }}" class="btn btn-outline-success"
                                id="iniciar">INICIAR</a></h4>
                    </div>

                </form>
            </div>
        @break

        @case('iniciado')
            <div class="card">
                <form>
                    @csrf

                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <h5>
                            <center>En esta sección, requerimos la siguiente información de personas que conozca : <b>parentesco,
                                    nombre completo de la persona, domicilio, télefono de la persona, ocupación y tiempo de
                                    conocerlo.</b></center>
                        </h5>
                        <p class="texto-rojo-fondo">Es tener la informacionde 3 distintas personas.</p>
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Referencias Personales". Selecciona esta opción y estarás listo para
                                        comenzar a completar la información requerida</center>
                                </h5>
                                <div class="contenedor4">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/inicio.png') }}" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h4>
                                    <center><b>Información de llenado:</b></center>
                                </h4>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h6>
                                    <center>Imagen de los Campos que se requieren</center>
                                </h6>
                                <div class="contenedor4">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/llenado.png') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 texto-izquierda">
                                <h6 class="dudas">Si presenta una duda sobre la informacion anterior o requiere ayuda llamar al:
                                    <b>311-234-24-34 </b>
                                </h6>
                            </div>
                        </div>
                </form>
            </div>
        @break

        @case('alto')
            <h1>Hola {{ $usuario->name }} puedes Continuar cuando Gustes</h1>
        @break

        @default
    @endswitch --}}
@endsection
@section('scriptPropios')
    <script src=" {{ asset('/js/texto.js') }}"></script>
@endsection
