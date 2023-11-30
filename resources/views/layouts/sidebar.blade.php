<!-- ========== App Menu ========== -->
@php
    // dd(session()->all());
    $listRoles = auth()
        ->user()
        ->roles->pluck('nombre_rol')
        ->toArray();


@endphp


<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="{{ route('home') }}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ url('assets/logo/logo_azul_sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ url('assets/logo/logo_posgrado_azul.png') }}" alt="" height="50">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="{{ route('home') }}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ url('assets/logo/logo_blanco_sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ url('assets/logo/logo_posgrado_blanco.png') }}" alt="" height="50">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('home') }}" aria-expanded="false">
                        <i class="mdi mdi-home"></i> <span data-key="t-inicio">Inicio</span>
                    </a>
                </li>
                @if (in_array('admin', $listRoles) || in_array('activos', $listRoles))
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarDashboards" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarDashboards">
                            <i class="mdi mdi-school"></i> <span data-key="t-institucional">Institucional</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarDashboards">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('sedes.index') }}" class="nav-link" data-key="t-sedes"> Sedes </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('personas.index') }}" class="nav-link" data-key="t-personal">
                                        Personal
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>
                @endif

                @if (in_array('admin', $listRoles) || in_array('activos', $listRoles))
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#configuracion" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="configuracion">
                            <i class=" mdi mdi-cog
                        "></i>
                            <span data-key="t-configuracion"> Configuración</span>
                        </a>
                        <div class="collapse menu-dropdown" id="configuracion">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('partidas.index') }}" class="nav-link"
                                        data-key="t-clasificadores presupuestarios"> Clasificadores Presupuestarios </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('proveedores.index') }}" class="nav-link"
                                        data-key="t-proveedores">
                                        Proveedores
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('proyectos.index') }}" class="nav-link" data-key="t-proyectos">
                                        Proyectos
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('categorias.index') }}" class="nav-link" data-key="t-categorias">
                                        Categorias
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                @if (in_array('admin', $listRoles) || in_array('activos', $listRoles) || in_array('personal', $listRoles))
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#activos" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="activos">
                            <i class="mdi mdi-home-city"></i>
                            {{-- <i class="mdi mdi-clipboard-text-search"></i> --}}

                            <span data-key="t-activos fijos"> Activos Fijos</span>
                        </a>
                        <div class="collapse menu-dropdown" id="activos">

                            <ul class="nav nav-sm flex-column">
                                @if (in_array('admin', $listRoles) || in_array('activos', $listRoles))
                                    <li class="nav-item">
                                        <a href="{{ route('activos-fijos.index') }}" class="nav-link"
                                            data-key="t-gestion">
                                            Administración </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('asignacion-activos-fijos.index') }}" class="nav-link"
                                            data-key="t-asignaciones"> Asignaciones
                                        </a>
                                    </li>
                                @endif

                                @if (in_array('personal', $listRoles))

                                <li class="nav-item">
                                    <a href="{{ route('movimiento-activos-fijos.index') }}" class="nav-link"
                                        data-key="t-movimientos"> Movimientos
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('inventario-activos-fijos.index') }}" class="nav-link"
                                        data-key="t-mis-activos-fijos"> Mis Activos Fijos
                                    </a>
                                </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                @endif

                @if (in_array('admin', $listRoles) || in_array('almacen', $listRoles) || in_array('personal', $listRoles))
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#almacenes" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="almacenes">
                            <i class="mdi mdi-storefront-outline"></i>
                            <span data-key="t-almacenes"> Almacenes</span>
                        </a>
                        <div class="collapse menu-dropdown" id="almacenes">
                            <ul class="nav nav-sm flex-column">

                                @if (in_array('admin', $listRoles) || in_array('almacen', $listRoles))
                                    <li class="nav-item">
                                        <a href="{{ route('insumos-almacen.index') }}" class="nav-link"
                                            data-key="t-gestion">
                                            Administrar Almacen </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('salidas-almacen.index') }}" class="nav-link"
                                            data-key="t-control">
                                            Asiganción de Bienes Fungibles
                                        </a>
                                    </li>
                                @endif

                                @if (in_array('personal', $listRoles))

                                    <li class="nav-item">
                                        <a href="{{ route('inventario-insumos.index') }}" class="nav-link"
                                            data-key="t-control">
                                            Mis Bienes Fungibles
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                @endif


                @if (in_array('admin', $listRoles) )
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#seguridad" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="seguridad">
                            <i class="mdi mdi-security"></i> <span data-key="t-seguridad"> Seguridad</span>
                        </a>
                        <div class="collapse menu-dropdown" id="seguridad">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('usuarios.index') }}" class="nav-link" data-key="t-usuario">
                                        Usuarios </a>
                                </li>

                                {{-- <li class="nav-item">
                                <a href="{{ route('dev') }}" class="nav-link" data-key="t-roles">
                                    Roles
                                </a>
                            </li> --}}

                            </ul>
                        </div>
                    </li>
                @endif

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
