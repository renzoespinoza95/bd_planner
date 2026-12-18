<?php

/* --------------------------------------------------
 * 1. Listar todos los gastos
 * -------------------------------------------------- */
Flight::route('POST /Gasto/listar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    try {
        $gastos = DB::query(
            "SELECT gasto_id, motivo, monto, IFNULL(is_activo, 1) AS is_activo 
             FROM gasto 
             ORDER BY gasto_id DESC"
        );

        Flight::json([
            'status' => 'ok',
            'data'   => $gastos
        ]);
    } catch (Exception $e) {
        Flight::json(['status' => 'error', 'msg' => $e->getMessage()], 500);
    }
});

/* --------------------------------------------------
 * 2. Guardar (crear o editar) gasto
 * -------------------------------------------------- */
Flight::route('POST /Gasto/guardar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $gasto_id = intval($request->data->gasto_id ?? 0);
    $motivo   = trim((string)($request->data->motivo ?? ''));
    $monto    = floatval($request->data->monto ?? 0);

    if ($motivo === '') {
        Flight::json(['status' => 'error', 'msg' => 'El motivo es requerido'], 400);
        return;
    }

    try {
        if ($gasto_id > 0) {
            DB::update('gasto', [
                'motivo' => $motivo,
                'monto'  => $monto
            ], "gasto_id=%i", $gasto_id);

            Flight::json([
                'status' => 'ok',
                'msg'    => 'Gasto actualizado correctamente',
                'gasto_id' => $gasto_id
            ]);
        } else {
            DB::insert('gasto', [
                'motivo'    => $motivo,
                'monto'     => $monto,
                'is_activo' => 1
            ]);

            Flight::json([
                'status'   => 'ok',
                'msg'      => 'Gasto registrado correctamente',
                'gasto_id' => DB::insertId()
            ]);
        }
    } catch (Exception $e) {
        Flight::json(['status' => 'error', 'msg' => $e->getMessage()], 500);
    }
});

/* --------------------------------------------------
 * 3. Toggle de estado is_activo (activar/desactivar)
 * -------------------------------------------------- */
Flight::route('POST /Gasto/toggleActivo', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $gasto_id = intval($request->data->gasto_id ?? 0);

    if ($gasto_id <= 0) {
        Flight::json(['status' => 'error', 'msg' => 'ID inválido'], 400);
        return;
    }

    try {
        $actual = DB::queryFirstField("SELECT IFNULL(is_activo, 1) FROM gasto WHERE gasto_id = %i", $gasto_id);
        if ($actual === null) {
            Flight::json(['status' => 'error', 'msg' => 'Gasto no encontrado'], 404);
            return;
        }

        $nuevoValor = ((int)$actual === 1) ? 0 : 1;
        DB::update('gasto', ['is_activo' => $nuevoValor], 'gasto_id=%i', $gasto_id);

        Flight::json([
            'status'    => 'ok',
            'is_activo' => $nuevoValor
        ]);
    } catch (Exception $e) {
        Flight::json(['status' => 'error', 'msg' => $e->getMessage()], 500);
    }
});

/* --------------------------------------------------
 * 4. Eliminar gasto (validando restricciones)
 * -------------------------------------------------- */
Flight::route('POST /Gasto/eliminar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $gasto_id = intval($request->data->gasto_id ?? 0);

    if ($gasto_id <= 0) {
        Flight::json(['status' => 'error', 'msg' => 'ID inválido'], 400);
        return;
    }

    try {
        $tienePagos = DB::queryFirstField("SELECT COUNT(*) FROM pago_gasto WHERE gasto_id = %i", $gasto_id);
        if ($tienePagos > 0) {
            Flight::json([
                'status' => 'error',
                'msg'    => 'No se puede eliminar: tiene pagos asociados. Desactívalo en su lugar.'
            ], 400);
            return;
        }

        DB::delete('gasto', 'gasto_id=%i', $gasto_id);
        Flight::json(['status' => 'ok', 'msg' => 'Gasto eliminado correctamente']);
    } catch (Exception $e) {
        Flight::json(['status' => 'error', 'msg' => $e->getMessage()], 500);
    }
});