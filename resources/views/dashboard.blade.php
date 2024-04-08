@extends('layouts.app')
@section('contenedor')
    @switch($ubicacion)
        @case('inicio')
            <h1>Hola {{ $usuario->name }} estas en el escritorio</h1>
            <br>
            <p>lee detenidamente esta informacion al concluir presiona el boton de iniciar</p>

            @if ($roles == '[]')
                <h4> Por favor presiona aqui para iniciar-> <a href="{{ route('dashboard.cambiarPermiso', $usuario->id) }}"
                        class="btn btn-outline-success" id="iniciar">INICIAR</a></h4>
            @else
                <h4> Continua en donde lo dejaste...</h4>
            @endif
        @break

        @case('iniciado')
            <h1>Hola {{ $usuario->name }} a tu izquierda esta el menu inicia en la opcion DATOS PERSONALES, si es celular presiona
                "" para mostrar el menu</h1>
        @break

        @case('alto')
            <h1>Hola {{ $usuario->name }} puedes Continuar cuando Gustes</h1>
        @break

        @default
    @endswitch
@endsection
