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

                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/CurpMuestra.jpg') }}" alt="">

                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <div class="contenedor">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/CartillaServicioMilitarMuestra.jpg') }}"
                                            alt="">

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
                            </h4>
                            <div class="row">
                                <div class="col-sm-12 col-md-4 col-lg-4">
                                    <h6>
                                        <center>Formulario vacío:</center>
                                    </h6>
                                    <div class="contenedor2">
                                        <figure>
                                            <img src="{{ asset('imagenes/muestra/formulario.png') }}" alt="">
                                            <div class="capa">
                                                <h3>Formulario Vacío</h3>
                                                <p>En esta imagen se muestra un formulario vacío </p>
                                            </div>
                                        </figure>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-4 col-lg-4">
                                    <h6>
                                        <center>Formulario Inclompleto:</center>
                                    </h6>
                                    <div class="contenedor2">
                                        <figure>
                                            <img src="{{ asset('imagenes/muestra/fomulario_incompleto.png') }}" alt="">
                                            <div class="capa">
                                                <h3>Formulario con poca información</h3>
                                                <p>Este Formulario no es aceptado hasta que esté completado.</p>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-4 col-lg-4">
                                    <h6>
                                        <center>Formulario completo:</center>
                                    </h6>
                                    <div class="contenedor2">
                                        <figure>
                                            <img src="{{ asset('imagenes/muestra/formulario_lleno.png') }}" alt="">
                                            <div class="capa">
                                                <h3>Formulario bien llenado</h3>
                                                <p>
                                                    Este formulario ha sido completado y llenado correctamente para su envío.</p>
                                            </div>
                                        </figure>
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
                                                <h5>Si presionas el botón "Cancelar y Salir" se saldra y no guardara nada</h5>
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
                                                <p>Si el campo tiene tres puntos rojos en la parte superior, significa que es
                                                    obligatorio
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
                                                <p>Si el campo no tiene tres puntos rojos en la parte superior, significa que es
                                                    volunario
                                                    llenar.</p>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-12 texto-izquierda">
                                    <h6 class="dudas">Si presenta una duda sobre la informacion anterior o requiere ayuda llamar
                                        al:
                                        <b>311-234-24-34 </b>
                                    </h6>
                                </div>
                            </div>
                            <div class="card-footer d-flex bd-highlight">
                                <h4>Por favor, haz clic aquí para comenzar -> <a
                                        href="{{ route('dashboard.cambiarPermiso', $usuario->id) }}"
                                        class="btn btn-outline-success" id="iniciar">INICIAR</a></h4>
                            </div>

                </form>
            </div>
        @break

        @case('["Datos Personales"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
                    <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
                </div>
     --}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Puntos a tomar en concideración</b></center>
                        </h3>
                        <h5>
                            <center>Para comenzar este apartado, necesitará proporcionar su <b>nombre, apellido paterno y materno,
                                    fecha de nacimiento, estado y municipio de nacimiento, nacionalidad, sexo, peso, estatura, tipo
                                    de sangre, información sobre su residencia actual, estado civil, grupo étnico, y una foto actual
                                    del aspirante.</b></center>
                        </h5>
                        <p class="texto-rojo-fondo">Es necesario que tengas a la mano una imagen personal.</p>
                        <br>
                        <h4>
                            <center><strong>Como Comenzar</strong></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>Hola <b> {{ $usuario->name }}</b> a tu lado izquierdo se encuentra el menú da click en
                                        "Solicitud de empleo". Aparecerá un apartado llamado "Datos personales". Selecciona esta
                                        opción y estarás listo para comenzar a completar la información requerida</center>
                                </h5>
                                <div class="contenedor4">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/inicio.png') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4>
                            <center> <b>Formularios</b></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario vacío:</center>
                                </h6>
                                <div class="contenedor2">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/formulario.png') }}" alt="">
                                        <div class="capa">
                                            <h3>Formulario Vacío</h3>
                                            <p>En esta imagen se muestra un formulario bacio </p>
                                        </div>
                                    </figure>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario Inclompleto:</center>
                                </h6>
                                <div class="contenedor2">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/fomulario_incompleto.png') }}" alt="">
                                        <div class="capa">
                                            <h3>Formulario con poca información</h3>
                                            <p>Este Formulario no es aceptado hasta que esté completado.</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario completo:</center>
                                </h6>
                                <div class="contenedor2">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/formulario_lleno.png') }}" alt="">
                                        <div class="capa">
                                            <h3>Formulario bien llenado</h3>
                                            <p>
                                                Este formulario ha sido completado y llenado correctamente para su envío.</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>

                        </div>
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
                                <center>Esta información se encuentra en la parte inferior para que la lea detenidamente</center>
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

                                        <h5>Si presionas el botón "Cancelar y Salir" se saldra y no guardara nada</h5>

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
                </form>
            </div>
        @break

        @case('["Documentacion"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
                               <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
                           </div>
                --}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <br>
                        <h5>
                            <center>En este apartado, se requiere la siguiente información detallada: <b>Folio del INE en la parte
                                    posterior, número identificador ciudadano del INE, número de AFORE, CURP, RFC, número de seguro
                                    social, indicar si posee cartilla del servicio militar, número de pasaporte si lo tiene, y en
                                    caso de contar con licencia de conducir, especificar tipo y fecha de expiración.</b></center>
                        </h5>
                        <br>
                        <p class="texto-rojo-fondo">Se necesitan los siguientes documentos en formato de imagen PNG, PDF o JPG para
                            completar la solicitud. Asegúrese de que sean claros y legibles.</p>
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
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Domicilio". Selecciona esta opción y estarás listo para comenzar a
                                        completar la información requerida</center>
                                </h5>
                                <div class="contenedor4">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/inicio.png') }}" alt="">
                                        <div class="capa">
                                            <h3>INE</h3>
                                            <p>Documento oficial que su identificación</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4>
                            <center> <b>Formularios</b></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario vacío:</center>
                                </h6>
                                <div class="contenedor2">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/formulario.png') }}" alt="">
                                        <div class="capa">
                                            <h3>Formulario Vacío</h3>
                                            <p>En esta imagen se muestra un formulario bacio </p>
                                        </div>
                                    </figure>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario Inclompleto:</center>
                                </h6>
                                <div class="contenedor2">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/fomulario_incompleto.png') }}" alt="">
                                        <div class="capa">
                                            <h3>Formulario con poca información</h3>
                                            <p>Este Formulario no es aceptado hasta que esté completado.</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Formulario completo:</center>
                                </h6>
                                <div class="contenedor2">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/formulario_lleno.png') }}" alt="">
                                        <div class="capa">
                                            <h3>Formulario bien llenado</h3>
                                            <p>
                                                Este formulario ha sido completado y llenado correctamente para su envío.</p>
                                        </div>
                                    </figure>
                                </div>
                            </div>

                        </div>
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
                                <center>Esta información se encuentra en la parte inferior para que la lea detenidamente</center>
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
                </form>
            </div>
        @break

        @case('["Salud y Habitos"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
                    <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
                </div>
     --}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <h5>
                            <center>En esta sección, necesitamos la siguiente información: <b>Estado actual de salud, presencia de
                                    enfermedades crónicas (en caso afirmativo, especificar cuáles), práctica de deportes actualmente
                                    (y si es así, indicar el club o lugar donde lo practica), pasatiempos favoritos y sus metas
                                    personales en la vida</b></center>
                        </h5>
                        {{--  <p class="texto-rojo-fondo">Si Cuenta con un Certificación es necasaria tenerla   a la mano.</p> --}}
                        <br>
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Estado de Slud y Hábitos Personales ". Selecciona esta opción y estarás
                                        listo para comenzar a completar la información requerida</center>
                                </h5>
                                <div class="contenedor4">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/inicio.png') }}" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4>
                            <center><b>Campos Requeridos:</b></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <h6>
                                    <center>Campo requerido:</center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/llenada.png') }}" alt="">
                                        <div class="capa1">
                                            <p>Si el campo tiene tres puntos rojos en la parte superior, significa que es
                                                obligatorio completarlo.</p>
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
                                            <p>Si el campo no tiene tres puntos rojos en la parte superior, significa que es
                                                volunario llenar.</p>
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

        @case('["Domicilio"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
                <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
            </div>
 --}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <br>
                        <h5>
                            <center>En este apartado, se requiere la siguiente información detallada: <b>Estado actual de
                                    residencia, Municipio de residencia, Localidad y Colonia de residencia, Calle y número exterior
                                    e interior (si aplica), Referencias o descripción de la zona o vivienda, y la obtención de las
                                    coordenadas exactas de su domicilio mediante Google Maps, además del código postal
                                    correspondiente a su área de residencia.</b></center>
                        </h5>
                        <br>
                        <p class="texto-rojo-fondo">Es necesario que ya tenga las Coordenadas buscadas.</p>
                        <br>
                        <h5>
                            <center> <b>Como Buscar Coordenadas en Google:</b></center>
                        </h5>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <div class="contenedor5">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/coordenadas.png') }}" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Domicilio". Selecciona esta opción y estarás listo para comenzar a
                                        completar la información requerida</center>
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
                            <div class="col-12 texto-izquierda">
                                <h6 class="dudas">Si presenta una duda sobre la informacion anterior o requiere ayuda llamar al:
                                    <b>311-234-24-34 </b>
                                </h6>
                            </div>
                        </div>
                </form>
            </div>
        @break

        @case('["Domicilio Fiscal"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
            <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
        </div>
--}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <br>
                        <h5>
                            <center>En este apartado, se requiere la siguiente información detallada: <b>Estado actual de
                                    residencia, Municipio de residencia, Localidad y Colonia de residencia, Calle y número exterior
                                    e interior (si aplica), Referencias o descripción de la zona o vivienda, y la obtención de las
                                    coordenadas exactas de su domicilio mediante Google Maps, además del código postal
                                    correspondiente a su área de residencia.</b></center>
                        </h5>
                        <br>
                        <p class="texto-rojo-fondo">Es esencial que tu dirección fiscal coincida con la que proporcionaste al
                            registrarte en el SAT.</p>
                        <br>
                        <h5>
                            <center> <b>Domicilio Fiscal :</b></center>
                        </h5>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>Aquí se pone el lugar donde se está establecido como persona física o jurídica y desde
                                        el cual se tiene que hacer frente a las obligaciones fiscales con Hacienda.</center>
                                </h5>
                                <div class="contenedor5">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/domicilio_fiscal.png') }}" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Domicilio Fiscal". Selecciona esta opción y estarás listo para comenzar a
                                        completar la información requerida</center>
                                </h5>
                                <div class="contenedor4">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/inicio.png') }}" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h5>
                            <center> <b>Como Buscar Coordenadas en Google:</b></center>
                        </h5>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <div class="contenedor5">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/coordenadas.png') }}" alt="">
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
                </form>
            </div>
        @break

        @case('["Contacto"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
            <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
        </div>
--}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <br>
                        <h5>
                            <center>En este apartado, es necesario proporcionar la siguiente información detallada: <b>Proporciona
                                    tu número de teléfono celular personal, teléfono de casa, número alterno, correo electrónico,
                                    enlace a tu perfil de Facebook, y perfiles en Twitter e Instagram.</b></center>
                        </h5>
                        <br>
                        <p class="texto-rojo-fondo">Es Necesario tener su número teléfonico Actual</p>
                        <br>
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Contacto". Selecciona esta opción y estarás listo para comenzar a
                                        completar la información requerida</center>
                                </h5>
                                <div class="contenedor4">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/inicio.png') }}" alt="">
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

        @case('["Familiares"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
            <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
        </div>
--}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <p class="texto-rojo-fondo">Es Necasaria la información de 3 diferentes Familiares.</p>
                        <br>
                        <h4><b>Datos Familiar:</b></h4>
                        <br>
                        <h5>
                            <center>En este apartado, es necesario proporcionar la siguiente información sobre el Parentesco con tu
                                familiar: <b>Parentesco, si la persona depende de usted economicamente, si esta vivo o
                                    finado(muerto), sexo, nombres del familiar, apellido paterno, apellido materno, fecha de
                                    nacimineto del familiar, ocupacion y si tiene antecedenste penales </b></center>
                        </h5>
                        <br>
                        <h4><b>Domicilio Familiar:</b></h4>
                        <h5>
                            <center>En este apartado, es necesario proporcionar el domicilio acual sobre el Parentesco con tu
                                familiar: <b>Estado actual de residencia , Municipio de residencia, Localidad y Colonia de
                                    residencia, Calle y número exterior e interior (si aplica), Referencias o descripción de la zona
                                    o vivienda, y la obtención de las coordenadas exactas de su domicilio mediante Google Maps,
                                    además del código postal correspondiente a su área de residencia.</b></center>
                        </h5>
                        <br>
                        <h4><b>Contacto Familiar:</b></h4>
                        <h5>
                            <center>En este apartado, es necesario proporcionar la siguiente información de contato del familiar:
                                <b> número de teléfono celular del familiar, número de teléfono de su casa, número de teléfono
                                    alterno, correo electrónico del familiar, enlace al perfil personal de Facebook, perfil personal
                                    de Twitter e Instagram. </b>
                            </center>
                        </h5>
                        <br>
                        <h4>
                            <center><b>Llenado bien:</b></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <h6>
                                    <center>Llenado 0 de 3 </center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/1.png') }}" alt="">
                                        <div class="capa">
                                            <h3>No se a mandado la informacion de ningun familiar</h3>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <h6>
                                    <center>Llenado 1 de 3 </center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/1.png') }}" alt="">
                                        <div class="capa">
                                            <h3>Se a mandado la información del primer familiar</h3>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <h6>
                                    <center>Llenado 2 de 3</center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/1.png') }}" alt="">
                                        <div class="capa">
                                            <h3>Se a mandado la información del segundo familiar</h3>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <h6>
                                    <center>Campo Completado 3 de 3:</center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/1.png') }}" alt="">
                                        <div class="capa1">
                                            <h3>Informacion completada de los Familiares</h3>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Familiares". Selecciona esta opción y estarás listo para comenzar a
                                        completar la información requerida</center>
                                </h5>
                                <div class="contenedor4">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/inicio.png') }}" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4>
                            <center><b>Campos Requeridos:</b></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <h6>
                                    <center>Campo requerido:</center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/llenada.png') }}" alt="">
                                        <div class="capa1">
                                            <p>Si el campo tiene tres puntos rojos en la parte superior, significa que es
                                                obligatorio completarlo.</p>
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
                                            <p>Si el campo no tiene tres puntos rojos en la parte superior, significa que es
                                                volunario llenar.</p>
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

        @case('["Escolaridad"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
            <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
        </div>
--}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <h5>
                            <center>En esta sección, requerimos la siguiente información: <b>Nivel educativo alcanzado hasta la
                                    fecha, nombre de la última escuela donde estás o te graduaste, dirección de la escuela, fecha de
                                    inicio de tu último nivel de estudio, título obtenido y documento recibido.</b></center>
                        </h5>
                        <p class="texto-rojo-fondo">Es Necasario saber de sus estudios Acádemicos</p>
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Escolaridad". Selecciona esta opción y estarás listo para comenzar a
                                        completar la información requerida</center>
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

        @case('["Idiomas"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
            <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
        </div>
--}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <br>
                        <h5>
                            <center>En este apartado, es necesario proporcionar la siguiente información detallada: <b> Usted habla
                                    otro idioma, si la respuesta es si cual, nivel que lo domina al hablar , escribir y leer, si
                                    tiene una Certificación y cual es , el año de acreditación de la certificación y el año en que
                                    vence. </b></center>
                        </h5>
                        <br>
                        <p class="texto-rojo-fondo">Si Cuenta con un Certificación es necasaria tenerla a la mano.</p>
                        <h4>
                            <center><b>Botón para agregar más de un idioma:</b></center>
                        </h4>
                        <p>Al seleccionar este botón el usuario podra agregar otro idioma que domine.</p>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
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
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <h6>
                                    <center>Botón para Agregar otro Idioma:</center>
                                </h6>
                                <div class="contenedor1">
                                    <figure>
                                        <img src="{{ asset('imagenes/muestra/boton2.png') }}" alt="">
                                        <div class="capa2">
                                            <h3>Agregar Otro Idioma</h3>
                                            <h5>Con este botón, puedes agregar el registro de más idiomas si hablas más de uno.</h5>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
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
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Idiomas". Selecciona esta opción y estarás listo para comenzar a completar
                                        la información requerida</center>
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
                            <div class="col-12 texto-izquierda">
                                <h6 class="dudas">Si presenta una duda sobre la informacion anterior o requiere ayuda llamar al:
                                    <b>311-234-24-34 </b>
                                </h6>
                            </div>
                        </div>
                </form>
            </div>
        @break

        @case('["Habilidades"]')
            <div class="card">
                <form>
                    @csrf
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <br>
                        <h5>
                            <center>En este apartado, es crucial detallar las funciones de oficina que domina, así como <b>mencionar
                                    las máquinas o aparatos electrónicos que sabe utilizar. También es importante mencionar si tiene
                                    conocimiento de algún software específico y cualquier otro trabajo o función en el que tenga
                                    experiencia y dominio</b>, ya que esto proporcionará una visión completa de sus habilidades y
                                capacidades. </center>
                        </h5>
                        <br>
                        {{--  <p class="texto-rojo-fondo">Si Cuenta con un Certificación es necasaria tenerla   a la mano.</p> --}}
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Habilidades". Selecciona esta opción y estarás listo para comenzar a
                                        completar la información requerida</center>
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
                            <div class="col-12 texto-izquierda">
                                <h6 class="dudas">Si presenta una duda sobre la informacion anterior o requiere ayuda llamar al:
                                    <b>311-234-24-34 </b>
                                </h6>
                            </div>
                        </div>
                </form>
            </div>
        @break

        @case('["Empleos Anteriores"]')
            <div class="card">
                <form>
                    @csrf
                    {{--  <div class="card-header">
            <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
        </div>
--}}
                    <div class="card-body ">
                        <h3>
                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                        </h3>
                        <h5>
                            <center>En esta sección, solicitamos la siguiente información: <b>la fecha de inicio y término de su
                                    trabajo anterior, el nombre de la empresa en la que trabajaba, el número de teléfono de la
                                    empresa, la dirección, el puesto que desempeñó, su salario inicial y final, la razón de su
                                    separación, el nombre de su jefe anterior y su puesto en la empresa.</b></center>
                        </h5>
                        <p class="texto-rojo-fondo">Es necesario conocer su historial en su tabajo anterior hasta la fecha actual.
                        </p>
                        <h4>
                            <center><strong>Seguir:</strong></center>
                        </h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <h5>
                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de empleo". Aparecerá un
                                        apartado llamado "Empleo Aterior". Selecciona esta opción y estarás listo para comenzar a
                                        completar la información requerida</center>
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
                        @break

                        @case('["Referencias Personales"]')
                            <div class="card">
                                <form>
                                    @csrf
                                    {{--  <div class="card-header">
            <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
        </div>
--}}
                                    <div class="card-body ">
                                        <h3>
                                            <center> <b>Ahora, considera estos puntos para el siguiente formulario:</b></center>
                                        </h3>
                                        <h5>
                                            <center>En esta sección, necesitamos la siguiente información: <b>tu nivel educativo
                                                    actual hasta la fecha, el nombre de la última escuela en la que estás
                                                    matriculado o te graduaste, la dirección de la escuela, la fecha de inicio de tu
                                                    último nivel de estudio, el título obtenido y el documento correspondiente
                                                    recibido.</b> </center>
                                        </h5>
                                        <p class="texto-rojo-fondo">Es necesario conocer su historial académico hasta la fecha
                                            actual.</p>
                                        <h4>
                                            <center><strong>Seguir:</strong></center>
                                        </h4>
                                        <div class="row">
                                            <div class="col-sm-12 col-md-12 col-lg-12">
                                                <h5>
                                                    <center>A tu lado izquierdo se encuentra el menú da click en "Solicitud de
                                                        empleo". Aparecerá un apartado llamado "Escolaridad". Selecciona esta opción
                                                        y estarás listo para comenzar a completar la información requerida</center>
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
                                        @break

                                        @case('["Fuerzas Armadas"]')
                                            <div class="card">
                                                <form>
                                                    @csrf
                                                    {{--  <div class="card-header">
            <h3><center> Hola  {{$usuario->name}}  a tu izquierda esta el menu inicia en la opcion "DATOS PERSONALES", si es celular presiona "" para mostrar el menu.</center></h3>
        </div>
--}}
                                                    <div class="card-body ">
                                                        <h3>
                                                            <center> <b>Ahora, considera estos puntos para el último formulario:</b>
                                                            </center>
                                                        </h3>
                                                        <br>
                                                        <h5>
                                                            <center>En este apartado, se requiere proporcionar la siguiente
                                                                información detallada si ha pertenecido a las fuerzas armadas: <b>la
                                                                    institución a la que perteneció y el grado alcanzado, la
                                                                    antigüedad o años de servicio en ese poder, las armas o
                                                                    servicios que manejó y el motivo de su baja.</b></center>
                                                        </h5>
                                                        <br>
                                                        <p class="texto-rojo-fondo">Si <b>"No"</b> a pertenecido a Fuerzas Armadas
                                                            seleccione el botón amarillo.</p>
                                                        <h4>
                                                            <center><b>Botón para gaurdar información si no a pertenecido a Fuerzas
                                                                    Armadas:</b></center>
                                                        </h4>
                                                        <p>
                                                            <center>Al hacer clic en este botón, el usuario que no haya pertenecido
                                                                a fuerzas armadas completará todos los campos requeridos.</center>
                                                        </p>
                                                        <div class="row">
                                                            <div class="col-sm-12 col-md-4 col-lg-4">
                                                                <h6>
                                                                    <center>Botón para guardar:</center>
                                                                </h6>
                                                                <div class="contenedor1">
                                                                    <figure>
                                                                        <img src="{{ asset('imagenes/muestra/boton.png') }}"
                                                                            alt="">
                                                                        <div class="capa1">
                                                                            <h3>Informacion Guardada</h3>
                                                                            <p>Si oprime este botón sim usted pertenecio a las
                                                                                fuerzas armadas y quiere guardar la información.</p>
                                                                        </div>
                                                                    </figure>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-12 col-md-4 col-lg-4">
                                                                <h6>
                                                                    <center>Botón que debe seléccionar si no a pertenecido a Fuerzas
                                                                        Armadas:</center>
                                                                </h6>
                                                                <div class="contenedor1">
                                                                    <figure>
                                                                        <img src="{{ asset('imagenes/muestra/fuerzas.png') }}"
                                                                            alt="">
                                                                        <div class="capa2">
                                                                            <h3>No pertenece a Fuerzas Armadas</h3>
                                                                            <p>Si presionas el botón sabra que no a pertenecido a
                                                                                fuerzas armadas.</p>
                                                                        </div>
                                                                    </figure>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-12 col-md-4 col-lg-4">
                                                                <h6>
                                                                    <center>Botón para salir y cancelar:</center>
                                                                </h6>
                                                                <div class="contenedor1">
                                                                    <figure>
                                                                        <img src="{{ asset('imagenes/muestra/boton1.png') }}"
                                                                            alt="">
                                                                        <div class="capa">
                                                                            <h3>Informacion No Guardada</h3>
                                                                            <p>Si presionas el botón "Cancelar y Salir" se sladra y
                                                                                no guardara nada</p>
                                                                        </div>
                                                                    </figure>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-12 texto-izquierda">
                                                                <h6 class="dudas">Si presenta una duda sobre la informacion
                                                                    anterior o requiere ayuda llamar al: <b>311-234-24-34 </b>
                                                                </h6>
                                                            </div>
                                                        </div>
                                                </form>
                                            </div>
                                        @break

                                        @default
                                    @endswitch
                                @endsection
                                @section('scriptPropios')
                                    <script src=" {{ asset('/js/texto.js') }}"></script>
                                @endsection
