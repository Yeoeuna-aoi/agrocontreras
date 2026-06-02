@extends('layouts.admin')

@section('page_title', 'Familias')
@section('page_subtitle', 'Parámetros')

@section('breadcrumb')
    <li class="breadcrumb-item active">Parámetros / Familias</li>
@endsection

@section('content')

<div class="card card-primary card-outline shadow-sm">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-sitemap mr-2"></i>Listado de Familias
        </h3>
        <div class="ml-auto">
            <span class="badge badge-secondary mr-2">{{ $registros->total() }} registros</span>
            <button type="button" class="btn btn-primary btn-sm" onclick="abrirNuevo()">
                <i class="fas fa-plus mr-1"></i> Nuevo
            </button>
        </div>
    </div>
    <div class="card-body">

        <div class="row mb-3 align-items-center">
            <div class="col-md-5">
                <form action="{{ route('parametros.familias.index') }}" method="GET">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                               placeholder="Buscar familia..." value="{{ $search ?? '' }}" autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            @if(!empty($search))
                                <a href="{{ route('parametros.familias.index', ['per_page' => $perPage]) }}"
                                   class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-3">
                <form action="{{ route('parametros.familias.index') }}" method="GET" id="perPageFormFamilias">
                    <input type="hidden" name="search" value="{{ $search ?? '' }}">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text">Mostrar</span></div>
                        <select name="per_page" class="form-control"
                                onchange="document.getElementById('perPageFormFamilias').submit()">
                            @foreach([10, 25, 50, 100] as $n)
                                <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append"><span class="input-group-text">por página</span></div>
                    </div>
                </form>
            </div>
        </div>

        @if(!empty($search))
            <div class="alert alert-info py-2 mb-3">
                <i class="fas fa-filter mr-1"></i>
                Filtrando: <strong>"{{ $search }}"</strong> — {{ $registros->total() }} resultado(s).
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th style="width:60px">#</th>
                        <th>CLASE</th>
                        <th>FAMILIA</th>
                        <th style="width:90px;text-align:center">ESTADO</th>
                        <th>CREADO POR</th>
                        <th>MODIFICADO POR</th>
                        <th>BAJA POR</th>
                        <th style="width:110px;text-align:center">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registros as $r)
                    <tr>
                        <td>{{ $r->FMA_ID }}</td>
                        <td>{{ $r->clase->CLS_NOMBRE ?? '—' }}</td>
                        <td><strong>{{ $r->FMA_NOMBRE }}</strong></td>
                        <td class="text-center">
                            @if($r->FMA_ESTADO == 1)
                                <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Activo</span>
                            @else
                                <span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i>Inactivo</span>
                            @endif
                        </td>
                        <td><small>{{ $r->USR_CREA ?? '—' }}</small></td>
                        <td><small>{{ $r->USR_MODI ?? '—' }}</small></td>
                        <td><small>{{ $r->USR_BAJA ?? '—' }}</small></td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm mr-1"
                                onclick="abrirEditar(
                                    {{ $r->FMA_ID }},
                                    {{ $r->CLS_ID }},
                                    '{{ addslashes($r->FMA_NOMBRE) }}',
                                    {{ $r->FMA_ESTADO }},
                                    '{{ $r->USR_CREA }}','{{ $r->FEC_CREA }}',
                                    '{{ $r->USR_MODI }}','{{ $r->FEC_MODI }}',
                                    '{{ $r->USR_BAJA }}','{{ $r->FEC_BAJA }}'
                                )" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('parametros.familias.destroy', $r->FMA_ID) }}"
                                  method="POST" class="d-inline-block form-delete">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                        data-nombre="{{ $r->FMA_NOMBRE }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x d-block mb-3 text-secondary"></i>
                            <strong>No hay familias registradas</strong>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registros->total() > 0)
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
            <small class="text-muted">
                Mostrando <strong>{{ $registros->firstItem() }}</strong>
                al <strong>{{ $registros->lastItem() }}</strong>
                de <strong>{{ $registros->total() }}</strong> registros
            </small>
            {{ $registros->appends(['search' => $search, 'per_page' => $perPage])->links() }}
        </div>
        @endif

    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="modalFamilia" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formFamilia" method="POST">
                @csrf
                <span id="metodoPut"></span>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="tituloModal"><i class="fas fa-plus mr-2"></i>Nueva Familia</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>CLASE <span class="text-danger">*</span></label>
                        <select name="CLS_ID" id="CLS_ID" class="form-control" required>
                            <option value="">Seleccionar clase...</option>
                            @foreach($clases as $c)
                                <option value="{{ $c->CLS_ID }}">{{ $c->CLS_NOMBRE }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>NOMBRE DE LA FAMILIA <span class="text-danger">*</span></label>
                        <input type="text" name="FMA_NOMBRE" id="FMA_NOMBRE"
                               class="form-control text-uppercase"
                               placeholder="Ej: ASPERSION" required maxlength="200">
                    </div>
                    <div class="form-group" id="campoEstado" style="display:none">
                        <label>ESTADO</label>
                        <select name="FMA_ESTADO" id="FMA_ESTADO" class="form-control">
                            <option value="1">Activo</option>
                            <option value="2">Inactivo</option>
                        </select>
                    </div>
                    <div id="seccionAuditoria" style="display:none">
                        <hr>
                        <h6 class="text-muted font-weight-bold"><i class="fas fa-history mr-1"></i> DATOS DE AUDITORÍA</h6>
                        <div class="row">
                            <div class="col-md-6"><label class="small text-muted">Usuario Creación</label><input type="text" id="aud_usr_crea" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-6"><label class="small text-muted">Fecha Creación</label><input type="text" id="aud_fec_crea" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-6 mt-2"><label class="small text-muted">Usuario Modificación</label><input type="text" id="aud_usr_modi" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-6 mt-2"><label class="small text-muted">Fecha Modificación</label><input type="text" id="aud_fec_modi" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-6 mt-2"><label class="small text-muted">Usuario Baja</label><input type="text" id="aud_usr_baja" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-6 mt-2"><label class="small text-muted">Fecha Baja</label><input type="text" id="aud_fec_baja" class="form-control form-control-sm" readonly></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-1"></i> Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function abrirNuevo() {
    document.getElementById('tituloModal').innerHTML = '<i class="fas fa-plus mr-2"></i>Nueva Familia';
    document.getElementById('formFamilia').action = '{{ route("parametros.familias.store") }}';
    document.getElementById('metodoPut').innerHTML = '';
    document.getElementById('FMA_NOMBRE').value = '';
    document.getElementById('CLS_ID').value = '';
    document.getElementById('campoEstado').style.display = 'none';
    document.getElementById('seccionAuditoria').style.display = 'none';
    $('#modalFamilia').modal('show');
}
function abrirEditar(id, clsId, nombre, estado, usrCrea, fecCrea, usrModi, fecModi, usrBaja, fecBaja) {
    document.getElementById('tituloModal').innerHTML = '<i class="fas fa-edit mr-2"></i>Editar Familia';
    document.getElementById('formFamilia').action = '/parametros/familias/' + id;
    document.getElementById('metodoPut').innerHTML = '@method("PUT")';
    document.getElementById('CLS_ID').value = clsId;
    document.getElementById('FMA_NOMBRE').value = nombre;
    document.getElementById('FMA_ESTADO').value = estado;
    document.getElementById('campoEstado').style.display = 'block';
    document.getElementById('seccionAuditoria').style.display = 'block';
    document.getElementById('aud_usr_crea').value = usrCrea || '—';
    document.getElementById('aud_fec_crea').value = fecCrea || '—';
    document.getElementById('aud_usr_modi').value = usrModi || '—';
    document.getElementById('aud_fec_modi').value = fecModi || '—';
    document.getElementById('aud_usr_baja').value = usrBaja || '—';
    document.getElementById('aud_fec_baja').value = fecBaja || '—';
    $('#modalFamilia').modal('show');
}
$(document).on('click', '.btn-delete', function () {
    var $form  = $(this).closest('form');
    var nombre = $(this).data('nombre');
    Swal.fire({
        title: '¿Eliminar registro?',
        html: '<strong>"' + nombre + '"</strong><br><small class="text-danger">Esta acción no se puede deshacer.</small>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e3342f',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash mr-1"></i> Sí, eliminar',
        cancelButtonText:  '<i class="fas fa-times mr-1"></i> Cancelar',
        reverseButtons: true,
    }).then(function (result) {
        if (result.isConfirmed) $form[0].submit();
    });
});
document.querySelectorAll('.text-uppercase').forEach(el => {
    el.addEventListener('input', function() { this.value = this.value.toUpperCase(); });
});
</script>
@endpush
