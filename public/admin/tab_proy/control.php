<?php
/* -------------------------------
 * Vista /tab3
 * ------------------------------- */
Flight::route('GET /proy/inicio', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public;                          // asegúrate de tener esta var en tu bootstrap
    include $path_public . '/admin/tab_proy/inicio.php';
});


function jsonOut($data) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
}

/* LISTAR ----------------------------------------------- */
Flight::route('GET /proy/listar', function () {
    DB::query("SET NAMES 'utf8'");
    $rows = DB::query('SELECT proy_id, descripcion
                       FROM proy
                       ORDER BY proy_id DESC');
    jsonOut($rows);
});

/* CREAR ------------------------------------------------ */
Flight::route('POST /proy/crear', function () {
    $req = json_decode(Flight::request()->getBody(), true);
    $desc = trim($req['descripcion'] ?? '');

    if ($desc === '') {
        Flight::halt(400, 'Descripción obligatoria');
    }

    DB::insert('proy', ['descripcion' => $desc]);
    jsonOut(['id' => DB::insertId(), 'mensaje' => 'creado']);
});

/* EDITAR ----------------------------------------------- */
Flight::route('POST /proy/editar', function () {
    $req = json_decode(Flight::request()->getBody(), true);
    $id   = intval($req['proy_id'] ?? 0);
    $desc = trim($req['descripcion'] ?? '');

    if (!$id || $desc === '') {
        Flight::halt(400, 'Datos inválidos');
    }

    DB::update('proy', ['descripcion' => $desc], 'proy_id = %i', $id);
    jsonOut(['mensaje' => 'actualizado']);
});

/* ELIMINAR --------------------------------------------- */
Flight::route('POST /proy/eliminar', function () {
    $req = json_decode(Flight::request()->getBody(), true);
    $id  = intval($req['id'] ?? 0);

    if (!$id) {
        Flight::halt(400, 'ID inválido');
    }

    DB::delete('proy', 'proy_id = %i', $id);
    jsonOut(['mensaje' => 'eliminado']);
});

