@extends('layouts.admin')

@section('title', 'Inicio')
@section('page_title', 'Panel de Control')
@section('page_subtitle', 'AgroContreras')

@section('content')

@php
    $totalGrupos      = \App\Models\Grupo::count();
    $activosGrupos    = \App\Models\Grupo::where('GRP_ESTADO', 1)->count();

    $totalClases      = \App\Models\Clase::count();
    $activosClases    = \App\Models\Clase::where('CLS_ESTADO', 1)->count();

    $totalFamilias    = \App\Models\Familia::count();
    $activasFamilias  = \App\Models\Familia::where('FMA_ESTADO', 1)->count();

    $totalUnidades    = \App\Models\UnidadMedida::count();

    $totalIngredientes = \App\Models\Ingrediente::count();

    $totalProductos   = \App\Models\Producto::count();
    $activosProductos = \App\Models\Producto::where('PRD_ESTADO', 1)->count();
    $inactivosProductos = $totalProductos - $activosProductos;

    $totalProveedores   = \App\Models\Proveedor::count();
    $activosProveedores = \App\Models\Proveedor::where('PRV_ESTADO', 1)->count();

    $ultimosProductos  = \App\Models\Producto::with(['grupo', 'clase', 'familia', 'unidadMedida'])
                            ->orderByDesc('PRD_ID')->take(5)->get();
    $ultimosProveedores = \App\Models\Proveedor::orderByDesc('PRV_ID')->take(5)->get();
@endphp

{{-- ═══════════ TARJETAS PRINCIPALES ═══════════ --}}
<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $totalProductos }}</h3>
                <p>Productos en Catálogo</p>
            </div>
            <div class="icon"><i class="fas fa-boxes"></i></div>
            <a href="{{ route('productos.index') }}" class="small-box-footer">
                Ver catálogo <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $activosProductos }}</h3>
                <p>Productos Activos</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <a href="{{ route('productos.index') }}" class="small-box-footer">
                Ver activos <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalProveedores }}</h3>
                <p>Proveedores</p>
            </div>
            <div class="icon"><i class="fas fa-truck"></i></div>
            <a href="{{ route('proveedores.index') }}" class="small-box-footer">
                Ver proveedores <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $inactivosProductos }}</h3>
                <p>Productos Inactivos</p>
            </div>
            <div class="icon"><i class="fas fa-ban"></i></div>
            <a href="{{ route('productos.index') }}" class="small-box-footer">
                Revisar <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>

{{-- ═══════════ TARJETAS PARÁMETROS ═══════════ --}}
<div class="row mb-4">
    <div class="col-12">
        <p class="text-muted font-weight-bold text-uppercase mb-2" style="font-size:0.75rem; letter-spacing:1px;">
            <i class="fas fa-cog mr-1"></i> Parámetros del sistema
        </p>
    </div>

    <div class="col-lg col-md-4 col-6 mb-2">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-info"><i class="fas fa-layer-group"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Grupos</span>
                <span class="info-box-number">{{ $totalGrupos }}</span>
                <div class="progress"><div class="progress-bar bg-info" style="width: {{ $totalGrupos ? ($activosGrupos/$totalGrupos)*100 : 0 }}%"></div></div>
                <span class="progress-description"><small>{{ $activosGrupos }} activos</small></span>
            </div>
        </div>
    </div>

    <div class="col-lg col-md-4 col-6 mb-2">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-success"><i class="fas fa-tags"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Clases</span>
                <span class="info-box-number">{{ $totalClases }}</span>
                <div class="progress"><div class="progress-bar bg-success" style="width: {{ $totalClases ? ($activosClases/$totalClases)*100 : 0 }}%"></div></div>
                <span class="progress-description"><small>{{ $activosClases }} activas</small></span>
            </div>
        </div>
    </div>

    <div class="col-lg col-md-4 col-6 mb-2">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-warning"><i class="fas fa-sitemap"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Familias</span>
                <span class="info-box-number">{{ $totalFamilias }}</span>
                <div class="progress"><div class="progress-bar bg-warning" style="width: {{ $totalFamilias ? ($activasFamilias/$totalFamilias)*100 : 0 }}%"></div></div>
                <span class="progress-description"><small>{{ $activasFamilias }} activas</small></span>
            </div>
        </div>
    </div>

    <div class="col-lg col-md-4 col-6 mb-2">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-primary"><i class="fas fa-ruler-combined"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Unidades</span>
                <span class="info-box-number">{{ $totalUnidades }}</span>
                <div class="progress"><div class="progress-bar bg-primary" style="width:100%"></div></div>
                <span class="progress-description"><small>unidades de medida</small></span>
            </div>
        </div>
    </div>

    <div class="col-lg col-md-4 col-6 mb-2">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-danger"><i class="fas fa-flask"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Ingredientes</span>
                <span class="info-box-number">{{ $totalIngredientes }}</span>
                <div class="progress"><div class="progress-bar bg-danger" style="width:100%"></div></div>
                <span class="progress-description"><small>ingredientes activos</small></span>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════ TABLAS RECIENTES ═══════════ --}}
<div class="row">

    {{-- Últimos Productos --}}
    <div class="col-md-7">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-boxes mr-2"></i>Últimos Productos Registrados
                </h3>
                <div class="ml-auto">
                    <a href="{{ route('productos.index') }}" class="btn btn-outline-primary btn-sm">
                        Ver todos <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>CÓDIGO</th>
                            <th>DENOMINACIÓN</th>
                            <th>GRUPO</th>
                            <th>UNIDAD</th>
                            <th class="text-center">ESTADO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ultimosProductos as $p)
                        <tr>
                            <td><code class="text-primary">{{ $p->PRD_CODIGO }}</code></td>
                            <td>{{ Str::limit($p->PRD_DENOMINACION, 30) }}</td>
                            <td><small>{{ $p->grupo->GRP_NOMBRE ?? '—' }}</small></td>
                            <td><small>{{ $p->unidadMedida->UMD_NOMBRE ?? '—' }}</small></td>
                            <td class="text-center">
                                @if($p->PRD_ESTADO == 1)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Inactivo</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                <i class="fas fa-inbox mr-1"></i> Sin productos registrados
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-muted">
                <small>
                    <i class="fas fa-check-circle text-success mr-1"></i>{{ $activosProductos }} activos &nbsp;·&nbsp;
                    <i class="fas fa-times-circle text-danger mr-1"></i>{{ $inactivosProductos }} inactivos
                    &nbsp;·&nbsp; Total: <strong>{{ $totalProductos }}</strong>
                </small>
            </div>
        </div>
    </div>

    {{-- Últimos Proveedores --}}
    <div class="col-md-5">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-truck mr-2"></i>Últimos Proveedores
                </h3>
                <div class="ml-auto">
                    <a href="{{ route('proveedores.index') }}" class="btn btn-outline-warning btn-sm">
                        Ver todos <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>RUC</th>
                            <th>RAZÓN SOCIAL</th>
                            <th class="text-center">ESTADO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ultimosProveedores as $v)
                        <tr>
                            <td><code>{{ $v->PRV_RUC ?? '—' }}</code></td>
                            <td>{{ Str::limit($v->PRV_RAZON_SOCIAL, 25) }}</td>
                            <td class="text-center">
                                @if($v->PRV_ESTADO == 1)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Inactivo</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">
                                <i class="fas fa-inbox mr-1"></i> Sin proveedores
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-muted">
                <small>
                    <i class="fas fa-check-circle text-success mr-1"></i>{{ $activosProveedores }} activos
                    &nbsp;·&nbsp; Total: <strong>{{ $totalProveedores }}</strong>
                </small>
            </div>
        </div>

        {{-- Accesos rápidos --}}
        <div class="card card-outline card-secondary shadow-sm">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-bolt mr-2"></i>Accesos Rápidos
                </h3>
            </div>
            <div class="card-body py-2">
                <div class="row g-2">
                    <div class="col-6 mb-2">
                        <a href="{{ route('productos.index') }}" class="btn btn-primary btn-block btn-sm">
                            <i class="fas fa-plus mr-1"></i> Nuevo Producto
                        </a>
                    </div>
                    <div class="col-6 mb-2">
                        <a href="{{ route('proveedores.index') }}" class="btn btn-warning btn-block btn-sm">
                            <i class="fas fa-plus mr-1"></i> Nuevo Proveedor
                        </a>
                    </div>
                    <div class="col-6 mb-2">
                        <a href="{{ route('parametros.grupos.index') }}" class="btn btn-info btn-block btn-sm">
                            <i class="fas fa-layer-group mr-1"></i> Grupos
                        </a>
                    </div>
                    <div class="col-6 mb-2">
                        <a href="{{ route('parametros.ingredientes.index') }}" class="btn btn-danger btn-block btn-sm">
                            <i class="fas fa-flask mr-1"></i> Ingredientes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════ PIE ═══════════ --}}
<div class="callout callout-info">
    <h5><i class="fas fa-seedling mr-2 text-success"></i>AgroContreras — Sistema de Gestión Agrícola</h5>
    <p class="mb-0 text-muted">
        <strong>{{ $totalProductos }}</strong> productos &nbsp;·&nbsp;
        <strong>{{ $totalProveedores }}</strong> proveedores &nbsp;·&nbsp;
        <strong>{{ $totalGrupos }}</strong> grupos /
        <strong>{{ $totalClases }}</strong> clases /
        <strong>{{ $totalFamilias }}</strong> familias &nbsp;·&nbsp;
        <i class="far fa-clock mr-1"></i>Actualizado: <strong>{{ now()->format('d/m/Y H:i') }}</strong>
    </p>
</div>

@endsection
