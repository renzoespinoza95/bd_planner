<?php

Flight::route('GET /pago_gasto01', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    include $path_public . '/admin/tab_pago_gasto/inicio.php';
});

Flight::route('GET /pago_gasto', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $data = [
        'title'   => 'Control de Gastos y Pagos',
        'varhost' => $varhost,
        'apphost' => $apphost,
        'favicon' => $varhost . '/public/ico/vxwdbr.png',
    ];

    $basePath = VARPATH . '/public/admin/tab_pago_gasto/comp';

    $partials = [
        'head'         => file_get_contents($basePath . '/head.html'),
        'header_bar'   => file_get_contents($basePath . '/header_bar.html'),
        'panel_gastos' => file_get_contents($basePath . '/panel_gastos.html'),
        'panel_pagos'  => file_get_contents($basePath . '/panel_pagos.html'),
        'modal_gasto'  => file_get_contents($basePath . '/modal_gasto.html'),
        'modal_pago'   => file_get_contents($basePath . '/modal_pago.html'),
        'toast'        => file_get_contents($basePath . '/toast.html'),
        'scripts'      => file_get_contents($basePath . '/scripts.html'),
    ];

    echo (new Mustache)->render(
        file_get_contents(VARPATH . '/public/admin/tab_pago_gasto/pago_gasto.html'),
        $data,
        $partials
    );
});

// Inclusión de endpoints modulares (máximo 5 funciones por archivo)
include __DIR__ . '/api/control01.php';
include __DIR__ . '/api/control02.php';