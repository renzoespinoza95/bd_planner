<?php

Flight::route('GET /editor01', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    include $path_public . '/admin/tab_editor/inicio.php';
});

Flight::route('GET /editor', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $data = [
        'title'        => 'Clips',
        'varhost'      => $varhost,
        'apphost'      => $apphost,
        'favicon'      => $varhost . '/public/ico/vxwdbr.png',
        'font_size_px' => 20,
        'line_height'  => 1.4,
    ];

    $basePath = VARPATH . '/public/admin/tab_editor/comp_editor';

    $partials = [
        'head'          => file_get_contents($basePath . '/head.html'),
        'tabs_bar'      => file_get_contents($basePath . '/tabs_bar.html'),
        'editor_area'   => file_get_contents($basePath . '/editor_area.html'),
        'sidebar_imgs'  => file_get_contents($basePath . '/sidebar_imgs.html'),
        'floating_btns' => file_get_contents($basePath . '/floating_btns.html'),
        'toast'         => file_get_contents($basePath . '/toast.html'),
        'modal_pmt'     => file_get_contents($basePath . '/modal_pmt.html'),
        'modal_tab'     => file_get_contents($basePath . '/modal_tab.html'),
        'modal_tipo53'  => file_get_contents($basePath . '/modal_tipo53.html'),
        'scripts'       => file_get_contents($basePath . '/scripts.html'),
    ];

    echo (new Mustache)->render(
        file_get_contents(VARPATH . '/public/admin/tab_editor/editor.html'),
        $data,
        $partials
    );
});

// Inclusión de endpoints modulares (máximo 5 funciones por archivo)
include __DIR__ . '/api/control01.php';
include __DIR__ . '/api/control02.php';