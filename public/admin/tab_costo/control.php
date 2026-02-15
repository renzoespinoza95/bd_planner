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

    include DEFINITION;
    login_admin::autentificar_administrador();
    DB::query("SET NAMES 'utf8mb4'");

    /* =========================================
       1️⃣ Obtener valor día ingreso actual
    ========================================= */

    $opcion = DB::queryFirstRow("
        SELECT o.valor_dia
        FROM ingreso_mensual_actual a
        INNER JOIN ingreso_mensual_opcion o
            ON a.ingreso_mensual_opcion_id = o.ingreso_mensual_opcion_id
        ORDER BY a.ingreso_mensual_actual_id DESC
        LIMIT 1
    ");

    if(!$opcion){
        Flight::json([
            'status'=>'error',
            'msg'=>'No hay ingreso mensual seleccionado'
        ],400);
        return;
    }

    $valor_dia_ingreso = floatval($opcion['valor_dia']);

    /* =========================================
       2️⃣ Calcular gasto diario
    ========================================= */

    $total_gastos = DB::queryFirstField("
        SELECT IFNULL(SUM(monto),0)
        FROM gasto
        WHERE is_activo = 1
    ");

    $gasto_dia = round(floatval($total_gastos) / 26, 2);

    $costo_dia_total = round(
        $valor_dia_ingreso + $gasto_dia,
        2
    );

    /* =========================================
       3️⃣ Saldo REAL disponible
    ========================================= */

    $saldo_disponible = DB::queryFirstField("
        SELECT IFNULL(SUM(monto_disponible),0)
        FROM saldo
    ");

    $saldo_disponible = round(floatval($saldo_disponible),2);

    /* =========================================
       4️⃣ Total consumido histórico
    ========================================= */

    $total_consumido = DB::queryFirstField("
        SELECT IFNULL(SUM(valor_dia),0)
        FROM dia_costo
    ");

    $total_consumido = round(floatval($total_consumido),2);

    /* =========================================
       5️⃣ Días posibles reales
    ========================================= */

    $dias_posibles = 0;

    if($costo_dia_total > 0){
        $dias_posibles = floor(
            $saldo_disponible / $costo_dia_total
        );
    }

    /* =========================================
       6️⃣ Respuesta final
    ========================================= */

    Flight::json([
        'valor_dia'        => round($valor_dia_ingreso,2),
        'gasto_dia'        => $gasto_dia,
        'costo_total_dia'  => $costo_dia_total,
        'saldo_actual'     => $saldo_disponible,
        'dias_posibles'    => $dias_posibles,
        'consumido'        => $total_consumido,
        'restante'         => $saldo_disponible
    ]);

});


/* =====================================================
   VIDA - PROYECTOS SIN INICIAR
   ===================================================== */

Flight::route('GET /vida/proyectos', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    DB::query("SET NAMES 'utf8mb4'");

    /* =====================================================
       1️⃣ TODOS LOS PROYECTOS INICIADOS (SIEMPRE PARA LEYENDA)
    ===================================================== */

    $todos = DB::query("
        SELECT 
            proyecto_id,
            nombre,
            monto,
            color,
            fecha_inicio
        FROM proyecto
        WHERE is_iniciado = 1
        ORDER BY proyecto_id DESC
    ");

    if(!$todos){
        $todos = [];
    }

    /* =====================================================
       2️⃣ PROYECTOS SIN INICIAR
    ===================================================== */

    $sin_inicio = DB::query("
        SELECT 
            proyecto_id,
            nombre,
            monto,
            color
        FROM proyecto
        WHERE is_iniciado = 0
        ORDER BY proyecto_id DESC
    ");

    if(!$sin_inicio){
        $sin_inicio = [];
    }

    /* =====================================================
       3️⃣ PROYECTOS POR DÍA (SOLO DE INICIADOS)
    ===================================================== */

    $rows = DB::query("
        SELECT 
            pd.fecha,
            p.color
        FROM proyecto_dia pd
        INNER JOIN proyecto p 
            ON p.proyecto_id = pd.proyecto_id
        WHERE p.is_iniciado = 1
        ORDER BY pd.fecha ASC
    ");

    $por_dia = [];

    if($rows){
        foreach($rows as $r){

            $fecha = $r['fecha'];

            if(!isset($por_dia[$fecha])){
                $por_dia[$fecha] = [];
            }

            $por_dia[$fecha][] = $r['color'];
        }
    }

    /* =====================================================
       4️⃣ RESPUESTA FINAL
    ===================================================== */

    Flight::json([
        'status'      => 'ok',
        'todos'       => $todos,
        'sin_inicio'  => $sin_inicio,
        'por_dia'     => $por_dia
    ]);
});



/* =====================================================
   VIDA - CONSUMIR DIAS (TAB COSTO)
   ===================================================== */

Flight::route('POST /vida/consumir', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();
    DB::query("SET NAMES 'utf8mb4'");

    $data = Flight::request()->data->getData();

    if(!isset($data['fecha_inicio']) || empty($data['fecha_inicio'])){
        Flight::json(['status'=>'error','msg'=>'Fecha inválida'],400);
        return;
    }

    $fecha_inicio = $data['fecha_inicio'];

    /* ===============================
       1️⃣ Calcular valor día real
    =============================== */

    $valor_dia = calcular_valor_dia_total();
    $valor_dia = round(floatval($valor_dia),2);

    if($valor_dia <= 0){
        Flight::json(['status'=>'error','msg'=>'Valor día inválido'],400);
        return;
    }

    /* ===============================
       2️⃣ Obtener saldo total disponible
    =============================== */

    $saldo_total = DB::queryFirstField("
        SELECT IFNULL(SUM(monto_disponible),0)
        FROM saldo
    ");

    $saldo_total = round(floatval($saldo_total),2);

    if($saldo_total < $valor_dia){
        Flight::json([
            'status'=>'error',
            'msg'=>'Saldo insuficiente para comprar 1 día'
        ],400);
        return;
    }

    /* ===============================
       3️⃣ Calcular días posibles
    =============================== */

    $dias_posibles = floor($saldo_total / $valor_dia);

    if($dias_posibles <= 0){
        Flight::json([
            'status'=>'error',
            'msg'=>'No se puede comprar ningún día'
        ],400);
        return;
    }

    DB::startTransaction();

    try {

        /* ===============================
           4️⃣ Crear snapshot compra_dias
        =============================== */

        DB::insert('compra_dias',[
            'fecha_inicio'      => $fecha_inicio,
            'fecha_fin'         => $fecha_inicio,
            'valor_dia_ingreso' => $valor_dia,
            'valor_dia_gasto'   => 0,
            'valor_dia_total'   => $valor_dia,
            'total_pagado'      => 0
        ]);

        $compra_dias_id = DB::insertId();

        /* ===============================
           5️⃣ Insertar días consecutivos
        =============================== */

        $fecha = new DateTime($fecha_inicio);
        $dias_insertados = [];
        $total_usado = 0;

        for($i=0; $i < $dias_posibles; $i++){

            DB::insert('dia_costo',[
                'fecha'          => $fecha->format('Y-m-d'),
                'compra_dias_id' => $compra_dias_id,
                'valor_dia'      => $valor_dia
            ]);

            $dias_insertados[] = $fecha->format('Y-m-d');
            $total_usado += $valor_dia;

            $fecha->modify('+1 day');
        }

        $total_usado = round($total_usado,2);

        /* ===============================
           6️⃣ Descontar saldo FIFO
        =============================== */

        $saldo_restante = $total_usado;

        $saldos = DB::query("
            SELECT saldo_id, monto_disponible
            FROM saldo
            WHERE monto_disponible > 0
            ORDER BY saldo_id ASC
        ");

        foreach($saldos as $s){

            if($saldo_restante <= 0){
                break;
            }

            $monto_actual = round(floatval($s['monto_disponible']),2);

            if($monto_actual >= $saldo_restante){

                DB::update('saldo',[
                    'monto_disponible' => round($monto_actual - $saldo_restante,2)
                ],"saldo_id=%i",$s['saldo_id']);

                $saldo_restante = 0;

            } else {

                DB::update('saldo',[
                    'monto_disponible' => 0
                ],"saldo_id=%i",$s['saldo_id']);

                $saldo_restante -= $monto_actual;
            }
        }

        /* ===============================
           7️⃣ Actualizar snapshot
        =============================== */

        DB::update('compra_dias',[
            'fecha_fin'    => end($dias_insertados),
            'total_pagado' => $total_usado
        ],"compra_dias_id=%i",$compra_dias_id);

        DB::commit();

        Flight::json([
            'status'        => 'ok',
            'dias'          => $dias_insertados,
            'total_dias'    => count($dias_insertados),
            'total_usado'   => $total_usado,
            'saldo_restante'=> round($saldo_total - $total_usado,2)
        ]);

    } catch(Exception $e){

        DB::rollback();

        Flight::json([
            'status'=>'error',
            'msg'=>$e->getMessage()
        ],500);
    }

});


/* =====================================================
   VIDA - INICIAR PROYECTO (TAB PROYECTO)
   ===================================================== */
Flight::route('POST /vida/proyecto/iniciar', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $data = Flight::request()->data->getData();

    $proyecto_id = intval($data['proyecto_id']);
    $fecha_inicio = $data['fecha_inicio'];

    DB::startTransaction();

    try {

        $proyecto = DB::queryFirstRow("
            SELECT p.*, tp.duracion_dias
            FROM proyecto p
            INNER JOIN tipo_proyecto tp
                ON p.tipo_proyecto_id = tp.tipo_proyecto_id
            WHERE p.proyecto_id = %i
        ", $proyecto_id);

        if(!$proyecto){
            throw new Exception("Proyecto no encontrado");
        }

        if($proyecto['is_iniciado'] == 1){
            throw new Exception("Proyecto ya iniciado");
        }

        // 1️⃣ Solo marcar iniciado
        DB::update('proyecto',[
            'fecha_inicio'=>$fecha_inicio,
            'is_iniciado'=>1
        ],"proyecto_id=%i",$proyecto_id);

        // 2️⃣ Generar días del proyecto (NO domingos)
        $fecha = new DateTime($fecha_inicio);
        $dias_insertados = 0;

        while($dias_insertados < $proyecto['duracion_dias']){

            if($fecha->format('N') != 7){
                DB::insert('proyecto_dia',[
                    'proyecto_id'=>$proyecto_id,
                    'fecha'=>$fecha->format('Y-m-d')
                ]);
                $dias_insertados++;
            }

            $fecha->modify('+1 day');
        }

        DB::commit();

        Flight::json(['status'=>'ok']);

    } catch(Exception $e){
        DB::rollback();
        Flight::json(['status'=>'error','msg'=>$e->getMessage()],500);
    }
});


Flight::route('GET /vida/proyecto/lista', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $proyectos = DB::query("
        SELECT p.*, t.nombre AS tipo_nombre
        FROM proyecto p
        LEFT JOIN tipo_proyecto t
          ON t.tipo_proyecto_id = p.tipo_proyecto_id
        ORDER BY p.proyecto_id DESC
    ");

    $tipos = DB::query("
        SELECT *
        FROM tipo_proyecto
        ORDER BY tipo_proyecto_id
    ");

    Flight::json([
        'proyectos'=>$proyectos,
        'tipos'=>$tipos
    ]);
});

/* =====================================================
   VIDA - CREAR PROYECTO
===================================================== */

/* =====================================================
   VIDA - CREAR PROYECTO (ASIGNANDO MONTO DESDE TIPO_PROYECTO)
===================================================== */

Flight::route('POST /vida/proyecto/crear', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();
    DB::query("SET NAMES 'utf8mb4'");

    $data = Flight::request()->data->getData();

    if(
        !isset($data['nombre']) ||
        !isset($data['tipo_proyecto_id']) ||
        !isset($data['color'])
    ){
        Flight::json([
            'status'=>'error',
            'msg'=>'Datos incompletos'
        ],400);
        return;
    }

    $nombre = trim($data['nombre']);
    $tipo_proyecto_id = intval($data['tipo_proyecto_id']);
    $color = trim($data['color']);

    if($nombre === ''){
        Flight::json([
            'status'=>'error',
            'msg'=>'Nombre inválido'
        ],400);
        return;
    }

    DB::startTransaction();

    try {

        /* =========================================
           1️⃣ Obtener precio desde tipo_proyecto
        ========================================= */

        $tipo = DB::queryFirstRow("
            SELECT precio
            FROM tipo_proyecto
            WHERE tipo_proyecto_id = %i
            AND is_activo = 1
        ", $tipo_proyecto_id);

        if(!$tipo){
            throw new Exception("Tipo de proyecto no válido");
        }

        $precio = floatval($tipo['precio']);

        if($precio <= 0){
            throw new Exception("Precio inválido");
        }

        /* =========================================
           2️⃣ Insertar proyecto
        ========================================= */

        DB::insert('proyecto',[
            'nombre'           => $nombre,
            'tipo_proyecto_id' => $tipo_proyecto_id,
            'monto'            => $precio,
            'color'            => $color,
            'is_iniciado'      => 0, // 🔥 ya entra como dinero real
            'fecha_inicio'     => date('Y-m-d'),
            'fecha_creacion'   => date('Y-m-d H:i:s')
        ]);

        $proyecto_id = DB::insertId();

        /* =========================================
           3️⃣ Crear ingreso
        ========================================= */

        DB::insert('ingreso',[
            'proyecto_id' => $proyecto_id,
            'descripcion' => $nombre,
            'monto'       => $precio,
            'fecha'       => date('Y-m-d')
        ]);

        $ingreso_id = DB::insertId();

        /* =========================================
           4️⃣ Agregar dinero a billetera (saldo)
        ========================================= */

        DB::insert('saldo',[
            'ingreso_id'       => $ingreso_id,
            'monto_inicial'    => $precio,
            'monto_disponible' => $precio
        ]);

        DB::commit();

        Flight::json([
            'status'        => 'ok',
            'proyecto_id'   => $proyecto_id,
            'monto_ingresado'=> $precio
        ]);

    } catch(Exception $e){

        DB::rollback();

        Flight::json([
            'status'=>'error',
            'msg'=>$e->getMessage()
        ],500);
    }

});




Flight::route('POST /vida/proyecto/editar', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $data = Flight::request()->data->getData();

    DB::update('proyecto',[
        'nombre'=>$data['nombre'],
        'tipo_proyecto_id'=>$data['tipo_proyecto_id']
    ],"proyecto_id=%i",$data['proyecto_id']);

    Flight::json(['status'=>'ok']);
});


Flight::route('POST /vida/proyecto/eliminar', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $data = Flight::request()->data->getData();

    DB::delete('proyecto',
        "proyecto_id=%i",
        $data['proyecto_id']
    );

    Flight::json(['status'=>'ok']);
});


Flight::route('GET /vida/gasto/lista', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $gastos = DB::query("
        SELECT *
        FROM gasto
        ORDER BY gasto_id DESC
    ");

    Flight::json([
        'gastos'=>$gastos
    ]);
});


Flight::route('POST /vida/gasto/crear', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();
    DB::query("SET NAMES 'utf8mb4'");

    $data = Flight::request()->data->getData();

    /* ===============================
       1️⃣ Validaciones básicas
    =============================== */

    if(
        !isset($data['motivo']) ||
        !isset($data['monto'])
    ){
        Flight::json([
            'status'=>'error',
            'msg'=>'Datos incompletos'
        ],400);
        return;
    }

    $motivo = trim($data['motivo']);
    $monto  = floatval($data['monto']);
    $is_activo = isset($data['is_activo']) 
                    ? intval($data['is_activo'])
                    : 1;

    if($motivo === ''){
        Flight::json([
            'status'=>'error',
            'msg'=>'Nombre inválido'
        ],400);
        return;
    }

    if($monto <= 0){
        Flight::json([
            'status'=>'error',
            'msg'=>'Monto inválido'
        ],400);
        return;
    }

    /* ===============================
       2️⃣ Insertar
    =============================== */

    DB::startTransaction();

    try{

        DB::insert('gasto',[
            'motivo'     => $motivo,
            'monto'      => round($monto,2),
            'is_activo'  => $is_activo
        ]);

        $gasto_id = DB::insertId();

        DB::commit();

        Flight::json([
            'status'=>'ok',
            'gasto_id'=>$gasto_id
        ]);

    } catch(Exception $e){

        DB::rollback();

        Flight::json([
            'status'=>'error',
            'msg'=>$e->getMessage()
        ],500);
    }

});


Flight::route('POST /vida/gasto/editar', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $data = Flight::request()->data->getData();

    DB::update('gasto',[
        'motivo'=>$data['motivo'],
        'monto'=>$data['monto'],
        'is_activo'=>$data['is_activo']
    ],"gasto_id=%i",$data['gasto_id']);

    Flight::json(['status'=>'ok']);
});


Flight::route('POST /vida/gasto/eliminar', function(){

    include DEFINITION;
    login_admin::autentificar_administrador();

    $data = Flight::request()->data->getData();

    DB::delete('gasto',
        "gasto_id=%i",
        $data['gasto_id']
    );

    Flight::json(['status'=>'ok']);
});



Flight::route('GET /vida/proyectos/por-dia/@fecha', function($fecha){

    include DEFINITION;
    login_admin::autentificar_administrador();
    DB::query("SET NAMES 'utf8mb4'");

    // 🔒 Validar formato YYYY-MM-DD
    if(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)){
        Flight::json([
            'status'=>'error',
            'msg'=>'Formato de fecha inválido'
        ],400);
        return;
    }

    try{

        /* =========================================
           1️⃣ Proyectos activos ese día
        ========================================= */

        $proyectos = DB::query("
            SELECT 
                p.proyecto_id,
                p.nombre,
                p.fecha_inicio,
                
                -- Si existe fecha_fin la usamos
                p.fecha_fin,

                -- Si no existe fecha_fin, la calculamos con duración
                DATE_ADD(p.fecha_inicio, 
                         INTERVAL tp.duracion_dias DAY) 
                AS fecha_calculada_fin

            FROM proyecto p
            INNER JOIN tipo_proyecto tp
                ON p.tipo_proyecto_id = tp.tipo_proyecto_id

            WHERE p.is_iniciado = 1
            AND p.fecha_inicio IS NOT NULL
            AND %s BETWEEN p.fecha_inicio 
                      AND DATE_ADD(p.fecha_inicio, 
                                   INTERVAL tp.duracion_dias DAY)
        ", $fecha);


        /* =========================================
           2️⃣ Calcular días restantes
        ========================================= */

        $resultado = [];

        foreach($proyectos as $p){

            $fecha_fin = $p['fecha_fin'] 
                         ? $p['fecha_fin'] 
                         : $p['fecha_calculada_fin'];

            $dias_restantes = 0;

            if($fecha_fin){

                $inicio = new DateTime($fecha);
                $fin    = new DateTime($fecha_fin);

                if($fin >= $inicio){
                    $interval = $inicio->diff($fin);
                    $dias_restantes = (int)$interval->days;
                }
            }

            $resultado[] = [
                'proyecto_id'    => $p['proyecto_id'],
                'nombre'         => $p['nombre'],
                'fecha_fin'      => $fecha_fin,
                'dias_restantes' => $dias_restantes
            ];
        }


        /* =========================================
           3️⃣ Respuesta
        ========================================= */

        Flight::json([
            'status' => 'ok',
            'fecha'  => $fecha,
            'total'  => count($resultado),
            'data'   => $resultado
        ]);

    } catch(Exception $e){

        Flight::json([
            'status'=>'error',
            'msg'=>$e->getMessage()
        ],500);
    }

});
