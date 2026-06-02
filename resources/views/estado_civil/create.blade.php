@extends('layouts.admin')

@section('title', 'Nuevo Estado Civil')
@section('page_title', 'Estado Civil')
@section('page_subtitle', 'Nuevo Registro')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('estado_civil.index') }}">Estado Civil</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6 col-lg-5">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-plus-circle mr-2"></i>Nuevo Estado Civil</h3>
            </div>
            <form action="{{ route('estado_civil.store') }}" method="POST" class="form-crud">
                @csrf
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
                        <label for="ETC_DESCRIPCION">
                            Descripción <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="ETC_DESCRIPCION"
                            id="ETC_DESCRIPCION"
                            class="form-control @error('ETC_DESCRIPCION') is-invalid @enderror"
                            placeholder="Ej: Soltero/a"
                            value="{{ old('ETC_DESCRIPCION') }}"
                            maxlength="50"
                            data-maxlength="50"
                            autofocus
                            required
                        >
                        @error('ETC_DESCRIPCION')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Ingresa la denominación del estado civil.</small>
                    </div>

                    <div class="form-group">
                        <label for="ETC_ESTADO">
                            Estado <span class="text-danger">*</span>
                        </label>
                        <select name="ETC_ESTADO" id="ETC_ESTADO"
                                class="form-control @error('ETC_ESTADO') is-invalid @enderror" required>
                            <option value="">— Seleccione —</option>
                            <option value="1" {{ old('ETC_ESTADO', '1') == '1' ? 'selected' : '' }}>
                                ✅ Activo
                            </option>
                            <option value="2" {{ old('ETC_ESTADO') == '2' ? 'selected' : '' }}>
                                ❌ Inactivo
                            </option>
                        </select>
                        @error('ETC_ESTADO')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
                <div class="card-footer d-flex align-items-center">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Guardar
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
