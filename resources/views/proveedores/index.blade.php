@extends('layouts.admin')

@section('page_title', 'Proveedores')
@section('page_subtitle', 'Catálogo')

@section('breadcrumb')
    <li class="breadcrumb-item active">Catálogo / Proveedores</li>
@endsection

@section('content')

<div class="card card-primary card-outline shadow-sm">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-truck mr-2"></i>Listado de Proveedores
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
                <form action="{{ route('proveedores.index') }}" method="GET">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                               placeholder="Buscar por RUC o razón social..." value="{{ $search ?? '' }}" autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            @if(!empty($search))
                                <a href="{{ route('proveedores.index', ['per_page' => $perPage]) }}"
                                   class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-3">
                <form action="{{ route('proveedores.index') }}" method="GET" id="perPageFormPrv">
                    <input type="hidden" name="search" value="{{ $search ?? '' }}">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text">Mostrar</span></div>
                        <select name="per_page" class="form-control"
                                onchange="document.getElementById('perPageFormPrv').submit()">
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
                        <th style="width:120px">RUC</th>
                        <th>RAZÓN SOCIAL</th>
                        <th>NOMBRE COMERCIAL</th>
                        <th style="width:120px">TELÉFONO</th>
                        <th>EMAIL</th>
                        <th style="width:130px">CONTACTO</th>
                        <th style="width:90px;text-align:center">ESTADO</th>
                        <th>CREADO POR</th>
                        <th style="width:110px;text-align:center">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registros as $r)
                    <tr>
                        <td><code>{{ $r->PRV_RUC ?? '—' }}</code></td>
                        <td><strong>{{ $r->PRV_RAZON_SOCIAL }}</strong></td>
                        <td>{{ $r->PRV_NOMBRE_COMERCIAL ?? '—' }}</td>
                        <td>{{ $r->PRV_TELEFONO ?? '—' }}</td>
                        <td><small>{{ $r->PRV_EMAIL ?? '—' }}</small></td>
                        <td>{{ $r->PRV_CONTACTO ?? '—' }}</td>
                        <td class="text-center">
                            @if($r->PRV_ESTADO == 1)
                                <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Activo</span>
                            @else
                                <span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i>Inactivo</span>
                            @endif
                        </td>
                        <td><small>{{ $r->USR_CREA ?? '—' }}</small></td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm mr-1"
                                onclick="abrirEditar(
                                    {{ $r->PRV_ID }},
                                    '{{ addslashes($r->PRV_RUC ?? '') }}',
                                    '{{ addslashes($r->PRV_RAZON_SOCIAL) }}',
                                    '{{ addslashes($r->PRV_NOMBRE_COMERCIAL ?? '') }}',
                                    '{{ addslashes($r->PRV_DIRECCION ?? '') }}',
                                    '{{ addslashes($r->PRV_TELEFONO ?? '') }}',
                                    '{{ addslashes($r->PRV_EMAIL ?? '') }}',
                                    '{{ addslashes($r->PRV_CONTACTO ?? '') }}',
                                    {{ $r->PRV_ESTADO }},
                                    '{{ $r->USR_CREA }}','{{ $r->FEC_CREA }}',
                                    '{{ $r->USR_MODI }}','{{ $r->FEC_MODI }}',
                                    '{{ $r->USR_BAJA }}','{{ $r->FEC_BAJA }}'
                                )" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('proveedores.destroy', $r->PRV_ID) }}"
                                  method="POST" class="d-inline-block form-delete">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                        data-nombre="{{ $r->PRV_RAZON_SOCIAL }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x d-block mb-3 text-secondary"></i>
                            <strong>No hay proveedores registrados</strong>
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
<div class="modal fade" id="modalProveedor" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="formProveedor" method="POST">
                @csrf
                <span id="metodoPut"></span>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="tituloModal"><i class="fas fa-plus mr-2"></i>Nuevo Proveedor</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>RUC</label>
                                <div class="input-group">
                                    <input type="text" name="PRV_RUC" id="PRV_RUC"
                                           class="form-control text-uppercase" maxlength="20"
                                           placeholder="Ej: 20123456789">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-info" id="btnBuscarRuc" title="Consultar SUNAT">
                                            <i class="fas fa-search"></i> SUNAT
                                        </button>
                                    </div>
                                </div>
                                <small id="rucStatus" class="text-muted"></small>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>RAZÓN SOCIAL <span class="text-danger">*</span></label>
                                <input type="text" name="PRV_RAZON_SOCIAL" id="PRV_RAZON_SOCIAL"
                                       class="form-control text-uppercase" required maxlength="200">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NOMBRE COMERCIAL</label>
                                <input type="text" name="PRV_NOMBRE_COMERCIAL" id="PRV_NOMBRE_COMERCIAL"
                                       class="form-control text-uppercase" maxlength="200">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>DIRECCIÓN</label>
                                <input type="text" name="PRV_DIRECCION" id="PRV_DIRECCION"
                                       class="form-control text-uppercase" maxlength="300">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>TELÉFONO</label>
                                <input type="text" name="PRV_TELEFONO" id="PRV_TELEFONO"
                                       class="form-control" maxlength="20">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>EMAIL</label>
                                <input type="email" name="PRV_EMAIL" id="PRV_EMAIL"
                                       class="form-control" maxlength="150">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>CONTACTO</label>
                                <input type="text" name="PRV_CONTACTO" id="PRV_CONTACTO"
                                       class="form-control text-uppercase" maxlength="100">
                            </div>
                        </div>
                        <div class="col-md-4" id="campoEstado" style="display:none">
                            <div class="form-group">
                                <label>ESTADO</label>
                                <select name="PRV_ESTADO" id="PRV_ESTADO" class="form-control">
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
                            <div class="col-md-3"><label class="small text-muted">Usuario Creación</label><input type="text" id="aud_usr_crea" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-3"><label class="small text-muted">Fecha Creación</label><input type="text" id="aud_fec_crea" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-3"><label class="small text-muted">Usuario Modificación</label><input type="text" id="aud_usr_modi" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-3"><label class="small text-muted">Fecha Modificación</label><input type="text" id="aud_fec_modi" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-3 mt-2"><label class="small text-muted">Usuario Baja</label><input type="text" id="aud_usr_baja" class="form-control form-control-sm" readonly></div>
                            <div class="col-md-3 mt-2"><label class="small text-muted">Fecha Baja</label><input type="text" id="aud_fec_baja" class="form-control form-control-sm" readonly></div>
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
    document.getElementById('tituloModal').innerHTML = '<i class="fas fa-plus mr-2"></i>Nuevo Proveedor';
    document.getElementById('formProveedor').action = '{{ route("proveedores.store") }}';
    document.getElementById('metodoPut').innerHTML = '';
    ['PRV_RUC','PRV_RAZON_SOCIAL','PRV_NOMBRE_COMERCIAL','PRV_DIRECCION',
     'PRV_TELEFONO','PRV_EMAIL','PRV_CONTACTO'].forEach(f => {
        const el = document.getElementById(f);
        if (el) el.value = '';
    });
    document.getElementById('campoEstado').style.display = 'none';
    document.getElementById('seccionAuditoria').style.display = 'none';
    document.getElementById('rucStatus').textContent = '';
    $('#modalProveedor').modal('show');
}

function abrirEditar(id, ruc, rs, nc, dir, tel, email, contacto, estado,
                     usrCrea, fecCrea, usrModi, fecModi, usrBaja, fecBaja) {
    document.getElementById('tituloModal').innerHTML = '<i class="fas fa-edit mr-2"></i>Editar Proveedor';
    document.getElementById('formProveedor').action = '/proveedores/' + id;
    document.getElementById('metodoPut').innerHTML = '@method("PUT")';
    document.getElementById('PRV_RUC').value              = ruc;
    document.getElementById('PRV_RAZON_SOCIAL').value     = rs;
    document.getElementById('PRV_NOMBRE_COMERCIAL').value = nc;
    document.getElementById('PRV_DIRECCION').value        = dir;
    document.getElementById('PRV_TELEFONO').value         = tel;
    document.getElementById('PRV_EMAIL').value            = email;
    document.getElementById('PRV_CONTACTO').value         = contacto;
    document.getElementById('PRV_ESTADO').value           = estado;
    document.getElementById('campoEstado').style.display = 'block';
    document.getElementById('seccionAuditoria').style.display = 'block';
    document.getElementById('aud_usr_crea').value = usrCrea || '—';
    document.getElementById('aud_fec_crea').value = fecCrea || '—';
    document.getElementById('aud_usr_modi').value = usrModi || '—';
    document.getElementById('aud_fec_modi').value = fecModi || '—';
    document.getElementById('aud_usr_baja').value = usrBaja || '—';
    document.getElementById('aud_fec_baja').value = fecBaja || '—';
    document.getElementById('rucStatus').textContent = '';
    $('#modalProveedor').modal('show');
}

/* Consulta SUNAT via API pública (apis.net.pe — sin clave necesaria) */
document.getElementById('btnBuscarRuc').addEventListener('click', function () {
    const ruc = document.getElementById('PRV_RUC').value.trim();
    if (ruc.length !== 11) {
        Swal.fire({ icon: 'warning', title: 'RUC inválido', text: 'El RUC debe tener 11 dígitos.', timer: 2000, showConfirmButton: false });
        return;
    }
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    document.getElementById('rucStatus').innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Consultando SUNAT...';

    fetch('https://api.apis.net.pe/v2/sunat/ruc?numero=' + ruc, {
        headers: { 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.razonSocial) {
            document.getElementById('PRV_RAZON_SOCIAL').value     = (data.razonSocial    || '').toUpperCase();
            document.getElementById('PRV_NOMBRE_COMERCIAL').value = (data.nombreComercial || '').toUpperCase();
            document.getElementById('PRV_DIRECCION').value        = (data.direccion       || '').toUpperCase();
            document.getElementById('rucStatus').innerHTML =
                '<span class="text-success"><i class="fas fa-check-circle mr-1"></i>Datos cargados desde SUNAT.</span>';
        } else {
            document.getElementById('rucStatus').innerHTML =
                '<span class="text-danger"><i class="fas fa-times-circle mr-1"></i>RUC no encontrado en SUNAT.</span>';
        }
    })
    .catch(() => {
        document.getElementById('rucStatus').innerHTML =
            '<span class="text-warning"><i class="fas fa-exclamation-triangle mr-1"></i>No se pudo conectar con SUNAT. Ingrese datos manualmente.</span>';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-search"></i> SUNAT';
    });
});

$(document).on('click', '.btn-delete', function () {
    var $form  = $(this).closest('form');
    var nombre = $(this).data('nombre');
    Swal.fire({
        title: '¿Eliminar proveedor?',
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
