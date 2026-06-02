<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <li class="nav-header">NAVEGACIÓN PRINCIPAL</li>

        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
            </a>
        </li>

        <li class="nav-header">MÓDULOS</li>

        {{-- Configuración General --}}
        <li class="nav-item {{ Request::routeIs('medio_pago.*','estado_civil.*','tipo-comprobante.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::routeIs('medio_pago.*','estado_civil.*','tipo-comprobante.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-cogs"></i>
                <p>Configuración General <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview"
                style="display:{{ Request::routeIs('medio_pago.*','estado_civil.*','tipo-comprobante.*') ? 'block' : 'none' }};">
                <li class="nav-item">
                    <a href="{{ route('medio_pago.index') }}"
                       class="nav-link {{ Request::routeIs('medio_pago.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Medios de Pago</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('estado_civil.index') }}"
                       class="nav-link {{ Request::routeIs('estado_civil.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Estado Civil</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('tipo-comprobante.index') }}"
                       class="nav-link {{ Request::routeIs('tipo-comprobante.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Tipo Comprobante</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- Parámetros --}}
        <li class="nav-item {{ Request::routeIs('parametros.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::routeIs('parametros.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-sliders-h"></i>
                <p>Parámetros <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview"
                style="display:{{ Request::routeIs('parametros.*') ? 'block' : 'none' }};">
                <li class="nav-item">
                    <a href="{{ route('parametros.grupos.index') }}"
                       class="nav-link {{ Request::routeIs('parametros.grupos.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Grupos</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('parametros.clases.index') }}"
                       class="nav-link {{ Request::routeIs('parametros.clases.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Clases</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('parametros.familias.index') }}"
                       class="nav-link {{ Request::routeIs('parametros.familias.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Familias</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('parametros.unidades.index') }}"
                       class="nav-link {{ Request::routeIs('parametros.unidades.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Unidades de Medida</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('parametros.ingredientes.index') }}"
                       class="nav-link {{ Request::routeIs('parametros.ingredientes.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Ingredientes</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- Catálogo --}}
        <li class="nav-item {{ Request::routeIs('proveedores.*','productos.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::routeIs('proveedores.*','productos.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-book-open"></i>
                <p>Catálogo <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview"
                style="display:{{ Request::routeIs('proveedores.*','productos.*') ? 'block' : 'none' }};">
                <li class="nav-item">
                    <a href="{{ route('proveedores.index') }}"
                       class="nav-link {{ Request::routeIs('proveedores.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Proveedores</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('productos.index') }}"
                       class="nav-link {{ Request::routeIs('productos.*') ? 'active' : '' }}">
                        <i class="far fa-dot-circle nav-icon"></i>
                        <p>Productos</p>
                    </a>
                </li>
            </ul>
        </li>

    </ul>
</nav>
