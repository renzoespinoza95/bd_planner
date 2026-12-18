<?php

/* --------------------------------------------------
 * 1. Obtener listado de clips agrupados por tipo_clip
 * -------------------------------------------------- */
Flight::route('POST /Sg3h/listaModelo', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    try {
        $base = rtrim($varhost . vari('PICS_MODELO_FULL'), '/');
        $tiposPermitidos = [50, 51, 52, 53];
        
        $descripcionesTipos = [
            50 => 'Flow',
            51 => 'Storyboard',
            52 => 'Imagen AI',
            53 => 'chiste'
        ];

        $modelos = DB::query(
            "SELECT 
                clip_id AS modelo_pmt_id, 
                desc01, 
                desc02, 
                prompt, 
                img, 
                tipo_clip AS tipo_pmt_id, 
                fecha_creacion,
                IFNULL(is_usado, 0) AS is_usado,
                CASE 
                    WHEN img IS NOT NULL AND img <> '' THEN CONCAT(%s, '/', img)
                    ELSE NULL
                END AS img_url
             FROM clip 
             WHERE tipo_clip IN %li 
             ORDER BY clip_id DESC",
            $base,
            $tiposPermitidos
        );

        $resultado = [];
        foreach ($tiposPermitidos as $tId) {
            $filtroModelos = array_values(array_filter($modelos, function ($m) use ($tId) {
                return (int)$m['tipo_pmt_id'] === $tId;
            }));

            $resultado[] = [
                'tipo_pmt_id' => $tId,
                'descripcion' => $descripcionesTipos[$tId],
                'modelos'     => $filtroModelos
            ];
        }

        Flight::json([
            'status' => 'ok',
            'data'   => $resultado
        ]);
    } catch (Exception $e) {
        Flight::json([
            'status' => 'error',
            'msg'    => $e->getMessage()
        ], 500);
    }
});

/* --------------------------------------------------
 * 2. Guardar clips masivo/individual
 * -------------------------------------------------- */
Flight::route('POST /WHOO/guardarTabs', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $tabs = $request->data->getData();

    if (isset($tabs['tabs']) && is_array($tabs['tabs'])) {
        $tabs = $tabs['tabs'];
    }

    if (empty($tabs) || !is_array($tabs)) {
        Flight::json([
            'status' => 'error',
            'msg'    => 'No se recibieron datos o el formato es inválido'
        ], 400);
        return;
    }

    DB::startTransaction();
    try {
        $procesados = [];

        foreach ($tabs as $item) {
            $id        = intval($item['clip_id'] ?? ($item['modelo_pmt_id'] ?? 0));
            $desc01    = trim((string)($item['desc01'] ?? ''));
            $prompt    = (string)($item['prompt'] ?? ($item['promopt'] ?? ''));
            $tipo_clip = !empty($item['tipo_pmt_id']) ? intval($item['tipo_pmt_id']) : (!empty($item['tipo_clip']) ? intval($item['tipo_clip']) : null);

            if ($id > 0) {
                $updateData = [
                    'desc01' => $desc01,
                    'prompt' => $prompt
                ];
                if ($tipo_clip !== null) {
                    $updateData['tipo_clip'] = $tipo_clip;
                }

                DB::update('clip', $updateData, "clip_id=%i", $id);

                $procesados[] = [
                    'clip_id' => $id,
                    'accion'  => 'actualizado'
                ];
            } else if ($desc01 !== '' || $prompt !== '') {
                DB::insert('clip', [
                    'desc01'         => $desc01,
                    'tipo_clip'      => $tipo_clip,
                    'prompt'         => $prompt,
                    'fecha_creacion' => date('Y-m-d H:i:s')
                ]);

                $procesados[] = [
                    'clip_id' => DB::insertId(),
                    'accion'  => 'creado'
                ];
            }
        }

        DB::commit();

        Flight::json([
            'status'     => 'ok',
            'msg'        => 'Clips guardados correctamente',
            'procesados' => $procesados
        ]);
    } catch (Exception $e) {
        DB::rollback();
        Flight::json([
            'status' => 'error',
            'msg'    => $e->getMessage()
        ], 500);
    }
});

/* --------------------------------------------------
 * 3. Eliminar un clip por ID
 * -------------------------------------------------- */
Flight::route('POST /Sg3h/eliminarModelo', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $id = intval($request->data->clip_id ?? ($request->data->modelo_pmt_id ?? 0));

    if ($id <= 0) {
        Flight::json([
            'status' => 'error',
            'msg'    => 'ID de clip no válido'
        ], 400);
        return;
    }

    try {
        DB::delete('clip', 'clip_id=%i', $id);

        Flight::json([
            'status' => 'ok',
            'msg'    => 'Clip eliminado correctamente'
        ]);
    } catch (Exception $e) {
        Flight::json([
            'status' => 'error',
            'msg'    => $e->getMessage()
        ], 500);
    }
});

/* --------------------------------------------------
 * 4. Toggle de estado is_usado por clip_id
 * -------------------------------------------------- */
Flight::route('POST /Sg3h/toggleUsado', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $id = intval($request->data->clip_id ?? ($request->data->modelo_pmt_id ?? 0));

    if ($id <= 0) {
        Flight::json([
            'status' => 'error',
            'msg'    => 'ID de clip no válido'
        ], 400);
        return;
    }

    try {
        $actual = DB::queryFirstField("SELECT IFNULL(is_usado, 0) FROM clip WHERE clip_id = %i", $id);
        if ($actual === null) {
            Flight::json(['status' => 'error', 'msg' => 'Clip no encontrado'], 404);
            return;
        }

        $nuevoValor = ((int)$actual === 1) ? 0 : 1;
        DB::update('clip', ['is_usado' => $nuevoValor], 'clip_id=%i', $id);

        Flight::json([
            'status'   => 'ok',
            'is_usado' => $nuevoValor
        ]);
    } catch (Exception $e) {
        Flight::json([
            'status' => 'error',
            'msg'    => $e->getMessage()
        ], 500);
    }
});