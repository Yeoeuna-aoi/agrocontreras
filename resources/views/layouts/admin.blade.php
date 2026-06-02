<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AgroContreras — @yield('title', 'Panel de Control')</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    {{-- SweetAlert2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        .nav-sidebar .nav-link p { font-size: 13px; }
        .small-box .icon { font-size: 55px; top: 15px; }
        .table th { font-size: 12px; text-transform: uppercase; letter-spacing: .5px; }
        .table td { vertical-align: middle; font-size: 13px; }
        .btn-sm { font-size: 12px; }
        .brand-text { font-size: 16px; }
        .char-counter { font-size: 11px; color: #6c757d; }
        .char-counter.warning { color: #ffc107; }
        .char-counter.danger  { color: #dc3545; font-weight: 600; }
        .table tbody tr { transition: background-color .15s; }
        .badge-estado { font-size: 11px; padding: 4px 10px; letter-spacing: .3px; }
        .per-page-select { display: inline-block; width: auto; }
        .search-active .form-control { border-color: #007bff; box-shadow: 0 0 0 .15rem rgba(0,123,255,.2); }

        /* SweetAlert2 — ajuste de z-index sobre AdminLTE */
        .swal2-container { z-index: 99999 !important; }
    </style>

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-dark navbar-primary">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link font-weight-bold">
                    🌿 AgroContreras
                </a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user mr-1"></i>
                    <span>admin</span>
                    <i class="fas fa-caret-down ml-1"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-item-text">
                        <strong>Administrador</strong><br>
                        <small class="text-muted">EMPLEADO</small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout.web') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item" style="background:none;border:none;width:100%;text-align:left;cursor:pointer;">
                            <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    {{-- Sidebar --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-text font-weight-bold ml-2">🌿 AgroContreras</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
                <div class="image">
                    <i class="fas fa-user-circle fa-lg text-white"></i>
                </div>
                <div class="info ml-2">
                    <a href="#" class="d-block text-white">admin</a>
                    <small class="text-muted">EMPLEADO</small>
                </div>
            </div>
            @include('layouts.partials.nav')
        </div>
    </aside>

    {{-- Contenido --}}
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark" style="font-size:1.4rem;">
                            @yield('page_title', 'Panel de Control')
                            @hasSection('page_subtitle')
                                <small class="text-muted" style="font-size:.75rem;">@yield('page_subtitle')</small>
                            @endif
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Inicio</a>
                            </li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>

    <footer class="main-footer">
        <strong>AgroContreras &copy; {{ date('Y') }}</strong> &mdash; Sistema de Gestión Agrícola
    </footer>
    <aside class="control-sidebar control-sidebar-dark"></aside>
</div>

{{-- Scripts --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ── Mensajes flash → SweetAlert2 toast ──────────────────────────
@if(session('success'))
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: @json(session('success')),
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
    });
@endif
@if(session('error'))
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: @json(session('error')),
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
    });
@endif
@if(session('warning'))
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'warning',
        title: @json(session('warning')),
        showConfirmButton: false,
        timer: 4500,
        timerProgressBar: true,
    });
@endif

// ── Confirmación de eliminación global con SweetAlert2 ───────────
$(document).on('click', '.btn-delete-modal', function () {
    var $form  = $(this).closest('form');
    var nombre = $(this).data('nombre') || '';

    Swal.fire({
        title: '¿Eliminar registro?',
        html: (nombre ? '<strong>"' + nombre + '"</strong><br>' : '') +
              '<small class="text-danger">Esta acción no se puede deshacer.</small>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e3342f',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash mr-1"></i> Sí, eliminar',
        cancelButtonText:  '<i class="fas fa-times mr-1"></i> Cancelar',
        reverseButtons: true,
    }).then(function (result) {
        if (result.isConfirmed) {
            $form[0].submit();
        }
    });
});

// ── Contador de caracteres global ────────────────────────────────
function initCharCounters() {
    $('[data-maxlength]').each(function () {
        var $input = $(this), max = parseInt($input.data('maxlength'));
        var $counter = $('<small class="char-counter float-right"></small>');
        $input.after($counter);
        function update() {
            var len = $input.val().length, rem = max - len;
            $counter.text(len + ' / ' + max);
            $counter.removeClass('warning danger');
            if (rem <= 5) $counter.addClass('danger');
            else if (rem <= 15) $counter.addClass('warning');
        }
        $input.on('input', update); update();
    });
}

// ── Advertencia de cambios no guardados ──────────────────────────
function initUnsavedWarning() {
    var changed = false;
    $('form.form-crud input, form.form-crud select, form.form-crud textarea')
        .on('change input', function () { changed = true; });
    $('form.form-crud').on('submit', function () { changed = false; });
    $('a:not([data-dismiss])').on('click', function (e) {
        if (changed && !confirm('Tienes cambios sin guardar. ¿Salir de todas formas?'))
            e.preventDefault();
    });
}

// ── Loading en búsquedas ─────────────────────────────────────────
$('form[method="GET"]').on('submit', function () {
    $(this).find('[type="submit"]')
           .html('<i class="fas fa-spinner fa-spin"></i>')
           .prop('disabled', true);
});

$(function () {
    initCharCounters();
    if ($('form.form-crud').length) initUnsavedWarning();
});
</script>

@stack('scripts')
</body>
</html>
