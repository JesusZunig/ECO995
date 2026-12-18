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
{{-- @can('menu') --}}
<div class="scrollbar-sidebar">
    <div class="app-sidebar__inner">
        <ul class="vertical-nav-menu">

            <li class="app-sidebar__heading">MENU</li>

            @if (Auth::user()->permisos == 'Todos' || Auth::user()->permisos == 'Captura')
                <li>
                    <a href="{{ route('alumno.vista') }}">
                        <i class="metismenu-icon pe-7s-diamond"></i>
                        Alumnos
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>
                </li>
            @endif

            @if (Auth::user()->permisos == 'Todos')
                <li>
                    <a href="{{ route('reporte.vista') }}">
                        <i class="metismenu-icon pe-7s-diamond"></i>
                        Reportes
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>
                </li>
            @endif

            @if (Auth::user()->permisos == 'Todos')
                <li>
                    <a href="{{ route('usuario.mostrar') }}">
                        <i class="metismenu-icon pe-7s-diamond"></i>
                        Usuarios
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>
                </li>
            @endif

            {{-- <li>
                <a href="#">
                    <i class="metismenu-icon pe-7s-diamond"></i>
                    Solicitud de Empleo
                    <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                </a>
            </li> --}}
        </ul>
    </div>
</div>
{{-- @endcan --}}
