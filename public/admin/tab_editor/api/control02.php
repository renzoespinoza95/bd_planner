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
 * 2. Subir imagen (Paste / Base64 -> Redimensionar a 700px, JPG 70%)
 * -------------------------------------------------- */
Flight::route('POST /ModImg/subir', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $clip_id = intval($request->data->clip_id ?? ($request->data->modelo_pmt_id ?? 0));
    $imagen_base64 = $request->data->imagen_base64 ?? '';

    if ($clip_id <= 0 || empty($imagen_base64)) {
        Flight::json(['status' => 'error', 'msg' => 'Datos insuficientes o clip sin guardar en BD'], 400);
        return;
    }

    $directorioDestino = 'F:/xampp/htdocs/44/';
    if (!is_dir($directorioDestino)) {
        mkdir($directorioDestino, 0777, true);
    }

    if (preg_match('/^data:image\/(\w+);base64,/', $imagen_base64, $type)) {
        $imagen_base64 = substr($imagen_base64, strpos($imagen_base64, ',') + 1);
    }
    $decodedData = base64_decode($imagen_base64);
    if (!$decodedData) {
        Flight::json(['status' => 'error', 'msg' => 'Formato de imagen inválido'], 400);
        return;
    }

    $srcImg = imagecreatefromstring($decodedData);
    if (!$srcImg) {
        Flight::json(['status' => 'error', 'msg' => 'No se pudo procesar la imagen'], 400);
        return;
    }

    $origWidth = imagesx($srcImg);
    $origHeight = imagesy($srcImg);

    $targetWidth = 700;
    if ($origWidth > $targetWidth) {
        $targetHeight = (int)(($origHeight / $origWidth) * $targetWidth);
    } else {
        $targetWidth = $origWidth;
        $targetHeight = $origHeight;
    }

    $dstImg = imagecreatetruecolor($targetWidth, $targetHeight);
    $white = imagecolorallocate($dstImg, 255, 255, 255);
    imagefilledrectangle($dstImg, 0, 0, $targetWidth, $targetHeight, $white);
    imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $targetWidth, $targetHeight, $origWidth, $origHeight);

    $nombreArchivo = 'clip_' . $clip_id . '_' . uniqid() . '.jpg';
    $rutaFisica = $directorioDestino . $nombreArchivo;

    imagejpeg($dstImg, $rutaFisica, 70);
    imagedestroy($srcImg);
    imagedestroy($dstImg);

    $ultimoOrden = DB::queryFirstField(
        "SELECT MAX(orden) FROM mod_img WHERE clip_id = %i",
        $clip_id
    );
    $nuevoOrden = ($ultimoOrden !== null) ? intval($ultimoOrden) + 1 : 1;

    DB::insert('mod_img', [
        'nombre_archivo' => $nombreArchivo,
        'ruta'           => $rutaFisica,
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
            'ruta'           => $rutaFisica,
            'orden'          => $nuevoOrden,
            'clip_id'        => $clip_id
        ]
    ]);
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
        $id = intval($item['mod_img_id'] ?? 0);
        $pos = intval($item['orden'] ?? 0);
        if ($id > 0) {
            DB::update('mod_img', ['orden' => $pos], 'mod_img_id=%i', $id);
        }
    }

    Flight::json(['status' => 'ok']);
});

/* --------------------------------------------------
 * 4. Eliminar imagen física y registro BD
 * -------------------------------------------------- */
Flight::route('POST /ModImg/eliminar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $mod_img_id = intval($request->data->mod_img_id ?? 0);

    if ($mod_img_id <= 0) {
        Flight::json(['status' => 'error', 'msg' => 'ID inválido'], 400);
        return;
    }

    $registro = DB::queryFirstRow("SELECT ruta FROM mod_img WHERE mod_img_id = %i", $mod_img_id);
    if ($registro) {
        if (!empty($registro['ruta']) && file_exists($registro['ruta'])) {
            @unlink($registro['ruta']);
        }
        DB::delete('mod_img', 'mod_img_id=%i', $mod_img_id);
    }

    Flight::json(['status' => 'ok']);
});