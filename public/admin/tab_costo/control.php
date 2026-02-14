<?php
/* -------------------------------
 * Vista /costovida
 * ------------------------------- */
Flight::route('GET /costovida', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public;                          // asegúrate de tener esta var en tu bootstrap
    include $path_public . '/admin/tab_costo/inicio.php';
});

/* =====================================================
   CONFIG
===================================================== */

function calcular_valor_dia_total() {

    // 1️⃣ Obtener ingreso mensual actual
    $opcion = DB::queryFirstRow("
        SELECT o.valor_dia
        FROM ingreso_mensual_actual a
        INNER JOIN ingreso_mensual_opcion o
            ON a.ingreso_mensual_opcion_id = o.ingreso_mensual_opcion_id
        ORDER BY a.ingreso_mensual_actual_id DESC
        LIMIT 1
    ");

    if(!$opcion) return 0;

    $valor_dia_ingreso = floatval($opcion['valor_dia']);

    // 2️⃣ Promedio gastos diarios
    $total_gastos = DB::queryFirstField("
        SELECT IFNULL(SUM(monto),0)
        FROM gasto
        WHERE is_activo=1
    ");

    $promedio_gastos = $total_gastos / 26;

    return round($valor_dia_ingreso + $promedio_gastos, 2);
}

/* =====================================================
   PROYECTOS SIN INICIAR
===================================================== */

Flight::route('GET /proyecto/sin-iniciar', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $rows = DB::query("
        SELECT proyecto_id, nombre, monto, color
        FROM proyecto
        WHERE is_iniciado = 0
        ORDER BY proyecto_id DESC
    ");

    Flight::json($rows);
});

/* =====================================================
   INICIAR PROYECTO
===================================================== */

Flight::route('POST /proyecto/iniciar', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $data = Flight::request()->data->getData();

    $proyecto_id = intval($data['proyecto_id']);
    $fecha_inicio = $data['fecha_inicio'];

    DB::startTransaction();

    try {

        $proyecto = DB::queryFirstRow("
            SELECT *
            FROM proyecto
            WHERE proyecto_id=%i
        ", $proyecto_id);

        if(!$proyecto){
            Flight::json(['status'=>'error','msg'=>'Proyecto no encontrado'],404);
            return;
        }

        // 1️⃣ Marcar proyecto iniciado
        DB::update('proyecto',[
            'fecha_inicio'=>$fecha_inicio,
            'is_iniciado'=>1
        ],"proyecto_id=%i",$proyecto_id);

        // 2️⃣ Registrar ingreso
        DB::insert('ingreso',[
            'proyecto_id'=>$proyecto_id,
            'descripcion'=>$proyecto['nombre'],
            'monto'=>$proyecto['monto'],
            'fecha'=>date('Y-m-d')
        ]);

        $ingreso_id = DB::insertId();

        // 3️⃣ Crear saldo
        DB::insert('saldo',[
            'ingreso_id'=>$ingreso_id,
            'monto_inicial'=>$proyecto['monto'],
            'monto_disponible'=>$proyecto['monto']
        ]);

        DB::commit();

        Flight::json(['status'=>'ok']);

    } catch(Exception $e){
        DB::rollback();
        Flight::json(['status'=>'error','msg'=>$e->getMessage()],500);
    }
});

/* =====================================================
   OBTENER DÍAS CONSUMIDOS POR MES
===================================================== */

Flight::route('GET /costo/dias/@anio/@mes', function($anio,$mes){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $rows = DB::query("
        SELECT fecha
        FROM dia_costo
        WHERE YEAR(fecha)=%i
        AND MONTH(fecha)=%i
    ", $anio,$mes);

    Flight::json($rows);
});

/* =====================================================
   OBTENER RESUMEN COSTO
===================================================== */

Flight::route('GET /costo/resumen', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $valor_dia = calcular_valor_dia_total();

    $total_consumido = DB::queryFirstField("
        SELECT IFNULL(SUM(valor_dia),0)
        FROM dia_costo
    ");

    $saldo_total = DB::queryFirstField("
        SELECT IFNULL(SUM(monto_disponible),0)
        FROM saldo
    ");

    Flight::json([
        'valor_dia'=>$valor_dia,
        'consumido'=>floatval($total_consumido),
        'restante'=>floatval($saldo_total)
    ]);
});

/* =====================================================
   COMPRAR DÍAS (incluye domingos)
===================================================== */

Flight::route('POST /costo/comprar-dias', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $data = Flight::request()->data->getData();
    $fecha_inicio = $data['fecha_inicio'];

    $valor_dia = calcular_valor_dia_total();

    if($valor_dia <= 0){
        Flight::json(['status'=>'error','msg'=>'Valor día inválido']);
        return;
    }

    DB::startTransaction();

    try {

        // 1️⃣ Buscar saldo disponible (FIFO)
        $saldo = DB::queryFirstRow("
            SELECT *
            FROM saldo
            WHERE monto_disponible > 0
            ORDER BY saldo_id ASC
            LIMIT 1
        ");

        if(!$saldo){
            Flight::json(['status'=>'error','msg'=>'Sin saldo disponible']);
            return;
        }

        $monto_disponible = floatval($saldo['monto_disponible']);
        $dias = floor($monto_disponible / $valor_dia);

        if($dias <= 0){
            Flight::json(['status'=>'error','msg'=>'Saldo insuficiente']);
            return;
        }

        $total_usado = $dias * $valor_dia;

        // 2️⃣ Registrar compra snapshot
        DB::insert('compra_dias',[
            'fecha_inicio'=>$fecha_inicio,
            'fecha_fin'=>$fecha_inicio,
            'valor_dia_ingreso'=>$valor_dia,
            'valor_dia_gasto'=>0,
            'valor_dia_total'=>$valor_dia,
            'total_pagado'=>$total_usado
        ]);

        $compra_id = DB::insertId();

        // 3️⃣ Insertar días consecutivos (incluye domingos)
        $fecha = new DateTime($fecha_inicio);

        for($i=0;$i<$dias;$i++){

            DB::insert('dia_costo',[
                'fecha'=>$fecha->format('Y-m-d'),
                'compra_dias_id'=>$compra_id,
                'valor_dia'=>$valor_dia
            ]);

            $fecha->modify('+1 day');
        }

        // 4️⃣ Descontar saldo
        DB::update('saldo',[
            'monto_disponible'=>$monto_disponible - $total_usado
        ],"saldo_id=%i",$saldo['saldo_id']);

        DB::commit();

        Flight::json([
            'status'=>'ok',
            'dias_comprados'=>$dias,
            'total_usado'=>$total_usado
        ]);

    } catch(Exception $e){
        DB::rollback();
        Flight::json(['status'=>'error','msg'=>$e->getMessage()],500);
    }

});

/* =====================================================
   LISTAR PROYECTOS DEL MES (para dona porcentaje)
===================================================== */

Flight::route('GET /proyecto/mes/@anio/@mes', function($anio,$mes){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $rows = DB::query("
        SELECT proyecto_id, nombre, color, fecha_inicio
        FROM proyecto
        WHERE YEAR(fecha_inicio)=%i
        AND MONTH(fecha_inicio)=%i
        AND is_iniciado=1
    ", $anio,$mes);

    Flight::json($rows);
});


/* =====================================================
   VIDA - RESUMEN GENERAL
   ===================================================== */

Flight::route('GET /vida/resumen', function() {

    DB::query("SET NAMES 'utf8mb4'");

    // 1️⃣ Obtener ingreso mensual activo
    $ingreso = DB::queryFirstRow("
        SELECT * 
        FROM ingreso_mensual 
        WHERE is_actual = 1
        LIMIT 1
    ");

    if(!$ingreso){
        Flight::json([
            'status'=>'error',
            'msg'=>'No hay ingreso mensual configurado'
        ],400);
        return;
    }

    $valor_dia = floatval($ingreso['valor_dia']);

    // 2️⃣ Gastos mensuales
    $gastos_total = DB::queryFirstField("
        SELECT IFNULL(SUM(monto),0) 
        FROM gasto
    ");

    $gasto_dia = round($gastos_total / 26,2);

    // 3️⃣ Total ingresos de proyectos
    $total_ingresos = DB::queryFirstField("
        SELECT IFNULL(SUM(monto),0) 
        FROM proyecto
    ");

    // 4️⃣ Total consumido
    $total_consumido = DB::queryFirstField("
        SELECT IFNULL(SUM(monto_consumido),0)
        FROM vida_consumo
    ");

    $restante = round($total_ingresos - $total_consumido,2);

    Flight::json([
        'valor_dia'     => $valor_dia,
        'gasto_dia'     => $gasto_dia,
        'costo_total_dia'=> round($valor_dia + $gasto_dia,2),
        'saldo_total'   => $total_ingresos,
        'consumido'     => floatval($total_consumido),
        'restante'      => $restante
    ]);
});


/* =====================================================
   VIDA - PROYECTOS SIN INICIAR
   ===================================================== */

Flight::route('GET /vida/proyectos', function(){

    DB::query("SET NAMES 'utf8mb4'");

    $rows = DB::query("
        SELECT p.proyecto_id,
               p.nombre,
               p.monto,
               p.color
        FROM proyecto p
        WHERE p.fecha_inicio IS NULL
        ORDER BY p.proyecto_id DESC
    ");

    Flight::json($rows);
});


/* =====================================================
   VIDA - CONSUMIR DIAS (TAB COSTO)
   ===================================================== */

Flight::route('POST /vida/consumir', function(){

    $data = Flight::request()->data->getData();
    $fecha_inicio = $data['fecha_inicio'];

    DB::startTransaction();

    try{

        // Obtener costo total por día
        $ingreso = DB::queryFirstRow("
            SELECT valor_dia 
            FROM ingreso_mensual
            WHERE is_actual = 1
            LIMIT 1
        ");

        $valor_dia = floatval($ingreso['valor_dia']);

        $gastos_total = DB::queryFirstField("
            SELECT IFNULL(SUM(monto),0) 
            FROM gasto
        ");

        $gasto_dia = round($gastos_total / 26,2);
        $costo_dia_total = $valor_dia + $gasto_dia;

        // Saldo disponible
        $total_ingresos = DB::queryFirstField("
            SELECT IFNULL(SUM(monto),0) 
            FROM proyecto
        ");

        $total_consumido = DB::queryFirstField("
            SELECT IFNULL(SUM(monto_consumido),0)
            FROM vida_consumo
        ");

        $restante = $total_ingresos - $total_consumido;

        if($restante <= 0){
            Flight::json(['status'=>'error','msg'=>'Sin saldo'],400);
            return;
        }

        $fecha = $fecha_inicio;
        $dias_insertados = [];

        while($restante >= $costo_dia_total){

            DB::insert('vida_consumo',[
                'fecha' => $fecha,
                'monto_consumido' => $costo_dia_total
            ]);

            $dias_insertados[] = $fecha;

            $restante -= $costo_dia_total;

            $fecha = date('Y-m-d', strtotime($fecha.' +1 day'));
        }

        DB::commit();

        Flight::json([
            'status'=>'ok',
            'dias'=>$dias_insertados
        ]);

    }catch(Exception $e){
        DB::rollback();
        Flight::json(['status'=>'error','msg'=>$e->getMessage()],500);
    }

});


/* =====================================================
   VIDA - INICIAR PROYECTO (TAB PROYECTO)
   ===================================================== */

Flight::route('POST /vida/proyecto/iniciar', function(){

    $data = Flight::request()->data->getData();
    $proyecto_id = intval($data['proyecto_id']);
    $fecha_inicio = $data['fecha_inicio'];

    DB::startTransaction();

    try{

        // 1️⃣ Marcar fecha inicio
        DB::update('proyecto',[
            'fecha_inicio'=>$fecha_inicio
        ],"proyecto_id=%i",$proyecto_id);

        // 2️⃣ Obtener datos proyecto
        $proyecto = DB::queryFirstRow("
            SELECT p.*, tp.duracion_dias
            FROM proyecto p
            LEFT JOIN tipo_proyecto tp ON p.tipo_proyecto_id = tp.tipo_proyecto_id
            WHERE p.proyecto_id=%i
        ",$proyecto_id);

        if(!$proyecto){
            throw new Exception("Proyecto no encontrado");
        }

        $fecha = $fecha_inicio;
        $dias = $proyecto['duracion_dias'];

        $dias_insertados = [];

        for($i=0;$i<$dias;$i++){

            DB::insert('proyecto_dia',[
                'proyecto_id'=>$proyecto_id,
                'fecha'=>$fecha
            ]);

            $dias_insertados[] = $fecha;

            $fecha = date('Y-m-d', strtotime($fecha.' +1 day'));
        }

        DB::commit();

        Flight::json([
            'status'=>'ok',
            'dias'=>$dias_insertados
        ]);

    }catch(Exception $e){
        DB::rollback();
        Flight::json(['status'=>'error','msg'=>$e->getMessage()],500);
    }

});
