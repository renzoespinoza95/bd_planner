<?php

/* --------------------------------------------------
 * 1. Listar pagos de gastos (con joins y filtro opcional)
 * -------------------------------------------------- */
Flight::route('POST /PagoGasto/listar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $gasto_id     = intval($request->data->gasto_id ?? 0);
    $fecha_inicio = trim((string)($request->data->fecha_inicio ?? ''));
    $fecha_fin    = trim((string)($request->data->fecha_fin ?? ''));

    try {
        $where = "WHERE 1=1";
        $params = [];

        if ($gasto_id > 0) {
            $where .= " AND p.gasto_id = %i_gasto";
            $params['gasto_id'] = $gasto_id;
        }

        if (!empty($fecha_inicio)) {
            $where .= " AND p.fecha_inicio >= %s_fi";
            $params['fi'] = $fecha_inicio;
        }

        if (!empty($fecha_fin)) {
            $where .= " AND p.fecha_fin <= %s_ff";
            $params['ff'] = $fecha_fin;
        }

        $pagos = DB::query(
            "SELECT 
                p.pago_gasto_id,
                p.gasto_id,
                g.motivo,
                g.monto,
                p.fecha_inicio,
                p.fecha_fin
             FROM pago_gasto p
             INNER JOIN gasto g ON p.gasto_id = g.gasto_id
             $where
             ORDER BY p.fecha_inicio DESC, p.pago_gasto_id DESC",
            $params
        );

        Flight::json([
            'status' => 'ok',
            'data'   => $pagos
        ]);
    } catch (Exception $e) {
        Flight::json(['status' => 'error', 'msg' => $e->getMessage()], 500);
    }
});

/* --------------------------------------------------
 * 2. Guardar (crear o editar) pago_gasto
 * -------------------------------------------------- */
Flight::route('POST /PagoGasto/guardar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $pago_gasto_id = intval($request->data->pago_gasto_id ?? 0);
    $gasto_id      = intval($request->data->gasto_id ?? 0);
    $fecha_inicio  = trim((string)($request->data->fecha_inicio ?? ''));
    $fecha_fin     = trim((string)($request->data->fecha_fin ?? ''));

    if ($gasto_id <= 0 || empty($fecha_inicio) || empty($fecha_fin)) {
        Flight::json(['status' => 'error', 'msg' => 'Todos los campos son obligatorios'], 400);
        return;
    }

    if ($fecha_inicio > $fecha_fin) {
        Flight::json(['status' => 'error', 'msg' => 'La fecha de inicio no puede ser posterior a la fecha de término'], 400);
        return;
    }

    try {
        if ($pago_gasto_id > 0) {
            DB::update('pago_gasto', [
                'gasto_id'     => $gasto_id,
                'fecha_inicio' => $fecha_inicio,
                'fecha_fin'    => $fecha_fin
            ], 'pago_gasto_id=%i', $pago_gasto_id);

            Flight::json(['status' => 'ok', 'msg' => 'Pago actualizado correctamente']);
        } else {
            DB::insert('pago_gasto', [
                'gasto_id'     => $gasto_id,
                'fecha_inicio' => $fecha_inicio,
                'fecha_fin'    => $fecha_fin
            ]);

            Flight::json(['status' => 'ok', 'msg' => 'Pago registrado correctamente', 'id' => DB::insertId()]);
        }
    } catch (Exception $e) {
        Flight::json(['status' => 'error', 'msg' => $e->getMessage()], 500);
    }
});

/* --------------------------------------------------
 * 3. Eliminar pago_gasto
 * -------------------------------------------------- */
Flight::route('POST /PagoGasto/eliminar', function () {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $request = Flight::request();
    $pago_gasto_id = intval($request->data->pago_gasto_id ?? 0);

    if ($pago_gasto_id <= 0) {
        Flight::json(['status' => 'error', 'msg' => 'ID inválido'], 400);
        return;
    }

    try {
        DB::delete('pago_gasto', 'pago_gasto_id=%i', $pago_gasto_id);
        Flight::json(['status' => 'ok', 'msg' => 'Pago eliminado correctamente']);
    } catch (Exception $e) {
        Flight::json(['status' => 'error', 'msg' => $e->getMessage()], 500);
    }
});