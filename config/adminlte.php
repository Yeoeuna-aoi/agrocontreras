<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Título
    |--------------------------------------------------------------------------
    | Aquí puedes cambiar el título por defecto de tu panel de administración.
    */
    'title' => 'AgroContreras',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    | Aquí puedes activar el favicon del panel.
    */
    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Fuentes de Google
    |--------------------------------------------------------------------------
    | Permite o bloquea el uso de fuentes externas de Google.
    | Desactivarlas puede ser útil si el acceso a internet está restringido.
    */
    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Logo del Panel
    |--------------------------------------------------------------------------
    | Aquí puedes cambiar el logo del panel de administración.
    */
    'logo' => '<b>Agro</b>Contreras',
    'logo_img' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'AgroContreras',

    /*
    |--------------------------------------------------------------------------
    | Logo de Autenticación
    |--------------------------------------------------------------------------
    | Logo alternativo para las pantallas de login y registro.
    | Si está desactivado se usará el logo del panel.
    */
    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'AgroContreras',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Animación de Precarga (Preloader)
    |--------------------------------------------------------------------------
    | Modos disponibles: 'fullscreen' o 'cwrapper'.
    */
    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'AdminLTE Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menú de Usuario
    |--------------------------------------------------------------------------
    | Activa y configura el menú de usuario en la barra superior.
    */
    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Diseño (Layout)
    |--------------------------------------------------------------------------
    | Configura el diseño general del panel de administración.
    */
    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => null,
    'layout_fixed_navbar' => null,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Clases CSS — Vistas de Autenticación
    |--------------------------------------------------------------------------
    | Cambia el aspecto de las vistas de login y registro.
    */
    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Clases CSS — Panel de Administración
    |--------------------------------------------------------------------------
    | Cambia el aspecto general del panel.
    */
    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Barra Lateral (Sidebar)
    |--------------------------------------------------------------------------
    | Configura el comportamiento de la barra lateral.
    */
    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Barra Lateral Derecha (Panel de Control)
    |--------------------------------------------------------------------------
    | Configura la barra lateral derecha del panel.
    */
    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    | Configura las rutas del panel de administración.
    */
    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Empaquetado de Assets (Laravel Mix / Vite)
    |--------------------------------------------------------------------------
    | Activa la integración con Mix o Vite. Si no usas ninguno, déjalo en false.
    */
    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Ítems del Menú — AgroContreras
    |--------------------------------------------------------------------------
    | Configura la navegación de la barra lateral y la barra superior.
    | Secciones del sistema: Logística, Ventas, Catálogos, Sistema.
    */
    'menu' => [
        // Barra superior (navbar)
        [
            'type'         => 'navbar-search',
            'text'         => 'search',
            'topnav_right' => true,
        ],
        [
            'type'         => 'fullscreen-widget',
            'topnav_right' => true,
        ],

        // Barra lateral (sidebar)
        [
            'type' => 'sidebar-menu-search',
            'text' => 'search',
        ],

        // Inicio
        [
            'text' => 'Inicio',
            'url'  => 'home',
            'icon' => 'fas fa-fw fa-tachometer-alt',
        ],

        // Sección Logística
        ['header' => 'LOGÍSTICA'],
        [
            'text' => 'Notas de Ingreso',
            'url'  => 'notas-ingreso',
            'icon' => 'fas fa-fw fa-warehouse',
        ],

        // Sección Ventas
        ['header' => 'VENTAS'],
        [
            'text' => 'Comprobantes',
            'url'  => 'comprobantes',
            'icon' => 'fas fa-fw fa-file-invoice',
        ],

        // Sección Catálogos
        ['header' => 'CATÁLOGOS'],
        [
            'text' => 'Productos',
            'url'  => 'productos',
            'icon' => 'fas fa-fw fa-boxes',
        ],
        [
            'text' => 'Proveedores',
            'url'  => 'proveedores',
            'icon' => 'fas fa-fw fa-truck',
        ],
        [
            'text' => 'Clientes',
            'url'  => 'clientes',
            'icon' => 'fas fa-fw fa-users',
        ],

        // Sección Sistema
        ['header' => 'SISTEMA'],
        [
            'text' => 'Usuarios',
            'url'  => 'usuarios',
            'icon' => 'fas fa-fw fa-user-cog',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Filtros del Menú
    |--------------------------------------------------------------------------
    | Controlan el procesamiento de los ítems del menú (permisos, URLs, etc).
    */
    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins
    |--------------------------------------------------------------------------
    | Activa los plugins que usa el proyecto:
    |   - Datatables: tablas con paginación y búsqueda
    |   - Select2: campos select con búsqueda
    |   - Sweetalert2: alertas y confirmaciones
    |   - Chartjs: gráficas (desactivado, activar si se necesita)
    */
    'plugins' => [
        'Datatables' => [
            'active' => true,   // Activado — usado en listados
            'files' => [
                [
                    'type'     => 'js',
                    'asset'    => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type'     => 'js',
                    'asset'    => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type'     => 'css',
                    'asset'    => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => true,   // Activado — usado en selects de proveedores/productos
            'files' => [
                [
                    'type'     => 'js',
                    'asset'    => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type'     => 'css',
                    'asset'    => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => true,   // Activado — usado en confirmaciones de eliminación
            'files' => [
                [
                    'type'     => 'js',
                    'asset'    => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => false,  // Desactivado — activar si se agregan gráficas
            'files' => [
                [
                    'type'     => 'js',
                    'asset'    => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,  // Desactivado — barra de progreso de carga
            'files' => [
                [
                    'type'     => 'css',
                    'asset'    => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type'     => 'js',
                    'asset'    => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Modo IFrame
    |--------------------------------------------------------------------------
    | Configuración del modo IFrame del panel (pestañas internas).
    | Solo aplica a las vistas que activan este modo.
    */
    'iframe' => [
        'default_tab' => [
            'url'   => null,
            'title' => null,
        ],
        'buttons' => [
            'close'           => true,
            'close_all'       => true,
            'close_all_other' => true,
            'scroll_left'     => true,
            'scroll_right'    => true,
            'fullscreen'      => true,
        ],
        'options' => [
            'loading_screen'    => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items'  => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    | Activa el soporte para Livewire si se usa en el proyecto.
    */
    'livewire' => false,
];
