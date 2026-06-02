@extends('layouts.admin')

  @section('title', 'Tipo Comprobante')
  @section('page_title', 'Tipo de Comprobante')
  @section('page_subtitle', 'Gestión de tipos de comprobante')

  @section('breadcrumb')
      <li class="breadcrumb-item active">Tipo Comprobante</li>
  @endsection

  @section('content')
  <div class="card card-primary card-outline shadow-sm">
      <div class="card-header d-flex align-items-center">
          <h3 class="card-title mb-0">
              <i class="fas fa-file-invoice mr-2"></i> Listado de Tipos de Comprobante
          </h3>
          <div class="ml-auto">
              <span class="badge badge-secondary mr-2">{{ count($comprobantes) }} registros</span>
              <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalCrear">
                  <i class="fas fa-plus mr-1"></i> Nuevo
              </button>
          </div>
      </div>

      {{-- Mensajes flash --}}
      @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show mx-3 mt-3 mb-0">
              <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
              <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
          </div>
      @endif
      @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3 mb-0">
              <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
              <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
          </div>
      @endif

      <div class="card-body p-0">
          <div class="table-responsive">
              <table class="table table-hover table-striped table-sm mb-0">
                  <thead class="thead-dark">
                      <tr>
                          <th style="width:55px;">ID</th>
                          <th>Descripción</th>
                          <th style="width:110px;">Abrev.</th>
                          <th style="width:75px;">SUNAT</th>
                          <th style="width:90px;">IGV</th>
                          <th style="width:110px;">F. Inicio</th>
                          <th style="width:110px;">F. Final</th>
                          <th style="width:85px;">Estado</th>
                          <th style="width:75px;">Tipo</th>
                          <th style="width:110px;" class="text-center">Acciones</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse($comprobantes as $item)
                      <tr>
                          <td class="font-weight-bold">{{ $item['TCO_ID'] }}</td>
                          <td>{{ $item['TCO_DESCRIPCION'] }}</td>
                          <td>{{ $item['TCO_ABREV'] }}</td>
                          <td><span class="badge badge-info">{{ $item['TCO_SUNAT'] }}</span></td>
                          <td>
                              @if($item['TCO_IGV'] == 1)
                                  <span class="badge badge-success">Aplica</span>
                              @else
                                  <span class="badge badge-warning">No aplica</span>
                              @endif
                          </td>
                          <td>{{ $item['TCO_INICIO'] }}</td>
                          <td>{{ $item['TCO_FINAL'] ?? '—' }}</td>
                          <td>
                              @if($item['TCO_ESTADO'] == 1)
                                  <span class="badge badge-success">Activo</span>
                              @else
                                  <span class="badge badge-secondary">Inactivo</span>
                              @endif
                          </td>
                          <td>
                              @php
                                  $tipos = [1 => 'Ingresos', 2 => 'Egresos', 3 => 'Mixto'];
                              @endphp
                              {{ $tipos[$item['TCO_TIPO']] ?? $item['TCO_TIPO'] }}
                          </td>
                          <td class="text-center">
                              {{-- Botón Editar --}}
                              <button type="button"
                                  class="btn btn-warning btn-xs btn-editar"
                                  data-toggle="modal"
                                  data-target="#modalEditar"
                                  data-id="{{ $item['TCO_ID'] }}"
                                  data-descripcion="{{ $item['TCO_DESCRIPCION'] }}"
                                  data-abrev="{{ $item['TCO_ABREV'] }}"
                                  data-sunat="{{ $item['TCO_SUNAT'] }}"
                                  data-igv="{{ $item['TCO_IGV'] }}"
                                  data-inicio="{{ $item['TCO_INICIO'] }}"
                                  data-final="{{ $item['TCO_FINAL'] }}"
                                  data-estado="{{ $item['TCO_ESTADO'] }}"
                                  data-tipo="{{ $item['TCO_TIPO'] }}"
                                  title="Editar">
                                  <i class="fas fa-edit"></i>
                              </button>

                              {{-- Botón Eliminar --}}
                              <form action="{{ route('tipo-comprobante.destroy', $item['TCO_ID']) }}"
                                    method="POST" class="d-inline form-eliminar">
                                  @csrf
                                  @method('DELETE')
                                  <button type="submit" class="btn btn-danger btn-xs" title="Eliminar"
                                      onclick="return confirm('¿Eliminar el comprobante #{{ $item['TCO_ID'] }}?')">
                                      <i class="fas fa-trash"></i>
                                  </button>
                              </form>
                          </td>
                      </tr>
                      @empty
                      <tr>
                          <td colspan="10" class="text-center text-muted py-4">
                              <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                              No hay registros. Haz clic en <strong>Nuevo</strong> para agregar.
                          </td>
                      </tr>
                      @endforelse
                  </tbody>
              </table>
          </div>
      </div>
  </div>

  {{-- ===================== MODAL CREAR ===================== --}}
  <div class="modal fade" id="modalCrear" tabindex="-1">
      <div class="modal-dialog modal-lg">
          <div class="modal-content">
              <form action="{{ route('tipo-comprobante.store') }}" method="POST">
                  @csrf
                  <div class="modal-header bg-primary text-white">
                      <h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Registrar Tipo de Comprobante</h5>
                      <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                  </div>
                  <div class="modal-body">
                      <div class="row">
                          <div class="col-md-8">
                              <div class="form-group">
                                  <label>Descripción <span class="text-danger">*</span></label>
                                  <input type="text" name="TCO_DESCRIPCION" class="form-control"
                                      placeholder="Ej: Factura Electrónica" maxlength="120" required>
                              </div>
                          </div>
                          <div class="col-md-4">
                              <div class="form-group">
                                  <label>Abreviatura</label>
                                  <input type="text" name="TCO_ABREV" class="form-control"
                                      placeholder="Ej: FAC" maxlength="60">
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Cód. SUNAT <span class="text-danger">*</span></label>
                                  <input type="text" name="TCO_SUNAT" class="form-control"
                                      placeholder="01" maxlength="2" required>
                              </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>IGV <span class="text-danger">*</span></label>
                                  <select name="TCO_IGV" class="form-control" required>
                                      <option value="1">Aplica</option>
                                      <option value="2">No aplica</option>
                                  </select>
                              </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Estado <span class="text-danger">*</span></label>
                                  <select name="TCO_ESTADO" class="form-control" required>
                                      <option value="1">Activo</option>
                                      <option value="2">Inactivo</option>
                                  </select>
                              </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Tipo <span class="text-danger">*</span></label>
                                  <select name="TCO_TIPO" class="form-control" required>
                                      <option value="1">Ingresos</option>
                                      <option value="2">Egresos</option>
                                      <option value="3">Mixto</option>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-md-4">
                              <div class="form-group">
                                  <label>Fecha Inicio <span class="text-danger">*</span></label>
                                  <input type="date" name="TCO_INICIO" class="form-control" required>
                              </div>
                          </div>
                          <div class="col-md-4">
                              <div class="form-group">
                                  <label>Fecha Final</label>
                                  <input type="date" name="TCO_FINAL" class="form-control">
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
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
      <div class="modal-dialog modal-lg">
          <div class="modal-content">
              <form id="formEditar" method="POST">
                  @csrf
                  @method('PUT')
                  <div class="modal-header bg-warning">
                      <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Editar Tipo de Comprobante</h5>
                      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                  </div>
                  <div class="modal-body">
                      <div class="row">
                          <div class="col-md-8">
                              <div class="form-group">
                                  <label>Descripción <span class="text-danger">*</span></label>
                                  <input type="text" name="TCO_DESCRIPCION" id="edit_descripcion"
                                      class="form-control" maxlength="120" required>
                              </div>
                          </div>
                          <div class="col-md-4">
                              <div class="form-group">
                                  <label>Abreviatura</label>
                                  <input type="text" name="TCO_ABREV" id="edit_abrev"
                                      class="form-control" maxlength="60">
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Cód. SUNAT <span class="text-danger">*</span></label>
                                  <input type="text" name="TCO_SUNAT" id="edit_sunat"
                                      class="form-control" maxlength="2" required>
                              </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>IGV <span class="text-danger">*</span></label>
                                  <select name="TCO_IGV" id="edit_igv" class="form-control" required>
                                      <option value="1">Aplica</option>
                                      <option value="2">No aplica</option>
                                  </select>
                              </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Estado <span class="text-danger">*</span></label>
                                  <select name="TCO_ESTADO" id="edit_estado" class="form-control" required>
                                      <option value="1">Activo</option>
                                      <option value="2">Inactivo</option>
                                  </select>
                              </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Tipo <span class="text-danger">*</span></label>
                                  <select name="TCO_TIPO" id="edit_tipo" class="form-control" required>
                                      <option value="1">Ingresos</option>
                                      <option value="2">Egresos</option>
                                      <option value="3">Mixto</option>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-md-4">
                              <div class="form-group">
                                  <label>Fecha Inicio <span class="text-danger">*</span></label>
                                  <input type="date" name="TCO_INICIO" id="edit_inicio"
                                      class="form-control" required>
                              </div>
                          </div>
                          <div class="col-md-4">
                              <div class="form-group">
                                  <label>Fecha Final</label>
                                  <input type="date" name="TCO_FINAL" id="edit_final"
                                      class="form-control">
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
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
      // Cargar datos al modal Editar
      document.querySelectorAll('.btn-editar').forEach(function(btn) {
          btn.addEventListener('click', function() {
              var id          = this.dataset.id;
              var descripcion = this.dataset.descripcion;
              var abrev       = this.dataset.abrev;
              var sunat       = this.dataset.sunat;
              var igv         = this.dataset.igv;
              var inicio      = this.dataset.inicio;
              var final       = this.dataset.final;
              var estado      = this.dataset.estado;
              var tipo        = this.dataset.tipo;

              document.getElementById('formEditar').action = '/tipo-comprobante/' + id;
              document.getElementById('edit_descripcion').value = descripcion;
              document.getElementById('edit_abrev').value       = abrev;
              document.getElementById('edit_sunat').value       = sunat;
              document.getElementById('edit_igv').value         = igv;
              document.getElementById('edit_inicio').value      = inicio ? inicio.substring(0,10) : '';
              document.getElementById('edit_final').value       = final ? final.substring(0,10) : '';
              document.getElementById('edit_estado').value      = estado;
              document.getElementById('edit_tipo').value        = tipo;
          });
      });
  </script>
  @endpush
  