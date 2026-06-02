@extends('adminlte::page')

@section('title', 'Comprobantes Electrónicos')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><i class="fas fa-file-invoice mr-2"></i>Comprobantes Electrónicos</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Comprobantes</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
<div class="container-fluid">

    {{-- TARJETA PRINCIPAL --}}
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Listado de Comprobantes</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-primary btn-sm" id="btnNuevo">
                    <i class="fas fa-plus-circle mr-1"></i> Nuevo Comprobante
                </button>
            </div>
        </div>
        <div class="card-body">
            <table id="tblComprobantes" class="table table-bordered table-striped table-hover table-sm">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>#</th>
                        <th>Serie-Número</th>
                        <th>Tipo</th>
                        <th>Cliente</th>
                        <th>Documento</th>
                        <th>Fecha</th>
                        <th>Subtotal</th>
                        <th>IGV</th>
                        <th>Total</th>
                        <th>Medio Pago</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>

{{-- ================================================================
     MODAL: NUEVO / EDITAR COMPROBANTE (Maestro-Detalle)
     ================================================================ --}}
<div class="modal fade" id="modalComprobante" tabindex="-1" role="dialog" aria-labelledby="modalComprobanteLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="modalComprobanteLabel">
                    <i class="fas fa-file-invoice mr-2"></i><span id="modalTitulo">Nuevo Comprobante</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="frmComprobante">
                @csrf
                <input type="hidden" id="CPB_ID"     name="CPB_ID">
                <input type="hidden" id="CPB_NUMERO" name="CPB_NUMERO" value="1">
                <input type="hidden" id="VEN_ID"     name="VEN_ID" value="0">

                <div class="modal-body">

                    {{-- ── SECCIÓN CABECERA ─────────────────────────────── --}}
                    <div class="card card-info card-outline mb-3">
                        <div class="card-header py-2">
                            <h6 class="card-title mb-0"><i class="fas fa-edit mr-1"></i> Datos del Comprobante</h6>
                        </div>
                        <div class="card-body pb-2">
                            <div class="row">
                                <div class="col-md-3 form-group mb-2">
                                    <label class="font-weight-bold">Tipo Comprobante <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm select2bs4" id="TCO_ID" name="TCO_ID" required>
                                        <option value="">-- Seleccione --</option>
                                        @foreach($tiposComprobante as $tc)
                                        <option value="{{ $tc->TCO_ID }}"
                                                data-sunat="{{ $tc->TCO_SUNAT }}"
                                                data-abrev="{{ $tc->TCO_ABREV }}">
                                            {{ $tc->TCO_DESCRIPCION }} ({{ $tc->TCO_SUNAT }})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 form-group mb-2">
                                    <label class="font-weight-bold">Serie</label>
                                    <input type="text" class="form-control form-control-sm text-uppercase"
                                           id="CPB_SERIE" name="CPB_SERIE" value="B001"
                                           maxlength="4" required>
                                </div>
                                <div class="col-md-2 form-group mb-2">
                                    <label class="font-weight-bold">Fecha Emisión <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control form-control-sm"
                                           id="CPB_FECHA" name="CPB_FECHA" required
                                           value="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-md-2 form-group mb-2">
                                    <label class="font-weight-bold">Moneda</label>
                                    <select class="form-control form-control-sm" id="CPB_MONEDA" name="CPB_MONEDA">
                                        <option value="PEN" selected>PEN - Soles</option>
                                        <option value="USD">USD - Dólares</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group mb-2">
                                    <label class="font-weight-bold">Forma de Pago</label>
                                    <select class="form-control form-control-sm" id="CPB_FORMAPAGO" name="CPB_FORMAPAGO">
                                        <option value="Contado" selected>Contado</option>
                                        <option value="Credito">Crédito</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group mb-2">
                                    <label class="font-weight-bold">Cliente <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm select2bs4" id="CLI_ID" name="CLI_ID" required>
                                        <option value="">-- Seleccione cliente --</option>
                                        @foreach($clientes as $c)
                                        <option value="{{ $c->CLI_ID }}"
                                                data-dni="{{ $c->CLI_DNI }}">
                                            {{ $c->CLI_NOMBRES }} {{ $c->CLI_APELLIDOS }} | {{ $c->CLI_DNI }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 form-group mb-2">
                                    <label class="font-weight-bold">Medio de Pago</label>
                                    <select class="form-control form-control-sm" id="MPO_ID" name="MPO_ID" required>
                                        @foreach($mediosPago as $m)
                                        <option value="{{ $m->MPO_ID }}">{{ $m->MPO_DESCRIPCION }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5 form-group mb-2">
                                    <label class="font-weight-bold">Observación</label>
                                    <input type="text" class="form-control form-control-sm"
                                           id="CPB_OBSERVACION" name="CPB_OBSERVACION" maxlength="250">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── SECCIÓN DETALLE ──────────────────────────────── --}}
                    <div class="card card-success card-outline mb-2">
                        <div class="card-header py-2">
                            <h6 class="card-title mb-0"><i class="fas fa-list-ol mr-1"></i> Ítems del Comprobante</h6>
                            <div class="card-tools">
                                <button type="button" class="btn btn-success btn-xs" id="btnAgregarItem">
                                    <i class="fas fa-plus mr-1"></i>Agregar Ítem
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-2">
                            {{-- Fila de ingreso rápido --}}
                            <div class="row mb-2 border-bottom pb-2" id="filaIngreso">
                                <div class="col-md-3">
                                    <select class="form-control form-control-sm select2bs4" id="sel_PRO_ID" title="Producto (opcional)">
                                        <option value="">-- Seleccione producto --</option>
                                        @foreach($productos as $p)
                                        <option value="{{ $p->PRO_ID }}"
                                                data-nombre="{{ $p->PRO_NOMBRE }}"
                                                data-precio="{{ $p->PRO_PRECIO }}">
                                            {{ $p->PRO_NOMBRE }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-sm text-uppercase"
                                           id="sel_DESCRIPCION" placeholder="Descripción del ítem *">
                                </div>
                                <div class="col-md-1">
                                    <input type="number" class="form-control form-control-sm text-center"
                                           id="sel_CANTIDAD" value="1" min="0.001" step="0.001" placeholder="Cant.">
                                </div>
                                <div class="col-md-1">
                                    <select class="form-control form-control-sm" id="sel_UMD" title="Unidad">
                                        <option value="NIU">NIU (Und)</option>
                                        <option value="KGM">KGM (Kg)</option>
                                        <option value="LTR">LTR (Lt)</option>
                                        <option value="BX">BX (Caja)</option>
                                        <option value="GRM">GRM (Gr)</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend"><span class="input-group-text">S/</span></div>
                                        <input type="number" class="form-control form-control-sm"
                                               id="sel_PRECIO" value="0" min="0" step="0.01" placeholder="Precio c/IGV">
                                    </div>
                                </div>
                                <div class="col-md-1 text-right">
                                    <span class="badge badge-secondary p-2 w-100" id="sel_TOTAL">0.00</span>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-success btn-sm w-100" id="btnConfirmarItem">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Tabla de ítems --}}
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm table-hover" id="tblItems">
                                    <thead class="bg-success text-white">
                                        <tr>
                                            <th class="text-center" style="width:40px">#</th>
                                            <th>Descripción</th>
                                            <th class="text-center" style="width:70px">Cant.</th>
                                            <th class="text-center" style="width:60px">UMD</th>
                                            <th class="text-right" style="width:100px">P. c/IGV</th>
                                            <th class="text-right" style="width:100px">Subtotal</th>
                                            <th class="text-right" style="width:80px">IGV</th>
                                            <th class="text-right" style="width:100px">Total</th>
                                            <th class="text-center" style="width:50px">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyItems">
                                        <tr id="trSinItems">
                                            <td colspan="9" class="text-center text-muted py-3">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Agregue ítems al comprobante
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="bg-light font-weight-bold">
                                        <tr>
                                            <td colspan="5" class="text-right">Subtotal (sin IGV):</td>
                                            <td class="text-right" id="footSubtotal">S/ 0.00</td>
                                            <td class="text-right" id="footIgv">S/ 0.00</td>
                                            <td class="text-right text-success" id="footTotal">S/ 0.00</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm" id="btnGuardar">
                        <i class="fas fa-save mr-1"></i>Guardar Comprobante
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================================================================
     MODAL: VER JSON SUNAT
     ================================================================ --}}
<div class="modal fade" id="modalJson" tabindex="-1" role="dialog" aria-labelledby="modalJsonLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-white" id="modalJsonLabel">
                    <i class="fas fa-code mr-2"></i> JSON Formato SUNAT – <span id="jsonSerieNumero"></span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-0">
                <pre id="preJson" class="m-0 p-3" style="max-height:500px;overflow:auto;background:#1e1e1e;color:#d4d4d4;font-size:12px;border-radius:0"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-success btn-sm" id="btnCopiarJson">
                    <i class="fas fa-copy mr-1"></i>Copiar JSON
                </button>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    #tblItems tbody tr td { vertical-align: middle; }
    .badge-estado-1 { background:#6c757d; }
    .badge-estado-2 { background:#28a745; }
    .badge-estado-3 { background:#dc3545; }
    #tblItems { font-size: 0.85rem; }
</style>
@stop

@section('js')
<script>
$(function () {

    /* ── DATATABLES ───────────────────────────────────────── */
    var tabla = $('#tblComprobantes').DataTable({
        ajax: {
            url: '{{ route("comprobantes.listar") }}',
            dataSrc: 'data'
        },
        columns: [
            { data: null, render: (d,t,r,m) => m.row + 1 },
            { data: 'CPB_SERIENUMERO' },
            { data: 'tipo_abrev' },
            { data: 'cliente_nombre' },
            { data: 'cliente_doc' },
            { data: 'CPB_FECHA' },
            { data: 'CPB_SUBTOTAL', render: v => 'S/ ' + parseFloat(v).toFixed(2) },
            { data: 'CPB_IGV',      render: v => 'S/ ' + parseFloat(v).toFixed(2) },
            { data: 'CPB_TOTAL',    render: v => '<strong>S/ ' + parseFloat(v).toFixed(2) + '</strong>' },
            { data: 'medio_pago' },
            {
                data: 'CPB_ESTADO',
                render: function(v, t, r) {
                    var cls   = 'badge-estado-' + v;
                    var label = r.estado_desc;
                    return '<span class="badge '+cls+' p-1">'+label+'</span>';
                }
            },
            {
                data: null,
                render: function(d, t, r) {
                    var btns = '';
                    if (r.CPB_ESTADO == 1) {
                        btns += '<button class="btn btn-xs btn-warning mr-1 btnEditar" data-id="'+r.CPB_ID+'" title="Editar"><i class="fas fa-edit"></i></button>';
                        btns += '<button class="btn btn-xs btn-success mr-1 btnEmitir" data-id="'+r.CPB_ID+'" title="Emitir"><i class="fas fa-paper-plane"></i></button>';
                        btns += '<button class="btn btn-xs btn-danger mr-1 btnAnular" data-id="'+r.CPB_ID+'" title="Anular"><i class="fas fa-ban"></i></button>';
                    } else {
                        btns += '<button class="btn btn-xs btn-secondary mr-1" disabled title="No editable"><i class="fas fa-lock"></i></button>';
                    }
                    btns += '<button class="btn btn-xs btn-dark btnVerJson" data-id="'+r.CPB_ID+'" title="Ver JSON SUNAT"><i class="fas fa-code"></i></button>';
                    return '<div class="btn-group">'+btns+'</div>';
                }
            }
        ],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
        order: [[0,'desc']],
        pageLength: 10,
        responsive: true
    });

    /* ── ITEMS en memoria ─────────────────────────────────── */
    var itemsLista = [];
    var itemCounter = 0;

    /* Recalcular totales */
    function recalcularTotales() {
        var subtotal = 0, igv = 0, total = 0;
        itemsLista.forEach(function(item) {
            subtotal += parseFloat(item.subtotal);
            igv      += parseFloat(item.igv);
            total    += parseFloat(item.total);
        });
        $('#footSubtotal').text('S/ ' + subtotal.toFixed(2));
        $('#footIgv').text('S/ '      + igv.toFixed(2));
        $('#footTotal').text('S/ '    + total.toFixed(2));
    }

    /* Renderizar tabla de ítems */
    function renderItems() {
        var tbody = $('#tbodyItems');
        tbody.empty();
        if (itemsLista.length === 0) {
            tbody.append('<tr id="trSinItems"><td colspan="9" class="text-center text-muted py-3"><i class="fas fa-info-circle mr-1"></i>Agregue ítems al comprobante</td></tr>');
            recalcularTotales();
            return;
        }
        itemsLista.forEach(function(item, idx) {
            tbody.append(
                '<tr data-key="'+item.key+'">' +
                '<td class="text-center">'+(idx+1)+'</td>' +
                '<td>'+item.descripcion+'</td>' +
                '<td class="text-center">'+parseFloat(item.cantidad).toFixed(3)+'</td>' +
                '<td class="text-center">'+item.unidad+'</td>' +
                '<td class="text-right">'+parseFloat(item.precioConIgv).toFixed(4)+'</td>' +
                '<td class="text-right">'+parseFloat(item.subtotal).toFixed(2)+'</td>' +
                '<td class="text-right">'+parseFloat(item.igv).toFixed(2)+'</td>' +
                '<td class="text-right"><strong>'+parseFloat(item.total).toFixed(2)+'</strong></td>' +
                '<td class="text-center"><button class="btn btn-xs btn-danger btnQuitarItem" data-key="'+item.key+'"><i class="fas fa-trash"></i></button></td>' +
                '</tr>'
            );
        });
        recalcularTotales();
    }

    /* Preview precio en tiempo real */
    $('#sel_CANTIDAD, #sel_PRECIO').on('input', function() {
        var cant  = parseFloat($('#sel_CANTIDAD').val()) || 0;
        var precio = parseFloat($('#sel_PRECIO').val()) || 0;
        $('#sel_TOTAL').text((cant * precio).toFixed(2));
    });

    /* Autocompletar al seleccionar producto */
    $('#sel_PRO_ID').on('change', function() {
        var opt = $(this).find(':selected');
        if (opt.val()) {
            $('#sel_DESCRIPCION').val(opt.data('nombre'));
            $('#sel_PRECIO').val(opt.data('precio'));
            $('#sel_PRECIO').trigger('input');
        }
    });

    /* Agregar ítem */
    $('#btnConfirmarItem, #btnAgregarItem').on('click', function() {
        var desc   = $.trim($('#sel_DESCRIPCION').val());
        var cant   = parseFloat($('#sel_CANTIDAD').val()) || 0;
        var precio = parseFloat($('#sel_PRECIO').val())   || 0;

        if (!desc)    { toastr.warning('Ingrese la descripción del ítem'); return; }
        if (cant <= 0){ toastr.warning('La cantidad debe ser mayor a 0'); return; }
        if (precio <= 0){ toastr.warning('El precio debe ser mayor a 0'); return; }

        var total    = parseFloat((cant * precio).toFixed(2));
        var subtotal = parseFloat((total / 1.18).toFixed(2));
        var igv      = parseFloat((total - subtotal).toFixed(2));

        itemCounter++;
        itemsLista.push({
            key:         itemCounter,
            PRO_ID:      $('#sel_PRO_ID').val() || 0,
            descripcion: desc,
            cantidad:    cant,
            unidad:      $('#sel_UMD').val(),
            precioConIgv: precio,
            subtotal:    subtotal,
            igv:         igv,
            total:       total,
            tipoImpuesto:'10',
        });

        renderItems();

        // Limpiar fila de ingreso
        $('#sel_PRO_ID').val('').trigger('change.select2');
        $('#sel_DESCRIPCION').val('');
        $('#sel_CANTIDAD').val(1);
        $('#sel_PRECIO').val(0);
        $('#sel_TOTAL').text('0.00');
    });

    /* Quitar ítem */
    $(document).on('click', '.btnQuitarItem', function() {
        var key = parseInt($(this).data('key'));
        itemsLista = itemsLista.filter(i => i.key !== key);
        renderItems();
    });

    /* ── ABRIR MODAL NUEVO ────────────────────────────────── */
    $('#btnNuevo').on('click', function() {
        resetForm();
        $('#modalTitulo').text('Nuevo Comprobante');
        $('#modalComprobante').modal('show');
    });

    function resetForm() {
        $('#frmComprobante')[0].reset();
        $('#CPB_ID').val('');
        $('#CPB_NUMERO').val(1);
        $('#VEN_ID').val(0);
        $('#CPB_FECHA').val('{{ date("Y-m-d") }}');
        itemsLista  = [];
        itemCounter = 0;
        renderItems();
        if ($.fn.select2) {
            $('#TCO_ID, #CLI_ID').val('').trigger('change');
        }
    }

    /* ── EDITAR ───────────────────────────────────────────── */
    $(document).on('click', '.btnEditar', function() {
        var id = $(this).data('id');
        $.get('{{ url("comprobantes/obtener") }}/' + id, function(res) {
            if (!res.cabecera) { toastr.error('No se pudo cargar el comprobante'); return; }
            var c = res.cabecera;
            resetForm();
            $('#CPB_ID').val(c.CPB_ID);
            $('#CPB_NUMERO').val(c.CPB_NUMERO);
            $('#TCO_ID').val(c.TCO_ID).trigger('change');
            $('#CLI_ID').val(c.CLI_ID).trigger('change');
            $('#MPO_ID').val(c.MPO_ID);
            $('#CPB_SERIE').val(c.CPB_SERIE);
            $('#CPB_FECHA').val(c.CPB_FECHA);
            $('#CPB_MONEDA').val(c.CPB_MONEDA);
            $('#CPB_FORMAPAGO').val(c.CPB_FORMAPAGO);
            $('#CPB_OBSERVACION').val(c.CPB_OBSERVACION);
            $('#VEN_ID').val(c.VEN_ID || 0);

            // Cargar detalles
            res.detalles.forEach(function(d) {
                itemCounter++;
                itemsLista.push({
                    key:         itemCounter,
                    PRO_ID:      d.PRO_ID || 0,
                    descripcion: d.DET_DESCRIPCION,
                    cantidad:    parseFloat(d.DET_CANTIDAD),
                    unidad:      d.DET_UNIDADMEDIDA,
                    precioConIgv: parseFloat(d.DET_PRECIOCONIGV),
                    subtotal:    parseFloat(d.DET_SUBTOTAL),
                    igv:         parseFloat(d.DET_IGV),
                    total:       parseFloat(d.DET_TOTAL),
                    tipoImpuesto: d.DET_TIPOIMPUESTO,
                });
            });
            renderItems();

            $('#modalTitulo').text('Editar Comprobante – ' + c.CPB_SERIENUMERO);
            $('#modalComprobante').modal('show');
        }).fail(function() { toastr.error('Error al cargar comprobante'); });
    });

    /* ── GUARDAR COMPROBANTE (AJAX) ───────────────────────── */
    $('#frmComprobante').on('submit', function(e) {
        e.preventDefault();

        if (itemsLista.length === 0) {
            toastr.warning('Debe agregar al menos un ítem al comprobante');
            return;
        }

        // Serializar items para envío
        var formData = {};
        $(this).serializeArray().forEach(function(f){ formData[f.name] = f.value; });
        formData.items = itemsLista.map(function(item) {
            return {
                PRO_ID:           item.PRO_ID,
                DET_DESCRIPCION:  item.descripcion,
                DET_CANTIDAD:     item.cantidad,
                DET_UNIDADMEDIDA: item.unidad,
                DET_PRECIOCONIGV: item.precioConIgv,
                DET_TIPOIMPUESTO: item.tipoImpuesto,
            };
        });

        var btn = $('#btnGuardar');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Guardando...');

        $.ajax({
            url: '{{ route("comprobantes.guardar") }}',
            method: 'POST',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(res) {
                if (res.success) {
                    toastr.success(res.mensaje + ' – ' + (res.serienumero || ''));
                    $('#modalComprobante').modal('hide');
                    tabla.ajax.reload();
                } else {
                    toastr.error(res.mensaje || 'Error al guardar');
                }
            },
            error: function(xhr) {
                var msg = xhr.responseJSON ? xhr.responseJSON.mensaje : 'Error al guardar';
                toastr.error(msg);
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i>Guardar Comprobante');
            }
        });
    });

    /* ── EMITIR ───────────────────────────────────────────── */
    $(document).on('click', '.btnEmitir', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: '¿Emitir comprobante?',
            text: 'Una vez emitido no podrá editarse.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, emitir',
            cancelButtonText: 'Cancelar'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.post('{{ url("comprobantes/emitir") }}/' + id,
                    { _token: '{{ csrf_token() }}' },
                    function(res) {
                        toastr[res.success ? 'success' : 'error'](res.mensaje);
                        if (res.success) tabla.ajax.reload();
                    }
                ).fail(function() { toastr.error('Error al emitir'); });
            }
        });
    });

    /* ── ANULAR ───────────────────────────────────────────── */
    $(document).on('click', '.btnAnular', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: '¿Anular comprobante?',
            text: 'Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, anular',
            cancelButtonText: 'Cancelar'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.post('{{ url("comprobantes/anular") }}/' + id,
                    { _token: '{{ csrf_token() }}' },
                    function(res) {
                        toastr[res.success ? 'success' : 'error'](res.mensaje);
                        if (res.success) tabla.ajax.reload();
                    }
                ).fail(function() { toastr.error('Error al anular'); });
            }
        });
    });

    /* ── VER JSON SUNAT ───────────────────────────────────── */
    $(document).on('click', '.btnVerJson', function() {
        var id = $(this).data('id');
        $.get('{{ url("comprobantes/json") }}/' + id, function(res) {
            if (!res.success) { toastr.error('No se pudo cargar el JSON'); return; }
            $('#jsonSerieNumero').text(res.serienumero);
            $('#preJson').text(JSON.stringify(res.json, null, 4));
            $('#modalJson').modal('show');
        }).fail(function() { toastr.error('Error al obtener JSON'); });
    });

    /* Copiar JSON al portapapeles */
    $('#btnCopiarJson').on('click', function() {
        var texto = $('#preJson').text();
        navigator.clipboard.writeText(texto).then(function() {
            toastr.success('JSON copiado al portapapeles');
        }).catch(function() {
            toastr.warning('No se pudo copiar automáticamente');
        });
    });

});
</script>
@stop
