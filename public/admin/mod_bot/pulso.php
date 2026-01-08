<?php
Flight::map('json', function($data){
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
});

// — Endpoint scatter plot —
// Ejemplo de llamada:
// GET /scatter_plot?start=2025-07-25%2000:00:00
Flight::route('GET /scatter_plot', function(){
    // 1) Leer y validar parámetro
    $start = Flight::request()->query['start'] ?? null;
    if (!$start) {
        Flight::halt(400, json_encode(['error'=>'Falta parámetro "start".']));
    }
    try {
        $dtStart = new DateTime($start);
    } catch (Exception $e) {
        Flight::halt(400, json_encode(['error'=>'Formato inválido. Usa YYYY-MM-DD HH:MM:SS']));
    }

    // 2) Calcular fecha 6 horas después
    $dtEnd = clone $dtStart;
    $dtEnd->modify('+4 hours');

    // 3) Consulta a la tabla
    $rows = DB::query(
        "SELECT fecha_check, tiempo_total_ms
         FROM cronjob_logs
         WHERE fecha_check BETWEEN %s AND %s
         ORDER BY fecha_check",
        $dtStart->format('Y-m-d H:i:s'),
        $dtEnd->format('Y-m-d H:i:s')
    );

    // 4) Devolver JSON listo para el scatter plot
    Flight::json($rows);
});