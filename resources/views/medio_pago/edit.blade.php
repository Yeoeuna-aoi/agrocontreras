@extends('layouts.admin')

@section('title', 'Editar Medio de Pago')
@section('page_title', 'Medios de Pago')
@section('page_subtitle', 'Editar Registro')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('medio_pago.index') }}">Medios de Pago</a></li>
    <li class="breadcrumb-item active">Editar {{ $medioPago->MPO_ID }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-7 col-lg-6">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-2"></i>Editando: <em>{{ $medioPago->MPO_DESCRIPCION }}</em>
                </h3>
                <div class="card-tools">
                    <span class="badge badge-dark" style="font-size:13px;letter-spacing:1px;">
                        {{ $medioPago->MPO_ID }}
                    </span>
                </div>
            </div>
            <form action="{{ route('medio_pago.update', $medioPago->MPO_ID) }}" method="POST" class="form-crud">
                @csrf
                @method('PUT')
                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2 pl-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>ID</label>
                                <input type="text" class="form-control bg-light font-weight-bold text-uppercase"
                                       value="{{ $medioPago->MPO_ID }}" disabled style="letter-spacing:2px;">
                                <small class="text-muted">El ID no puede modificarse.</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="MPO_SUNAT">
                                    Código SUNAT <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="MPO_SUNAT"
                                    id="MPO_SUNAT"
                                    class="form-control @error('MPO_SUNAT') is-invalid @enderror"
                                    value="{{ old('MPO_SUNAT', $medioPago->MPO_SUNAT) }}"
                                    maxlength="3"
                                    data-maxlength="3"
                                    required
                                >
                                @error('MPO_SUNAT')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="MPO_DESCRIPCION">
                            Descripción <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="MPO_DESCRIPCION"
                            id="MPO_DESCRIPCION"
                            class="form-control @error('MPO_DESCRIPCION') is-invalid @enderror"
                            value="{{ old('MPO_DESCRIPCION', $medioPago->MPO_DESCRIPCION) }}"
                            maxlength="100"
                            data-maxlength="100"
                            autofocus
                            required
                        >
                        @error('MPO_DESCRIPCION')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="MPO_ESTADO">
                            Estado <span class="text-danger">*</span>
                        </label>
                        <select name="MPO_ESTADO" id="MPO_ESTADO"
                                class="form-control @error('MPO_ESTADO') is-invalid @enderror" required>
                            <option value="1" {{ old('MPO_ESTADO', $medioPago->MPO_ESTADO) == 1 ? 'selected' : '' }}>
                                ✅ Activo
                            </option>
                            <option value="2" {{ old('MPO_ESTADO', $medioPago->MPO_ESTADO) == 2 ? 'selected' : '' }}>
                                ❌ Inactivo
                            </option>
                        </select>
                        @error('MPO_ESTADO')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label>Fecha de Registro</label>
                        <input type="text" class="form-control bg-light"
                               value="{{ $medioPago->MPO_FECHAREG }}" disabled>
                    </div>

                </div>
                <div class="card-footer d-flex align-items-center">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Actualizar
                    </button>
                    <a href="{{ route('medio_pago.index') }}" class="btn btn-secondary ml-2">
                        <i class="fas fa-arrow-left mr-1"></i> Volver
                    </a>
                    <span class="text-danger ml-3" style="font-size:12px;">
                        <i class="fas fa-asterisk mr-1" style="font-size:8px;"></i>Campos obligatorios
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
