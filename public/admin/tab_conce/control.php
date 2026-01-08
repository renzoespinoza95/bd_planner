<?php
/* -------------------------------
 * Vista /tab3
 * ------------------------------- */
Flight::route('GET /conce/inicio', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public;                          // asegúrate de tener esta var en tu bootstrap
    include $path_public . '/admin/tab_conce/inicio.php';
});

/* --------- LISTAR --------- */
Flight::route('GET /conce/listar', function () {
    DB::query("SET NAMES 'utf8'");
    $rows = DB::query("
        SELECT c.conce_id, c.cod, c.descripcion, c.is_visible,
               c.monto,       
               c.proy_id, p.descripcion AS proy_descripcion
        FROM   conce c
        LEFT   JOIN proy p ON p.proy_id = c.proy_id
        ORDER  BY c.conce_id DESC
    ");
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);
});

/* --------- CREAR --------- */
Flight::route('POST /conce/crear', function () {
    DB::query("SET NAMES 'utf8'");
    $d = Flight::request()->data;       // JSON → objeto
    $id = DB::insert('conce', [
        'cod'         => $d->cod,
        'descripcion' => $d->descripcion,
        'is_visible'  => $d->is_visible,
        'monto'       => isset($d->monto) ? $d->monto : 0,
        'proy_id'     => $d->proy_id
    ]);
    $nuevo = DB::queryFirstRow("
        SELECT c.*, p.descripcion AS proy_descripcion
        FROM   conce c
        LEFT   JOIN proy p ON p.proy_id = c.proy_id
        WHERE  c.conce_id = %i", $id
    );
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($nuevo, JSON_UNESCAPED_UNICODE);
});

/* --------- EDITAR --------- */
Flight::route('POST /conce/editar', function () {
    DB::query("SET NAMES 'utf8'");
    $d = Flight::request()->data;
    DB::update('conce', [
        'cod'         => $d->cod,
        'descripcion' => $d->descripcion,
        'is_visible'  => $d->is_visible,
        'proy_id'     => $d->proy_id,
        'monto'       => isset($d->monto) ? $d->monto : 0
    ], 'conce_id = %i', $d->conce_id);
    echo json_encode(['success' => true]);
});

/* --------- ELIMINAR --------- */
Flight::route('POST /conce/eliminar', function () {
    DB::query("SET NAMES 'utf8'");
    $id = Flight::request()->data->conce_id;
    DB::delete('conce', 'conce_id = %i', $id);
    echo json_encode(['success' => true]);
});
?>
