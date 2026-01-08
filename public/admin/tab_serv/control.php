<?php
/* -------------------------------
 * Vista /tab3
 * ------------------------------- */
Flight::route('GET /tabserv', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public;                          // asegúrate de tener esta var en tu bootstrap
    include $path_public . '/admin/tab_serv/inicio.php';
});

