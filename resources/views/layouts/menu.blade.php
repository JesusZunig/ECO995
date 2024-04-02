<div class="app-header__logo">
    <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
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
@can('menu')
    <div class="scrollbar-sidebar">
        <div class="app-sidebar__inner">
            <ul class="vertical-nav-menu">

                <li class="app-sidebar__heading">Solicitud de Empleo</li>

                <li>
                    <a href="#">
                        <i class="metismenu-icon pe-7s-diamond"></i>
                        Solicitud de Empleo
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>

                    <!-- MENU DE 1 OPCION -->
                    <ul>
                        @can('Datos Personales')
                            <li>
                                <a href="{{ route('datosPersonales.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Datos Personales
                                </a>
                            </li>
                        @endcan
                        @can('Documentacion')
                            <li>
                                <a href="{{ route('documentacion.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Documentación
                                </a>
                            </li>
                        @endcan
                        @can('Salud y Habitos')
                            <li>
                                <a href="{{ route('salud.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Estado de Salud y Hábitos Personales
                                </a>
                            </li>
                        @endcan
                        @can('Domicilio')
                            <li>
                                <a href="{{ route('Domicilio.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Domicilio
                                </a>
                            </li>
                        @endcan
                        @can('Domicilio Fiscal')
                            <li>
                                <a href="{{ route('DomicilioFiscal.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Domicilio Fiscal
                                </a>
                            </li>
                        @endcan
                        @can('Contacto')
                            <li>
                                <a href="{{ route('contacto.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Contacto
                                </a>
                            </li>
                        @endcan
                        @can('Familiares')
                            <li>
                                <a href="{{ route('Familiares.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Familiares
                                </a>
                            </li>
                        @endcan
                        @can('Escolaridad')
                            <li>
                                <a href="{{ route('Escolaridad.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Escolaridad
                                </a>
                            </li>
                        @endcan
                        @can('Idiomas')
                            <li>
                                <a href="{{ route('Idiomas.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Idiomas
                                </a>
                            </li>
                        @endcan
                        @can('Habilidades')
                            <li>
                                <a href="{{ route('Habilidades.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Habilidades
                                </a>
                            </li>
                        @endcan
                        @can('Empleos Anteriores')
                            <li>
                                <a href="{{ route('empleos.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Empleo Anterior
                                </a>
                            </li>
                        @endcan
                        @can('Referencias Personales')
                            <li>
                                <a href="{{ route('Referencias.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Referencias Personales
                                </a>
                            </li>
                        @endcan
                        @can('Fuerzas Armadas')
                            <li>
                                <a href="{{ route('Fuerzas.create') }}">
                                    <i class="metismenu-icon"></i>
                                    Fuerzas Armadas
                                </a>
                            </li>
                        @endcan
                    </ul>

                </li>

            </ul>
        </div>
    </div>
@endcan
