<?php
/* -------------------------------
 * Vista /tab3
 * ------------------------------- */
Flight::route('GET /mes/inicio', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public;                          // asegúrate de tener esta var en tu bootstrap
    include $path_public . '/admin/tab_mes/inicio.php';
});

// Listar
Flight::route('GET /mes/listar', function () {
    DB::query("SET NAMES 'utf8'");
    $rows = DB::query('SELECT * FROM mes ORDER BY anio DESC, mes_id DESC');
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);
});

// Crear
Flight::route('POST /mes/crear', function () {
    $d = json_decode(file_get_contents('php://input'), true);
    DB::insert('mes', [
        'anio'      => $d['anio'],
        'nombre'    => $d['nombre'],
        'is_actual' => $d['is_actual']
    ]);
    echo json_encode(['status'=>'ok','mes_id'=>DB::insertId()]);
});

// Editar
Flight::route('POST /mes/editar', function () {
    $d = json_decode(file_get_contents('php://input'), true);
    DB::update('mes', [
        'anio'      => $d['anio'],
        'nombre'    => $d['nombre'],
        'is_actual' => $d['is_actual']
    ], 'mes_id=%i', $d['mes_id']);
    echo json_encode(['status'=>'ok']);
});

// Eliminar
Flight::route('POST /mes/eliminar', function () {
    $d = json_decode(file_get_contents('php://input'), true);
    DB::delete('mes', 'mes_id=%i', $d['mes_id']);
    echo json_encode(['status'=>'ok']);
});
