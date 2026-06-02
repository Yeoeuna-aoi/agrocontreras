@extends('layouts.admin')

@section('title', 'Editar Estado Civil')
@section('page_title', 'Estado Civil')
@section('page_subtitle', 'Editar Registro')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('estado_civil.index') }}">Estado Civil</a></li>
    <li class="breadcrumb-item active">Editar #{{ $estadoCivil->ETC_ID }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6 col-lg-5">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-2"></i>Editando: <em>{{ $estadoCivil->ETC_DESCRIPCION }}</em>
                </h3>
                <div class="card-tools">
                    <span class="badge badge-secondary">ID #{{ $estadoCivil->ETC_ID }}</span>
                </div>
            </div>
            <form action="{{ route('estado_civil.update', $estadoCivil->ETC_ID) }}" method="POST" class="form-crud">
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

                    <div class="form-group">
                        <label>ID</label>
                        <input type="text" class="form-control bg-light" value="{{ $estadoCivil->ETC_ID }}" disabled>
                        <small class="text-muted">El ID es asignado automáticamente y no se puede modificar.</small>
                    </div>

                    <div class="form-group">
                        <label for="ETC_DESCRIPCION">
                            Descripción <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="ETC_DESCRIPCION"
                            id="ETC_DESCRIPCION"
                            class="form-control @error('ETC_DESCRIPCION') is-invalid @enderror"
                            value="{{ old('ETC_DESCRIPCION', $estadoCivil->ETC_DESCRIPCION) }}"
                            maxlength="50"
                            data-maxlength="50"
                            autofocus
                            required
                        >
                        @error('ETC_DESCRIPCION')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="ETC_ESTADO">
                            Estado <span class="text-danger">*</span>
                        </label>
                        <select name="ETC_ESTADO" id="ETC_ESTADO"
                                class="form-control @error('ETC_ESTADO') is-invalid @enderror" required>
                            <option value="1" {{ old('ETC_ESTADO', $estadoCivil->ETC_ESTADO) == 1 ? 'selected' : '' }}>
                                ✅ Activo
                            </option>
                            <option value="2" {{ old('ETC_ESTADO', $estadoCivil->ETC_ESTADO) == 2 ? 'selected' : '' }}>
                                ❌ Inactivo
                            </option>
                        </select>
                        @error('ETC_ESTADO')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label>Fecha de Registro</label>
                        <input type="text" class="form-control bg-light"
                               value="{{ $estadoCivil->ETC_FECHAREG }}" disabled>
                    </div>

                </div>
                <div class="card-footer d-flex align-items-center">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Actualizar
                    </button>
                    <a href="{{ route('estado_civil.index') }}" class="btn btn-secondary ml-2">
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
