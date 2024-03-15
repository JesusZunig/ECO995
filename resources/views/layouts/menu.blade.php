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
                        <li>
                            <a href="{{url('/dashboard')}}">
                                <i class="metismenu-icon"></i>
                                Datos Personales
                            </a>
                        </li>
                        <li>
                            <a href="{{url('/documentacion')}}">
                                <i class="metismenu-icon"></i>
                                Documentación
                            </a>
                        </li>
                        <li>
                        <a href="{{url('/salud')}}">
                            <i class="metismenu-icon"></i>
                            Estado de Salud y Hábitos Personales 
                        </a>
                        </li>
                        <li>
                            <a href="{{url('/domicilio')}}">
                                <i class="metismenu-icon"></i>
                                Domicilio
                            </a>
                        </li>
                        <li>
                            <a href="{{url('/contacto')}}">
                                <i class="metismenu-icon"></i>
                                Contacto
                            </a>
                        </li>
                        <li>
                            <a href="{{url('/familiares')}}">
                                <i class="metismenu-icon"></i>
                                Familiares
                            </a>
                        </li>
                    <li>
                        <a href="{{url('/escolaridad')}}">
                            <i class="metismenu-icon"></i>
                            Escolaridad
                        </a>
                    </li>
                    <li>
                        <a href="{{url('/idiomas')}}">
                            <i class="metismenu-icon"></i>
                            Idiomas
                        </a>
                    </li>
                    <li>
                        <a href="{{url('/habilidades')}}">
                            <i class="metismenu-icon"></i>
                            Habilidades
                        </a>
                    </li>
                    <li>
                        <a href="{{url('/empleo_anterior')}}">
                            <i class="metismenu-icon"></i>
                            Empleo Anterior
                        </a>
                    </li>
                    <li>
                        <a href="{{url('/referencias')}}">
                            <i class="metismenu-icon"></i>
                            Referencias Personales 
                        </a>
                    </li>
                    <li>
                        <a href="{{url('/fuerzas_armadas')}}">
                            <i class="metismenu-icon"></i>
                            Fuerzas Armadas 
                        </a>
                    </li>
                    </ul>
                    
                </li>

            </ul>
        </div>
    </div>
@endcan

