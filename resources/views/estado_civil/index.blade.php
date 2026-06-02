@extends('layouts.admin')

@section('title', 'Estado Civil')
@section('page_title', 'Estado Civil')
@section('page_subtitle', 'Listado')

@section('breadcrumb')
    <li class="breadcrumb-item active">Estado Civil</li>
@endsection

@section('content')
<div class="card card-primary card-outline shadow-sm">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-list-alt mr-2"></i>Listado de Estados Civiles
        </h3>
        <div class="ml-auto">
            <span class="badge badge-secondary mr-2">{{ $estadoCiviles->total() }} registros</span>
            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalCrear">
                <i class="fas fa-plus mr-1"></i> Nuevo
            </button>
        </div>
    </div>
    <div class="card-body">

        {{-- Barra de búsqueda + controles --}}
        <div class="row mb-3 align-items-center">
            <div class="col-md-5">
                <form action="{{ route('estado_civil.index') }}" method="GET" id="searchForm"
                      class="{{ !empty($search) ? 'search-active' : '' }}">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="input-group">
                        <input type="text" name="search" id="searchInput" class="form-control"
                            placeholder="Buscar por descripción..."
                            value="{{ $search ?? '' }}" autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit" title="Buscar">
                                <i class="fas fa-search"></i>
                            </button>
                            @if(!empty($search))
                                <a href="{{ route('estado_civil.index', ['per_page' => $perPage]) }}"
                                   class="btn btn-outline-secondary" title="Limpiar búsqueda">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-3">
                <form action="{{ route('estado_civil.index') }}" method="GET" id="perPageForm">
                    <input type="hidden" name="search" value="{{ $search ?? '' }}">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Mostrar</span>
                        </div>
                        <select name="per_page" class="form-control per-page-select"
                                onchange="document.getElementById('perPageForm').submit()">
                            @foreach([10, 25, 50, 100] as $n)
                                <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text">por página</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if(!empty($search))
            <div class="alert alert-info alert-sm py-2 mb-3">
                <i class="fas fa-filter mr-1"></i>
                Filtrando por: <strong>"{{ $search }}"</strong> —
                {{ $estadoCiviles->total() }} resultado(s) encontrado(s).
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th style="width:60px;">ID</th>
                        <th>Descripción</th>
                        <th style="width:110px; text-align:center;">Estado</th>
                        <th style="width:190px;">Fecha de Registro</th>
                        <th style="width:160px; text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($estadoCiviles as $ec)
                    <tr>
                        <td class="text-muted">{{ $ec->ETC_ID }}</td>
                        <td><strong>{{ $ec->ETC_DESCRIPCION }}</strong></td>
                        <td class="text-center">
                            @if($ec->ETC_ESTADO == 1)
                                <span class="badge badge-success badge-estado">
                                    <i class="fas fa-check-circle mr-1"></i>Activo
                                </span>
                            @else
                                <span class="badge badge-danger badge-estado">
                                    <i class="fas fa-times-circle mr-1"></i>Inactivo
                                </span>
                            @endif
                        </td>
                        <td>
                            <i class="far fa-calendar-alt text-muted mr-1"></i>
                            {{ $ec->ETC_FECHAREG }}
                        </td>
                        <td class="text-center">
                            {{-- Botón Editar --}}
                            <button type="button"
                                class="btn btn-warning btn-sm btn-editar"
                                data-toggle="modal"
                                data-target="#modalEditar"
                                data-id="{{ $ec->ETC_ID }}"
                                data-descripcion="{{ $ec->ETC_DESCRIPCION }}"
                                data-estado="{{ $ec->ETC_ESTADO }}"
                                title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            {{-- Botón Eliminar --}}
                            <form action="{{ route('estado_civil.destroy', $ec->ETC_ID) }}"
                                  method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="btn btn-danger btn-sm btn-delete-modal"
                                        data-nombre="{{ $ec->ETC_DESCRIPCION }}"
                                        title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x d-block mb-3 text-secondary"></i>
                            <strong>No se encontraron registros</strong>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($estadoCiviles->total() > 0)
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
            <small class="text-muted">
                Mostrando <strong>{{ $estadoCiviles->firstItem() }}</strong>
                al <strong>{{ $estadoCiviles->lastItem() }}</strong>
                de <strong>{{ $estadoCiviles->total() }}</strong> registros
            </small>
            {{ $estadoCiviles->appends(['search' => $search, 'per_page' => $perPage])->links() }}
        </div>
        @endif

    </div>
</div>

{{-- ===================== MODAL CREAR ===================== --}}
<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('estado_civil.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Nuevo Estado Civil</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Descripción <span class="text-danger">*</span></label>
                        <input type="text" name="ETC_DESCRIPCION" class="form-control"
                               placeholder="Ej: Soltero, Casado, Divorciado..." maxlength="60" required autofocus>
                    </div>
                    <div class="form-group mb-0">
                        <label>Estado <span class="text-danger">*</span></label>
                        <select name="ETC_ESTADO" class="form-control" required>
                            <option value="1" selected>Activo</option>
                            <option value="2">Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== MODAL EDITAR ===================== --}}
<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditar" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Editar Estado Civil</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Descripción <span class="text-danger">*</span></label>
                        <input type="text" name="ETC_DESCRIPCION" id="editDescripcion"
                               class="form-control" maxlength="60" required>
                    </div>
                    <div class="form-group mb-0">
                        <label>Estado <span class="text-danger">*</span></label>
                        <select name="ETC_ESTADO" id="editEstado" class="form-control" required>
                            <option value="1">Activo</option>
                            <option value="2">Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).on('click', '.btn-editar', function () {
    var id          = $(this).data('id');
    var descripcion = $(this).data('descripcion');
    var estado      = $(this).data('estado');

    $('#formEditar').attr('action', '/estado_civil/' + id);
    $('#editDescripcion').val(descripcion);
    $('#editEstado').val(estado);
});
</script>
@endpush
