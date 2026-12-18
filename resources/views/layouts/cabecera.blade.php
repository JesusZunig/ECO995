<div class="app-header__logo"> <!--esconder y mostrar menu-->
    <div class="logo-src"></div>
    <div class="header__pane ms-auto">
        <div>
            <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                <span class="hamburger-box">
                    <span class="hamburger-inner"></span>
                </span>
            </button>
        </div>
    </div>
</div>
<div class="app-header__mobile-menu">
    <div>
        <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
            <span class="hamburger-box">
                <span class="hamburger-inner"></span>
            </span>
        </button>
    </div>
</div>
<div class="app-header__menu">
    <span>
        <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
            <span class="btn-icon-wrapper">
                <i class="fa fa-ellipsis-v fa-w-6"></i>
            </span>
        </button>
    </span>
</div>
<div class="app-header__content"> <!-- barra de menu superior -->

    <div class="app-header-left">
        <!-- AQUI VA EL CONTENIDO QUE QUEREMOS QUE APAREZCA A LA IZQUIERDA -->
    </div>
    <div class="app-header-right">

        <div class="header-btn-lg pe-0">
            <div class="widget-content p-0">
                <div class="widget-content-wrapper">
                    <div class="widget-content-left">
                        <div class="btn-group">
                            <a data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="p-0 btn">
                                <img width="42" class="rounded-circle" src="{{ asset('/imagenes/SinUser.png') }}"
                                    alt="FotoUser">
                                <i class="fa fa-angle-down ms-2 opacity-8"></i>
                            </a>
                            {{--  <a data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="p-0 btn">
                                @if (Session::has('img'))
                                    <img width="42" class="rounded-circle"
                                        src="{{ asset('user-img/' . Session::get('img')) }}" alt="FotoUser">
                                @else
                                    <img width="42" class="rounded-circle"
                                        src="{{ asset('images/avatars/SinUser.png') }}" alt="FotoUser">
                                @endif
                                <i class="fa fa-angle-down ms-2 opacity-8"></i>
                            </a> --}}
                            <div tabindex="-1" role="menu" aria-hidden="true"
                                class="rm-pointers dropdown-menu-lg dropdown-menu dropdown-menu-right">
                                <div class="dropdown-menu-header">
                                    <div class="dropdown-menu-header-inner bg-info">
                                        <div class="menu-header-image opacity-2"
                                            style="background-image: url('{{ asset('images/dropdown-header/abstract2.jpg') }}');">
                                        </div>
                                        <div class="menu-header-content text-start">
                                            <div class="widget-content p-0">
                                                <div class="widget-content-wrapper">
                                                    {{-- <div class="widget-content-left me-3">
                                                        @if (Session::has('img'))
                                                            <img width="42" class="rounded-circle"
                                                                src="{{ asset('user-img/' . Session::get('img')) }}"
                                                                alt="2">
                                                        @else
                                                            <img width="42" class="rounded-circle"
                                                                src="{{ asset('images/avatars/SinUser.png') }}"
                                                                alt="2">
                                                        @endif
                                                    </div> --}}
                                                    <div class="widget-content-left">
                                                        <div class="widget-heading">{{ Auth::user()->name }}</div>
                                                        <div class="widget-subheading opacity-8">
                                                            {{ Auth::user()->email }}</div>
                                                    </div>
                                                    <div class="widget-content-right me-2">
                                                        <form method="POST" action="{{ route('logout') }}">
                                                            @csrf
                                                            <button class="mb-2 mr-2 btn-pill btn btn-danger"
                                                                id="salirTotal" name="salirTotal" type="submit">CERRAR
                                                                SESIÓN</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--  <div class="scroll-area-xs" style="height: 150px;">
                                    <div class="scrollbar-container ps">
                                        <ul class="list-group list-group-flush">
                                        
                                            <li class="list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">DEPENDENCIA</div>
                                                            <div class="widget-subheading">PLACEHOLDER</div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                            <div class="widget-heading">ADSCRIPCIÓN</div>
                                                            <div class="widget-subheading">PLACEHOLDER</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                          
                                            <li class="list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">CORREO</div>
                                                            <div class="widget-subheading">{{ Auth::user()->email }}
                                                            </div>
                                                        </div>

                                                        <div class="widget-content-right">
                                                            <div class="widget-heading">CUENTA</div>
                                                            <div class="widget-subheading"><a href="#">PERFIL DE
                                                                    USUARIO</a></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    {{-- <div class="widget-content-left  ms-3 header-user-info">
                        <div class="widget-heading"> {{ Auth::user()->name }}</div>
                        <div class="widget-subheading"> PLACEHOLDER</div>
                    </div> --}}
                </div>
            </div>
        </div>

    </div>
</div>
