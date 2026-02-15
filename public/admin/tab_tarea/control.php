<?php
/* -------------------------------
 * Vista /tab3
 * ------------------------------- */
Flight::route('GET /tarea/inicio', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public;                          // asegúrate de tener esta var en tu bootstrap
    include $path_public . '/admin/tab_tarea/inicio.php';
});

// RUTA princ.: obtiene (o crea) tareas de una fecha
/* -------------------------------
 * Listar (o inicializar) tareas de un día
 * GET /tarea/listar/@fecha   (AAAA-MM-DD)
 * ------------------------------- */
Flight::route('GET /tarea/listar/@fecha', function ($fecha) {

    // 0) Validar formato yyyy-mm-dd
    if ( !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) ) {
        Flight::halt(400, json_encode(['error' => 'Formato de fecha no válido']));
        return;
    }

    DB::query("SET NAMES 'utf8'");

    /* 1) ¿Existe fechtar?  */
    $fechtar = DB::queryFirstRow(
        "SELECT fechtar_id FROM fechtar WHERE fecha = %s", $fecha
    );

    if ( !$fechtar ) {

        /* 2) Crear fechtar  */
        DB::insert('fechtar', [
            'fecha'          => $fecha,
            'fecha_creacion' => date('Y-m-d H:i:s')
        ]);
        $fechtar_id = DB::insertId();

        $slots = generarSlots();
        
        foreach ($slots as $s) {

            $rutina = esRutina($s['hi']);

            DB::insert('tarea', [
                'titulo'         => $rutina ? 'rutina' : '',
                'fechtar_id'     => $fechtar_id,
                'fecha_creacion' => date('Y-m-d H:i:s'),
                'color'          => $s['color'],
                'hi'             => $s['hi'],
                'ht'             => $s['ht'],
                'is_terminado'   => $rutina ? 1 : 0,
                'is_pendiente'   => 0
            ]);
        }

    } else {

        $fechtar_id = $fechtar['fechtar_id'];

    }

    /* 4) Cargar tareas ordenadas (+ descripción de concepto) */
    $tareas = DB::query(
        "SELECT 
            t.tarea_id,
            t.titulo,
            t.hi,
            t.ht,
            t.is_terminado,
            t.is_pendiente,
            t.conce_id,
            IFNULL(
              CONCAT_WS(' ',
                c.cod,
                c.descripcion
              ),
              ''
            ) AS conce_desc
         FROM tarea t
         LEFT JOIN conce c ON c.conce_id = t.conce_id
         WHERE t.fechtar_id = %i
         ORDER BY t.hi ASC",
         $fechtar_id
    );

    /* 5) Encabezado legible */
    $encabezado = encabezado_legible($fecha);

    /* 6) Respuesta JSON */
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(
        [
            'encabezado' => $encabezado,
            'tareas'     => $tareas
        ],
        JSON_UNESCAPED_UNICODE
    );
});


/**
 * Genera el listado de intervalos HI/HT y color para cada fila
 * De 09:00-15:00 (verde) · 17:00-21:00 (naranja) · 01:00-06:00 (naranja)
 * Retorna array [ ['hi'=>'0900','ht'=>'0930','color'=>'green'], ... ]
 */
function generarSlots(): array {
    $def = [];

    // 09:00-15:00 · verde
    $def = array_merge($def, crearIntervalos('00:00', '24:00', 'green'));

    return $def;
}

/**
 * ¿Está el intervalo dentro de las franjas “rutina”?
 * Recibe $hi en formato 'Hi' → '0600', '1930', etc.
 */
function esRutina(string $hi): bool
{
    // rangos [inicio, fin) en ‘Hi’
    /*
    $rangos = [
        ['2100','2400'],
        ['0000','0100']
    ];
    */

    $rangos = [];

    foreach ($rangos as [$ini,$fin]) {
        if ($hi >= $ini && $hi < $fin) {
            return true;
        }
    }
    return false;
}


function crearIntervalos(string $desde, string $hasta, string $color): array {
    $out = [];
    $hi = DateTime::createFromFormat('H:i', $desde);
    $fin= DateTime::createFromFormat('H:i', $hasta);

    while($hi < $fin){
        $ht = clone $hi;
        $ht->modify('+30 minutes');

        $out[] = [
            'hi'    => $hi->format('Hi'),   // 0900
            'ht'    => $ht->format('Hi'),   // 0930
            'color' => $color
        ];
        $hi = $ht;
    }
    return $out;
}


/**
 * Convierte "2025-06-10" ➜ "Martes, 10 junio 2025"
 */
function encabezado_legible(string $yyyy_mm_dd): string
{
    // 1) Si intl está cargado, úsalo (recomendado)
    if (extension_loaded('intl')) {
        $fmt = new IntlDateFormatter(
            'es_ES',
            IntlDateFormatter::FULL,    // “martes, 10 de junio de 2025”
            IntlDateFormatter::NONE,
            'UTC',
            IntlDateFormatter::GREGORIAN,
            'EEEE, d MMMM y'            // patrón personalizado sin “de”
        );
        // Capitalizar primera letra y devolver
        return ucfirst($fmt->format(new DateTime($yyyy_mm_dd)));
    }

    // 2) Fallback manual (sin intl) ─ arrays de traducción
    $dias  = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
    $meses = ['enero','febrero','marzo','abril','mayo','junio','julio',
              'agosto','septiembre','octubre','noviembre','diciembre'];

    $dt = new DateTime($yyyy_mm_dd);
    $diaSemana = $dias[(int)$dt->format('w')];
    $diaMes    = $dt->format('d');
    $mesTexto  = $meses[(int)$dt->format('n') - 1];
    $anio      = $dt->format('Y');

    return "$diaSemana, $diaMes $mesTexto $anio";  // Ej: Martes, 10 junio 2025
}

/* -------------------------------
 * Modificar Título de una tarea
 * POST /tarea/modificarTitulo
 * Body JSON: { "tarea_id": 123, "titulo": "Nuevo texto" }
 * ------------------------------- */
Flight::route('POST /tarea/modificarTitulo', function () {

    DB::query("SET NAMES 'utf8'");
    $d = json_decode(Flight::request()->getBody(), true);

    if ( !isset($d['tarea_id'], $d['titulo']) ) {
        Flight::halt(400, json_encode(['error'=>'Parámetros incompletos']));
        return;
    }

    $tareaId = (int)$d['tarea_id'];
    $titulo  = $d['titulo'];

    DB::startTransaction();

    DB::query(
        "UPDATE tarea
         SET titulo = %s,
             is_pendiente = 1
         WHERE tarea_id IN (%i, %i)",
         $titulo,
         $tareaId,
         $tareaId + 1
    );

    DB::commit();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success'=>true], JSON_UNESCAPED_UNICODE);
});



/* -------------------------------
 * Marcar tarea como Finalizada
 * POST /tarea/finalizar
 * Body JSON: { "tarea_id": 123 }
 * ------------------------------- */
Flight::route('POST /tarea/finalizar', function () {
    DB::query("SET NAMES 'utf8'");
    $d = json_decode(Flight::request()->getBody(), true);

    if (!isset($d['tarea_id'])) {
        Flight::halt(400, json_encode(['error'=>'Falta tarea_id']));
        return;
    }

    // Poner terminado=1 y pendiente=0
    DB::update('tarea',
        [
            'is_terminado' => 1,
            'is_pendiente' => 0       // ← ya estaba
        ],
        'tarea_id = %i', $d['tarea_id']
    );

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success'=>true], JSON_UNESCAPED_UNICODE);
});

/* -------------------------------
 * Marcar tarea como Pendiente
 * POST /tarea/pendiente
 * Body JSON: { "tarea_id": 123 }
 * ------------------------------- */
Flight::route('POST /tarea/pendiente', function () {
    DB::query("SET NAMES 'utf8'");
    $d = json_decode(Flight::request()->getBody(), true);

    if (!isset($d['tarea_id'])) {
        Flight::halt(400, json_encode(['error'=>'Falta tarea_id']));
        return;
    }

    // Poner pendiente=1 (no tocamos terminado)
    DB::update('tarea',
        ['is_pendiente' => 1],
        'tarea_id = %i', $d['tarea_id']
    );

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success'=>true], JSON_UNESCAPED_UNICODE);
});

Flight::route('POST /tarea/asignarProducto', function () {
    DB::query("SET NAMES 'utf8'");
    $d = json_decode(Flight::request()->getBody(), true);

    if ( !isset($d['tarea_id'], $d['conce_id']) ) {
        Flight::halt(400, json_encode(['error' => 'Parámetros incompletos']));
        return;
    }

    DB::update('tarea',
        [
            'conce_id'     => $d['conce_id'],
            'is_pendiente' => 1      // ← aquí
        ],
        'tarea_id = %i', $d['tarea_id']
    );

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
});

/* Mueve el producto de una tarea a otra */
Flight::route('POST /tarea/mover', function () {

    DB::query("SET NAMES 'utf8'");
    $d = json_decode(Flight::request()->getBody(), true);

    if (!isset($d['src_id'], $d['dst_id'])) {
        Flight::halt(400, json_encode(['error'=>'Parámetros incompletos']));
        return;
    }

    // 1) Obtener conce_id de la fuente
    $row = DB::queryFirstRow(
      "SELECT conce_id FROM tarea WHERE tarea_id = %i", $d['src_id']
    );
    if (!$row) {
        Flight::halt(404, json_encode(['error'=>'src_id no existe']));
        return;
    }
    $conce = $row['conce_id'];

    DB::startTransaction();

    // 2) Vaciar fuente
    DB::update('tarea',
      [ 'conce_id' => 0, 'titulo' => '' ],
      'tarea_id = %i', $d['src_id']
    );

    // 3) Poner producto en destino
    DB::update('tarea',
      [ 'conce_id' => $conce, 'titulo' => '' ],
      'tarea_id = %i', $d['dst_id']
    );

    DB::commit();

    echo json_encode(['success'=>true], JSON_UNESCAPED_UNICODE);
});

/* -------------------------------
 * Mover tarea “Para Hoy”
 * POST /tarea/paraHoy
 * Body JSON: { "tarea_id": 123 }
 * ------------------------------- */
Flight::route('POST /tarea/paraHoy', function() {
    DB::query("SET NAMES 'utf8'");
    $d = json_decode(Flight::request()->getBody(), true);

    if (!isset($d['tarea_id'])) {
        Flight::halt(400, json_encode(['error'=>'Falta tarea_id']));
        return;
    }
    $tareaId = (int)$d['tarea_id'];

    // 1) Leer datos de la tarea origen
    $orig = DB::queryFirstRow(
        "SELECT conce_id, titulo
         FROM tarea
         WHERE tarea_id = %i",
        $tareaId
    );
    if (!$orig) {
        Flight::halt(404, json_encode(['error'=>'tarea_id no existe']));
        return;
    }

    // 2) Asegurar fechtar de hoy
    $hoy = date('Y-m-d');
    $f = DB::queryFirstRow(
        "SELECT fechtar_id
         FROM fechtar
         WHERE fecha = %s",
        $hoy
    );
    if (!$f) {
        DB::insert('fechtar', [
            'fecha'          => $hoy,
            'fecha_creacion' => date('Y-m-d H:i:s')
        ]);
        $fechtarId = DB::insertId();

        $slots = generarSlots();
        foreach ($slots as $s) {
            $rutina = esRutina($s['hi']);
            DB::insert('tarea', [
                'titulo'         => $rutina ? 'dormir' : '',
                'fechtar_id'     => $fechtarId,
                'fecha_creacion' => date('Y-m-d H:i:s'),
                'color'          => $s['color'],
                'hi'             => $s['hi'],
                'ht'             => $s['ht'],
                'is_terminado'   => $rutina ? 1 : 0,
                'is_pendiente'   => 0
            ]);
        }
    } else {
        $fechtarId = $f['fechtar_id'];
    }

    // 3) Buscar primer slot **completamente** libre
    $dest = DB::queryFirstRow(
        "SELECT tarea_id, hi, ht
         FROM tarea
         WHERE fechtar_id = %i
           AND titulo = ''
           AND conce_id = 0
         ORDER BY hi ASC
         LIMIT 1",
        $fechtarId
    );
    if (!$dest) {
        Flight::halt(400, json_encode(['error'=>'No hay espacios libres hoy']));
        return;
    }

    DB::startTransaction();
    // 4) Asignar origen → destino
    DB::update('tarea',
        [
            'conce_id' => $orig['conce_id'],
            'titulo'   => $orig['titulo']
        ],
        'tarea_id = %i', $dest['tarea_id']
    );
    // 5) Limpiar la tarea original
    DB::update('tarea',
        [
            'conce_id' => 0,
            'titulo'   => ''
        ],
        'tarea_id = %i', $tareaId
    );
    DB::commit();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => true,
        'hoy_hi'  => $dest['hi'],
        'hoy_ht'  => $dest['ht']
    ], JSON_UNESCAPED_UNICODE);
});


/* -------------------------------
 * Listar fechas con tareas pendientes
 * GET /tarea/pendientes
 * ------------------------------- */
Flight::route('GET /tarea/pendientes', function() {
    DB::query("SET NAMES 'utf8'");
    $rows = DB::query(
        "SELECT DISTINCT f.fecha
         FROM fechtar f
         INNER JOIN tarea t ON t.fechtar_id = f.fechtar_id
         WHERE t.is_pendiente = 1
         ORDER BY f.fecha ASC"
    );
    $fechas = array_map(fn($r)=> $r['fecha'], $rows);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['fechas' => $fechas], JSON_UNESCAPED_UNICODE);
});


Flight::route('POST /tarea/copiar', function () {

    DB::query("SET NAMES 'utf8'");
    $d = json_decode(Flight::request()->getBody(), true);

    if (!isset($d['src_id'], $d['dst_id'])) {
        Flight::halt(400, json_encode(['error'=>'Parámetros incompletos']));
        return;
    }

    $srcId = (int)$d['src_id'];
    $dstId = (int)$d['dst_id'];

    // Obtener título de la fuente
    $src = DB::queryFirstRow(
        "SELECT titulo FROM tarea WHERE tarea_id = %i",
        $srcId
    );

    if (!$src) {
        Flight::halt(404, json_encode(['error'=>'src_id no existe']));
        return;
    }

    DB::startTransaction();

    // Actualizar destino y siguiente consecutivo
    DB::query(
        "UPDATE tarea
         SET titulo = %s,
             is_pendiente = 1
         WHERE tarea_id IN (%i, %i)",
         $src['titulo'],
         $dstId,
         $dstId + 1
    );

    DB::commit();

    echo json_encode(['success'=>true], JSON_UNESCAPED_UNICODE);

});

Flight::route('POST /tarea/apunte', function () {

    DB::query("SET NAMES 'utf8'");
    $d = json_decode(Flight::request()->getBody(), true);

    if (!isset($d['tarea_id'], $d['titulo'])) {
        Flight::halt(400, json_encode(['error'=>'Parámetros incompletos']));
        return;
    }

    DB::update('tarea',
        [
            'titulo'       => $d['titulo'],
            'is_pendiente' => 1
        ],
        'tarea_id = %i',
        $d['tarea_id']
    );

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success'=>true], JSON_UNESCAPED_UNICODE);
});
