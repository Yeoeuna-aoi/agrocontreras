@extends('layouts.admin')

@section('page_title', 'Grupos')
@section('page_subtitle', 'Parámetros')

@section('breadcrumb')
    <li class="breadcrumb-item active">Parámetros / Grupos</li>
@endsection

@section('content')

<div class="card card-primary card-outline shadow-sm">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-layer-group mr-2"></i>Listado de Grupos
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
                <form action="{{ route('parametros.grupos.index') }}" method="GET">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                               placeholder="Buscar grupo..." value="{{ $search ?? '' }}" autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            @if(!empty($search))
                                <a href="{{ route('parametros.grupos.index', ['per_page' => $perPage]) }}"
                                   class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-3">
                <form action="{{ route('parametros.grupos.index') }}" method="GET" id="perPageFormGrupos">
                    <input type="hidden" name="search" value="{{ $search ?? '' }}">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text">Mostrar</span></div>
                        <select name="per_page" class="form-control"
                                onchange="document.getElementById('perPageFormGrupos').submit()">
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
                        <th style="width:60px">CÓD.</th>
                        <th>NOMBRE</th>
                        <th style="width:130px">TIPO</th>
                        <th style="width:110px;text-align:center">CONTINUIDAD</th>
                        <th style="width:90px;text-align:center">VIGENCIA</th>
                        <th style="width:90px;text-align:center">ESTADO</th>
                        <th>CREADO POR</th>
                        <th>MODIFICADO POR</th>
                        <th style="width:110px;text-align:center">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registros as $r)
                    <tr>
                        <td><code>{{ str_pad($r->GRP_CODIGO, 2, '0', STR_PAD_LEFT) }}</code></td>
                        <td><strong>{{ $r->GRP_NOMBRE }}</strong></td>
                        <td>{{ $r->GRP_TIPO ?: '—' }}</td>
                        <td class="text-center">
                            @if(($r->GRP_CONTINUIDAD ?? 'NO') === 'SI')
                                <span class="badge badge-info">SI</span>
                            @else
                                <span class="badge badge-secondary">NO</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if(($r->GRP_VIGENCIA ?? 'NO') === 'SI')
                                <span class="badge badge-success">SI</span>
                            @else
                                <span class="badge badge-secondary">NO</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($r->GRP_ESTADO == 1)
                                <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Activo</span>
                            @else
                                <span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i>Inactivo</span>
                            @endif
                        </td>
                        <td><small>{{ $r->USR_CREA ?? '—' }}</small></td>
                        <td><small>{{ $r->USR_MODI ?? '—' }}</small></td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm mr-1"
                                onclick="abrirEditar(
                                    {{ $r->GRP_ID }},
                                    '{{ addslashes($r->GRP_NOMBRE) }}',
                                    '{{ addslashes($r->GRP_TIPO ?? '') }}',
                                    '{{ $r->GRP_CONTINUIDAD ?? 'NO' }}',
                                    '{{ $r->GRP_VIGENCIA ?? 'NO' }}',
                                    {{ $r->GRP_ESTADO }},
                                    '{{ $r->USR_CREA }}','{{ $r->FEC_CREA }}',
                                    '{{ $r->USR_MODI }}','{{ $r->FEC_MODI }}',
                                    '{{ $r->USR_BAJA }}','{{ $r->FEC_BAJA }}'
                                )" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('parametros.grupos.destroy', $r->GRP_ID) }}"
                                  method="POST" class="d-inline-block form-delete">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                        data-nombre="{{ $r->GRP_NOMBRE }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x d-block mb-3 text-secondary"></i>
                            <strong>No hay grupos registrados</strong>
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

{{-- MODAL CREAR / EDITAR --}}
<div class="modal fade" id="modalGrupo" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formGrupo" method="POST">
                @csrf
                <span id="metodoPut"></span>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="tituloModal"><i class="fas fa-plus mr-2"></i>Nuevo Grupo</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>DESCRIPCIÓN / NOMBRE <span class="text-danger">*</span></label>
                                <input type="text" name="GRP_NOMBRE" id="GRP_NOMBRE"
                                       class="form-control text-uppercase"
                                       placeholder="EJ: PROTECCION DE CULTIVO" required maxlength="200">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>TIPO</label>
                                <select name="GRP_TIPO" id="GRP_TIPO" class="form-control">
                                    <option value="">— Seleccionar —</option>
                                    <option value="AGRICOLA">AGRICOLA</option>
                                    <option value="PECUARIO">PECUARIO</option>
                                    <option value="GENERAL">GENERAL</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>CONTINUIDAD</label>
                                <select name="GRP_CONTINUIDAD" id="GRP_CONTINUIDAD" class="form-control">
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>VIGENCIA</label>
                                <select name="GRP_VIGENCIA" id="GRP_VIGENCIA" class="form-control">
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" id="campoEstado" style="display:none">
                            <div class="form-group">
                                <label>ESTADO</label>
                                <select name="GRP_ESTADO" id="GRP_ESTADO" class="form-control">
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                            </div>
                        </div>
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
@endsection

@push('scripts')
<script>
function abrirNuevo() {
    document.getElementById('tituloModal').innerHTML = '<i class="fas fa-plus mr-2"></i>Nuevo Grupo';
    document.getElementById('formGrupo').action = '{{ route("parametros.grupos.store") }}';
    document.getElementById('metodoPut').innerHTML = '';
    document.getElementById('GRP_NOMBRE').value = '';
    document.getElementById('GRP_TIPO').value = '';
    document.getElementById('GRP_CONTINUIDAD').value = 'SI';
    document.getElementById('GRP_VIGENCIA').value = 'SI';
    document.getElementById('campoEstado').style.display = 'none';
    document.getElementById('seccionAuditoria').style.display = 'none';
    $('#modalGrupo').modal('show');
}

function abrirEditar(id, nombre, tipo, cont, vig, estado, usrCrea, fecCrea, usrModi, fecModi, usrBaja, fecBaja) {
    document.getElementById('tituloModal').innerHTML = '<i class="fas fa-edit mr-2"></i>Editar Grupo';
    document.getElementById('formGrupo').action = '/parametros/grupos/' + id;
    document.getElementById('metodoPut').innerHTML = '@method("PUT")';
    document.getElementById('GRP_NOMBRE').value = nombre;
    document.getElementById('GRP_TIPO').value = tipo;
    document.getElementById('GRP_CONTINUIDAD').value = cont;
    document.getElementById('GRP_VIGENCIA').value = vig;
    document.getElementById('GRP_ESTADO').value = estado;
    document.getElementById('campoEstado').style.display = 'block';
    document.getElementById('seccionAuditoria').style.display = 'block';
    document.getElementById('aud_usr_crea').value = usrCrea || '—';
    document.getElementById('aud_fec_crea').value = fecCrea || '—';
    document.getElementById('aud_usr_modi').value = usrModi || '—';
    document.getElementById('aud_fec_modi').value = fecModi || '—';
    document.getElementById('aud_usr_baja').value = usrBaja || '—';
    document.getElementById('aud_fec_baja').value = fecBaja || '—';
    $('#modalGrupo').modal('show');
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
