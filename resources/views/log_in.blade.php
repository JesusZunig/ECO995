<x-auth-session-status class="mb-4" :status="session('status')" />
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no">
    <meta name="description" content="plantilla base B5">
    <!-- Disable tap highlight on IE -->
    <meta name="msapplication-tap-highlight" content="no">
    <link rel="stylesheet" href="{{ asset('vendors/@@fortawesome/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ionicons-npm/css/ionicons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/linearicons-master/dist/web-font/style.css') }}">
    <link rel="stylesheet"
        href="{{ asset('vendors/pixeden-stroke-7-icon-master/pe-icon-7-stroke/dist/pe-icon-7-stroke.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Login - SRIDPE</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


    <style>
    </style>
</head>

<body>
    <div class="img-center">
        <img src="{{ asset('imagenes/Coat_of_arms_of_Nayarit.svg.png') }}" alt="ok" class="img-1" />
    </div>
    <h3>Secretaria de Seguridad y Protección Ciudadana</h3>
    <p>Iniciar Sesión para Continuar</p>

    @if (session('error'))
        <div class="alert alert-primary text-center" role="alert">
            {{ session('error') }}
        </div>
    @endif
    <form action="{{ route('login') }}"class="form-register" method="post">
        @csrf
        <div class="">
            <div class="center-form">
                <div class="col-md-6">
                    <div class="position-relative mb-3">
                        <x-input-label class="form-label" for="usuario" :value="__('Usuario')" />
                        <x-text-input id="usuario" class="block mt-1 w-full" type="usuario" name="usuario"
                            :value="old('usuario')" required autofocus autocomplete="username"
                            placeholder="Ingrese el Usuario" class="form-control" />
                        <x-input-error :messages="$errors->get('usuario')" class="mt-2" />
                    </div>
                </div>
            </div>
            <div class="center-form">
                <div class="col-md-6">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                        autocomplete="current-password" placeholder="Ingrese Su Password" class="form-control" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
            </div>
        </div>
        <br>
        <div>
            <h6 class="negro">
                Olvidaste tu contraseña? Lama al:
                <a id="numeroTelefonoLink" href="#">311-234-</a>
            </h6>
        </div>
        <div class="flex items-center justify-end mt-4">

            <x-primary-button class="ms-3 btn  btn-primary">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
    {{-- <input
          class="controls"
          type="text"
          name="nombres"
          id="nombre"
          placeholder="Usuario/Contraseña"
        />
        <input
          class="controls"
          type="password"
          name="password"
          id="password"
          placeholder="Contraseña"
        /> --}}
    {{-- <input class="mb-2 mr-2 btn btn-primary" type="submit" value="Iniciar" /> --}}
</body>

</html>
