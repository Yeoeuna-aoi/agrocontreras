@extends('layouts.admin')

@section('title', 'Productos')
@section('page_title', 'Productos')
@section('page_subtitle', 'Catálogo')

@section('breadcrumb')
    <li class="breadcrumb-item active">Productos</li>
@endsection

@push('styles')
{{-- Summernote --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.css">
<style>
    /* ── Toggle switch estilo AgroContreras ── */
    .switch-agro { position:relative; display:inline-block; width:46px; height:24px; margin:0; }
    .switch-agro input { opacity:0; width:0; height:0; }
    .slider-agro {
        position:absolute; cursor:pointer; inset:0;
        background:#ccc; border-radius:34px;
        transition:.3s;
    }
    .slider-agro:before {
        content:""; position:absolute;
        width:18px; height:18px; left:3px; bottom:3px;
        background:#fff; border-radius:50%; transition:.3s;
    }
    .switch-agro input:checked + .slider-agro { background:#28a745; }
    .switch-agro input:checked + .slider-agro:before { transform:translateX(22px); }

    /* ── Toast notificación ── */
    #toastAgro {
        position:fixed; top:18px; right:18px; z-index:9999;
        min-width:240px; border-radius:10px; padding:14px 18px;
        display:none; box-shadow:0 6px 24px rgba(0,0,0,.18);
        font-family:'Poppins',sans-serif; font-size:.88rem; font-weight:500;
        align-items:center; gap:10px;
    }
    #toastAgro.show { display:flex; animation:slideIn .3s ease; }
    @keyframes slideIn { from{opacity:0;transform:translateY(-14px)} to{opacity:1;transform:translateY(0)} }

    /* ── Modal header verde AgroContreras ── */
    .modal-header-agro-nuevo { background:linear-gradient(135deg,#2e7d32,#66bb6a) !important; color:#fff; }
    .modal-header-agro-editar { background:linear-gradient(135deg,#e65100,#ffa726) !important; color:#fff; }
    .modal-header-agro-nuevo .close,
    .modal-header-agro-editar .close { color:#fff !important; opacity:1; }

    /* Summernote ajuste altura */
    .note-editor.note-frame { border-radius:6px; }

    /* Tabla hover más suave */
    .table-hover tbody tr:hover { background:rgba(102,187,106,.07); }
</style>
@endpush

@section('content')
<div class="card card-primary card-outline shadow-sm">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-box-open mr-2"></i>Listado de Productos
        </h3>
        <div class="ml-auto">
            <span class="badge badge-secondary mr-2">{{ $productos->total() }} registros</span>
            <button type="button" class="btn btn-sm text-white" id="btnNuevoProducto"
                    style="background:linear-gradient(135deg,#2e7d32,#66bb6a);border:none;">
                <i class="fas fa-plus mr-1"></i> Nuevo
            </button>
        </div>
    </div>
    <div class="card-body">

        {{-- Búsqueda + perPage --}}
        <div class="row mb-3 align-items-center">
            <div class="col-md-6">
                <form action="{{ route('productos.index') }}" method="GET">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                               placeholder="Buscar por código, denominación, familia o clase..."
                               value="{{ $search ?? '' }}" autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn btn-success" type="submit" title="Buscar">
                                <i class="fas fa-search"></i>
                            </button>
                            @if(!empty($search))
                                <a href="{{ route('productos.index', ['per_page' => $perPage]) }}"
                                   class="btn btn-outline-secondary" title="Limpiar">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-3">
                <form action="{{ route('productos.index') }}" method="GET" id="perPageForm">
                    <input type="hidden" name="search" value="{{ $search ?? '' }}">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text">Mostrar</span></div>
                        <select name="per_page" class="form-control"
                                onchange="document.getElementById('perPageForm').submit()">
                            @foreach([10, 25, 50, 100] as $n)
                                <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append"><span class="input-group-text">por pág.</span></div>
                    </div>
                </form>
            </div>
        </div>

        @if(!empty($search))
            <div class="alert alert-success py-2 mb-3">
                <i class="fas fa-seedling mr-1"></i>
                Filtrando: <strong>"{{ $search }}"</strong> — {{ $productos->total() }} resultado(s).
            </div>
        @endif

        {{-- Tabla --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr style="background:linear-gradient(135deg,#2e7d32,#4caf50);color:#fff;">
                        <th style="width:120px">Código</th>
                        <th>Denominación</th>
                        <th>Grupo</th>
                        <th>Clase / Familia</th>
                        <th style="width:90px">Unidad</th>
                        <th style="width:85px;text-align:center">Estado</th>
                        <th style="width:90px;text-align:center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $p)
                    <tr>
                        <td><code>{{ $p->PRD_CODIGO }}</code></td>
                        <td>
                            <strong>{{ $p->PRD_DENOMINACION }}</strong>
                            @if($p->PRD_DESCRIPCION)
                                <br><small class="text-muted">{{ Str::limit(strip_tags($p->PRD_DESCRIPCION), 60) }}</small>
                            @endif
                        </td>
                        <td>{{ $p->grupo->GRP_NOMBRE ?? '—' }}</td>
                        <td>
                            <span class="text-dark">{{ $p->clase->CLS_NOMBRE ?? '—' }}</span>
                            @if($p->familia)
                                <br><small class="text-muted">{{ $p->familia->FMA_NOMBRE }}</small>
                            @endif
                        </td>
                        <td>{{ $p->unidadMedida->UMD_NOMBRE ?? '—' }}</td>

                        {{-- Toggle Estado --}}
                        <td class="text-center">
                            <label class="switch-agro" title="{{ $p->PRD_ESTADO == 1 ? 'Activo — clic para desactivar' : 'Inactivo — clic para activar' }}">
                                <input type="checkbox" class="chk-estado"
                                       data-id="{{ $p->PRD_ID }}"
                                       data-nombre="{{ $p->PRD_DENOMINACION }}"
                                       {{ $p->PRD_ESTADO == 1 ? 'checked' : '' }}>
                                <span class="slider-agro"></span>
                            </label>
                        </td>

                        <td class="text-center">
                            <button type="button" class="btn btn-warning btn-sm btn-editar-producto"
                                data-id="{{ $p->PRD_ID }}"
                                data-grp="{{ $p->GRP_ID }}"
                                data-cls="{{ $p->CLS_ID }}"
                                data-fma="{{ $p->FMA_ID }}"
                                data-umd="{{ $p->UMD_ID }}"
                                data-codigo="{{ $p->PRD_CODIGO }}"
                                data-denominacion="{{ $p->PRD_DENOMINACION }}"
                                data-descripcion="{{ addslashes(htmlspecialchars($p->PRD_DESCRIPCION ?? '')) }}"
                                data-estado="{{ $p->PRD_ESTADO }}"
                                title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('productos.destroy', $p->PRD_ID) }}"
                                  method="POST" class="form-delete-producto d-inline-block">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-eliminar-producto"
                                        data-nombre="{{ $p->PRD_DENOMINACION }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-seedling fa-3x d-block mb-3 text-success"></i>
                            <strong>No hay productos registrados</strong><br>
                            <small>Usa el botón <em>Nuevo</em> para agregar el primero.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($productos->total() > 0)
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
            <small class="text-muted">
                Mostrando <strong>{{ $productos->firstItem() }}</strong>
                al <strong>{{ $productos->lastItem() }}</strong>
                de <strong>{{ $productos->total() }}</strong> registros
            </small>
            {{ $productos->appends(['search' => $search, 'per_page' => $perPage])->links() }}
        </div>
        @endif

    </div>
</div>

{{-- Toast notificación --}}
<div id="toastAgro"></div>

{{-- ========== MODAL CREAR / EDITAR ========== --}}
<div class="modal fade" id="modalProducto" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formProducto" method="POST" action="{{ route('productos.store') }}">
                @csrf
                <span id="methodField"></span>

                <div class="modal-header modal-header-agro-nuevo" id="modalProductoHeader">
                    <h5 class="modal-title" id="modalProductoTitulo">
                        <i class="fas fa-plus mr-2"></i>Nuevo Producto
                    </h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>

                <div class="modal-body">
                    {{-- Fila 1: Grupo + Clase --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="fas fa-layer-group text-success mr-1"></i>Grupo <span class="text-danger">*</span></label>
                                <select name="GRP_ID" id="selGrupo" class="form-control" required>
                                    <option value="">— Seleccionar grupo —</option>
                                    @foreach($grupos as $g)
                                        <option value="{{ $g->GRP_ID }}">{{ $g->GRP_NOMBRE }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="fas fa-tags text-success mr-1"></i>Clase <span class="text-danger">*</span></label>
                                <select name="CLS_ID" id="selClase" class="form-control" required disabled>
                                    <option value="">— Seleccionar clase —</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Fila 2: Familia + Unidad --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="fas fa-sitemap text-success mr-1"></i>Familia <span class="text-danger">*</span></label>
                                <select name="FMA_ID" id="selFamilia" class="form-control" required disabled>
                                    <option value="">— Seleccionar familia —</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="fas fa-balance-scale text-success mr-1"></i>Unidad de medida <span class="text-danger">*</span></label>
                                <select name="UMD_ID" id="selUnidad" class="form-control" required>
                                    <option value="">— Seleccionar unidad —</option>
                                    @foreach($unidades as $u)
                                        <option value="{{ $u->UMD_ID }}">{{ $u->UMD_NOMBRE }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Fila 3: Código + Denominación --}}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="fas fa-barcode text-success mr-1"></i>Código
                                    <span class="badge badge-secondary ml-1" style="font-size:.65rem;">AUTO</span>
                                </label>
                                <input type="text" name="PRD_CODIGO" id="inCodigo"
                                       class="form-control bg-light" readonly
                                       placeholder="Generado automáticamente">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label><i class="fas fa-leaf text-success mr-1"></i>Denominación <span class="text-danger">*</span></label>
                                <input type="text" name="PRD_DENOMINACION" id="inDenominacion"
                                       class="form-control" maxlength="120" required
                                       placeholder="Nombre del producto">
                            </div>
                        </div>
                    </div>

                    {{-- Fila 4: Descripción (Summernote) + Estado --}}
                    <div class="row">
                        <div class="col-md-9">
                            <div class="form-group mb-0">
                                <label><i class="fas fa-align-left text-success mr-1"></i>Descripción</label>
                                <textarea name="PRD_DESCRIPCION" id="inDescripcion"
                                          class="form-control" rows="3"
                                          placeholder="Detalles del producto..."></textarea>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-0">
                                <label><i class="fas fa-toggle-on text-success mr-1"></i>Estado <span class="text-danger">*</span></label>
                                <select name="PRD_ESTADO" id="selEstado" class="form-control" required>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-success" id="btnGuardarProducto">
                        <i class="fas fa-save mr-1"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Summernote --}}
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.js"></script>

<script>
var CLASES_URL   = '{{ url("/productos/clases") }}';
var FAMILIAS_URL = '{{ url("/productos/familias") }}';
var TOGGLE_URL   = '{{ url("/productos") }}';
var CSRF         = '{{ csrf_token() }}';

// ── Inicializar Summernote ────────────────────────────────────────
$('#inDescripcion').summernote({
    height: 120,
    lang: 'es-ES',
    toolbar: [
        ['style',  ['bold','italic','underline','clear']],
        ['font',   ['strikethrough']],
        ['color',  ['color']],
        ['para',   ['ul','ol','paragraph']],
        ['insert', ['link']],
        ['view',   ['codeview']]
    ],
    placeholder: 'Descripción del producto (composición, modo de uso, etc.)...',
    callbacks: {
        onChange: function(contents) {
            $('#inDescripcion').val(contents);
        }
    }
});

// ── Toast helper ─────────────────────────────────────────────────
function mostrarToast(msg, tipo) {
    var color = tipo === 'success'
        ? 'linear-gradient(135deg,#2e7d32,#66bb6a)'
        : 'linear-gradient(135deg,#c0392b,#e74c3c)';
    var icono = tipo === 'success' ? 'fas fa-check-circle' : 'fas fa-times-circle';
    $('#toastAgro')
        .css('background', color)
        .css('color', '#fff')
        .html('<i class="' + icono + '" style="font-size:1.2rem"></i><span>' + msg + '</span>')
        .addClass('show');
    setTimeout(function(){ $('#toastAgro').removeClass('show'); }, 3000);
}

// ── Toggle Estado (AJAX) ─────────────────────────────────────────
$(document).on('change', '.chk-estado', function() {
    var $chk    = $(this);
    var id      = $chk.data('id');
    var nombre  = $chk.data('nombre');
    var estado  = $chk.is(':checked') ? 1 : 0;

    $.ajax({
        url: TOGGLE_URL + '/' + id + '/toggle',
        method: 'PATCH',
        data: { _token: CSRF, estado: estado },
        success: function(r) {
            var txt = estado === 1
                ? '✅ <strong>' + nombre + '</strong> activado'
                : '⛔ <strong>' + nombre + '</strong> desactivado';
            mostrarToast(txt, 'success');
        },
        error: function() {
            $chk.prop('checked', !$chk.is(':checked'));
            mostrarToast('Error al cambiar el estado', 'error');
        }
    });
});

// ── Abrir modal NUEVO ─────────────────────────────────────────────
$('#btnNuevoProducto').on('click', function () {
    resetModal();
    $('#modalProductoTitulo').html('<i class="fas fa-plus mr-2"></i>Nuevo Producto');
    $('#modalProductoHeader')
        .removeClass('modal-header-agro-editar')
        .addClass('modal-header-agro-nuevo');
    $('#btnGuardarProducto')
        .removeClass('btn-warning').addClass('btn-success')
        .html('<i class="fas fa-save mr-1"></i> Guardar');
    $('#formProducto').attr('action', '{{ route("productos.store") }}');
    $('#methodField').html('');
    $('#modalProducto').modal('show');
});

// ── Abrir modal EDITAR ────────────────────────────────────────────
$(document).on('click', '.btn-editar-producto', function () {
    var d = $(this).data();
    resetModal();
    $('#modalProductoTitulo').html('<i class="fas fa-edit mr-2"></i>Editar Producto');
    $('#modalProductoHeader')
        .removeClass('modal-header-agro-nuevo')
        .addClass('modal-header-agro-editar');
    $('#btnGuardarProducto')
        .removeClass('btn-success').addClass('btn-warning')
        .html('<i class="fas fa-save mr-1"></i> Actualizar');
    $('#formProducto').attr('action', TOGGLE_URL + '/' + d.id);
    $('#methodField').html('<input type="hidden" name="_method" value="PUT">');

    $('#selGrupo').val(d.grp);
    cargarClases(d.grp, d.cls, function () {
        cargarFamilias(d.cls, d.fma, null);
    });
    $('#selUnidad').val(d.umd);
    $('#inCodigo').val(d.codigo);
    $('#inDenominacion').val(d.denominacion);

    // Cargar descripción en Summernote
    $('#inDescripcion').summernote('code', d.descripcion || '');

    $('#selEstado').val(d.estado);
    $('#modalProducto').modal('show');
});

// ── Limpiar Summernote al cerrar modal ────────────────────────────
$('#modalProducto').on('hidden.bs.modal', function() {
    $('#inDescripcion').summernote('code', '');
});

// ── Eliminar con SweetAlert2 estilo AgroContreras ─────────────────
$(document).on('click', '.btn-eliminar-producto', function () {
    var $form  = $(this).closest('form');
    var nombre = $(this).data('nombre');

    Swal.fire({
        title: '¿Eliminar producto?',
        html: '🌿 <strong>' + nombre + '</strong><br><small class="text-muted">Esta acción no se puede deshacer.</small>',
        icon: 'warning',
        iconColor: '#e65100',
        showCancelButton: true,
        confirmButtonColor: '#e65100',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash mr-1"></i> Sí, eliminar',
        cancelButtonText: '<i class="fas fa-times mr-1"></i> Cancelar',
        customClass: {
            popup: 'rounded-lg shadow-lg',
            confirmButton: 'rounded',
            cancelButton: 'rounded'
        }
    }).then(function (result) {
        if (result.isConfirmed) $form[0].submit();
    });
});

// ── Select encadenado: Grupo → Clase ─────────────────────────────
$('#selGrupo').on('change', function () {
    resetSelect($('#selClase'), '— Seleccionar clase —');
    resetSelect($('#selFamilia'), '— Seleccionar familia —');
    var grupoId = $(this).val();
    if (!grupoId) return;
    cargarClases(grupoId, null, null);
});

$(document).on('change', '#selClase', function () {
    resetSelect($('#selFamilia'), '— Seleccionar familia —');
    var claseId = $(this).val();
    if (!claseId) return;
    cargarFamilias(claseId, null, null);
});

// ── Helpers ───────────────────────────────────────────────────────
function resetModal() {
    $('#formProducto')[0].reset();
    resetSelect($('#selClase'),   '— Seleccionar clase —');
    resetSelect($('#selFamilia'), '— Seleccionar familia —');
    $('#inDescripcion').summernote('code', '');
}

function resetSelect($sel, placeholder) {
    $sel.empty().append('<option value="">' + placeholder + '</option>').prop('disabled', true);
}

function cargarClases(grupoId, selectedId, callback) {
    $.getJSON(CLASES_URL + '/' + grupoId, function (data) {
        var $sel = $('#selClase').empty()
            .append('<option value="">— Seleccionar clase —</option>')
            .prop('disabled', false);
        data.forEach(function (c) {
            $sel.append('<option value="' + c.CLS_ID + '">' + c.CLS_NOMBRE + '</option>');
        });
        if (selectedId) $sel.val(selectedId);
        if (callback) callback();
    });
}

function cargarFamilias(claseId, selectedId, callback) {
    $.getJSON(FAMILIAS_URL + '/' + claseId, function (data) {
        var $sel = $('#selFamilia').empty()
            .append('<option value="">— Seleccionar familia —</option>')
            .prop('disabled', false);
        data.forEach(function (f) {
            $sel.append('<option value="' + f.FMA_ID + '">' + f.FMA_NOMBRE + '</option>');
        });
        if (selectedId) $sel.val(selectedId);
        if (callback) callback();
    });
}
</script>
@endpush
