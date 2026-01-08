<?php
// /routes/tipo_pmt.php

// INICIO (incluye la vista con el frontend)
Flight::route('GET /tipo_pmt/inicio', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public; // asegúrate de tener esta var en tu bootstrap
    include $path_public . '/admin/tab_tipo_pmt/inicio.php';
});

// LISTAR
Flight::route('GET /tipo_pmt/listar', function() {
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
    $rows = DB::query("SELECT tipo_pmt_id, descripcion FROM tipo_pmt ORDER BY tipo_pmt_id DESC");
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);
});

// CREAR
Flight::route('POST /tipo_pmt/crear', function() {
    $data = Flight::request()->data->getData();
    $descripcion = trim((string)($data['descripcion'] ?? ''));

    if ($descripcion === '') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status'=>'error','msg'=>'Descripción requerida'], JSON_UNESCAPED_UNICODE);
        return;
    }

    DB::insert('tipo_pmt', [
      'descripcion' => $descripcion
    ]);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status'=>'ok'], JSON_UNESCAPED_UNICODE);
});

// EDITAR
Flight::route('POST /tipo_pmt/editar', function() {
    $data = Flight::request()->data->getData();
    $tipo_pmt_id = intval($data['tipo_pmt_id'] ?? 0);
    $descripcion = trim((string)($data['descripcion'] ?? ''));

    if ($tipo_pmt_id <= 0 || $descripcion === '') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status'=>'error','msg'=>'Datos inválidos'], JSON_UNESCAPED_UNICODE);
        return;
    }

    DB::update('tipo_pmt', [
      'descripcion' => $descripcion
    ], "tipo_pmt_id=%i", $tipo_pmt_id);

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status'=>'ok'], JSON_UNESCAPED_UNICODE);
});

// ELIMINAR
Flight::route('POST /tipo_pmt/eliminar', function() {
    $data = Flight::request()->data->getData();
    $tipo_pmt_id = intval($data['tipo_pmt_id'] ?? 0);

    if ($tipo_pmt_id <= 0) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status'=>'error','msg'=>'ID inválido'], JSON_UNESCAPED_UNICODE);
        return;
    }

    DB::delete('tipo_pmt', "tipo_pmt_id=%i", $tipo_pmt_id);

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status'=>'ok'], JSON_UNESCAPED_UNICODE);
});
