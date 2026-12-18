<?php

/* --------------------------------------------------
 * 1. Obtener listado de imágenes por clip_id
 * -------------------------------------------------- */
Flight::route('POST /ModImg/listar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $clip_id = intval($request->data->clip_id ?? ($request->data->modelo_pmt_id ?? 0));

    if ($clip_id <= 0) {
        Flight::json(['status' => 'ok', 'data' => []]);
        return;
    }

    try {
        $imgs = DB::query(
            "SELECT mod_img_id, nombre_archivo, ruta, orden, clip_id 
             FROM mod_img 
             WHERE clip_id = %i 
             ORDER BY orden ASC, mod_img_id ASC",
            $clip_id
        );
        Flight::json(['status' => 'ok', 'data' => $imgs]);
    } catch (Exception $e) {
        Flight::json(['status' => 'error', 'msg' => $e->getMessage()], 500);
    }
});

/* --------------------------------------------------
 * 2. Registrar imagen subida desde Flask/Bunny CDN en mod_img
 * -------------------------------------------------- */
Flight::route('POST /ModImg/subir', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request        = Flight::request();
    $clip_id        = intval($request->data->clip_id ?? ($request->data->modelo_pmt_id ?? 0));
    $nombreArchivo  = trim((string)($request->data->nombre_archivo ?? ''));
    $urlRemota      = trim((string)($request->data->url ?? ($request->data->ruta ?? '')));

    if ($clip_id <= 0 || $urlRemota === '') {
        Flight::json([
            'status' => 'error',
            'msg'    => 'Datos insuficientes (clip_id o URL de imagen faltante)'
        ], 400);
        return;
    }

    if ($nombreArchivo === '') {
        $nombreArchivo = basename(parse_url($urlRemota, PHP_URL_PATH)) ?: ('img_' . uniqid() . '.jpg');
    }

    try {
        $ultimoOrden = DB::queryFirstField(
            "SELECT MAX(orden) FROM mod_img WHERE clip_id = %i",
            $clip_id
        );
        $nuevoOrden = ($ultimoOrden !== null) ? intval($ultimoOrden) + 1 : 1;

        DB::insert('mod_img', [
            'nombre_archivo' => $nombreArchivo,
            'ruta'           => $urlRemota,
            'orden'          => $nuevoOrden,
            'clip_id'        => $clip_id,
            'fecha_creacion' => date('Y-m-d H:i:s')
        ]);

        $idGenerado = DB::insertId();

        Flight::json([
            'status' => 'ok',
            'data'   => [
                'mod_img_id'     => $idGenerado,
                'nombre_archivo' => $nombreArchivo,
                'ruta'           => $urlRemota,
                'orden'          => $nuevoOrden,
                'clip_id'        => $clip_id
            ]
        ]);
    } catch (Exception $e) {
        Flight::json(['status' => 'error', 'msg' => $e->getMessage()], 500);
    }
});

/* --------------------------------------------------
 * 3. Actualizar orden mediante Drag and Drop
 * -------------------------------------------------- */
Flight::route('POST /ModImg/ordenar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $ordenes = $request->data->ordenes ?? [];

    if (!is_array($ordenes)) {
        Flight::json(['status' => 'error', 'msg' => 'Formato no válido'], 400);
        return;
    }

    foreach ($ordenes as $item) {
        $id  = intval($item['mod_img_id'] ?? 0);
        $pos = intval($item['orden'] ?? 0);
        if ($id > 0) {
            DB::update('mod_img', ['orden' => $pos], 'mod_img_id=%i', $id);
        }
    }

    Flight::json(['status' => 'ok']);
});

/* --------------------------------------------------
 * 4. Eliminar registro BD (y archivo físico solo si es ruta local)
 * -------------------------------------------------- */
Flight::route('POST /ModImg/eliminar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request    = Flight::request();
    $mod_img_id = intval($request->data->mod_img_id ?? 0);

    if ($mod_img_id <= 0) {
        Flight::json(['status' => 'error', 'msg' => 'ID inválido'], 400);
        return;
    }

    $registro = DB::queryFirstRow("SELECT ruta FROM mod_img WHERE mod_img_id = %i", $mod_img_id);
    if ($registro) {
        $ruta = (string)($registro['ruta'] ?? '');
        if ($ruta !== '' && !preg_match('/^https?:\/\//i', $ruta) && file_exists($ruta)) {
            @unlink($ruta);
        }
        DB::delete('mod_img', 'mod_img_id=%i', $mod_img_id);
    }

    Flight::json(['status' => 'ok']);
});
