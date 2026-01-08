<?php
/* ─── tipo_apunte: CRUD ─── */
Flight::route('GET /mud/listaApunte', function(){
    include DEFINITION;
    login_admin::autentificar_administrador();
    include $path_public . '/admin/mud_apunte/inicio.php';
});

/*=========== TABLA tipo_apunte (combo) ===========*/
Flight::route('GET /tipo_apunte/listar', function () {

    $tipos = DB::query("SELECT tipo_apunte_id, descripcion FROM tipo_apunte ORDER BY descripcion");
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($tipos, JSON_UNESCAPED_UNICODE);
});

/*=========== TABLA apunte (CRUD) ===========*/

/* Listar (con join para descripción de tipo) */
Flight::route('GET /apunte/listar', function () {
    DB::query("SET NAMES 'utf8'");
    $rows = DB::query("
        SELECT a.apunte_id,
               a.texto,
               a.tipo_apunte_id,
               t.descripcion  AS tipo,
               t.color AS color,
               DATE_FORMAT(a.fecha_creacion, '%d/%m/%Y %h:%i %p') AS fecha_creacion,
               a.is_visto,
               t.descripcion AS tipo_apunte_descripcion
        FROM apunte a
        LEFT JOIN tipo_apunte t ON t.tipo_apunte_id = a.tipo_apunte_id
        ORDER BY a.apunte_id DESC
        LIMIT 0, 400
    ");
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);
});



/* Crear */
Flight::route('POST /apunte/crear', function () {

    $d = Flight::request()->data->getData(); // { tipo_apunte_id, texto }

    // Convertimos emojis a entidades HTML numéricas antes de insertar:
    $textoEscapado = util::convertirEmojisAEntidadesHtml($d['texto']);

    DB::insert('apunte', [
        'texto'          => $textoEscapado,
        'tipo_apunte_id' => $d['tipo_apunte_id'],
        'fecha_creacion' => date('Y-m-d H:i:s'),
        'is_visto'       => 0
    ]);

    Flight::json([
        'ok' => true,
        'id' => DB::insertId()
    ]);
});

/* Editar */
Flight::route('POST /apunte/editar', function () {
    $d = Flight::request()->data->getData();   // { apunte_id, tipo_apunte_id, texto }
    $textoEscapado = util::convertirEmojisAEntidadesHtml($d['texto']);

    DB::update('apunte',
        ['texto'=>$textoEscapado,'tipo_apunte_id'=>$d['tipo_apunte_id']],
        'apunte_id=%i', $d['apunte_id']
    );
    Flight::json(['ok'=>true]);
});

/* Eliminar */
Flight::route('POST /apunte/eliminar', function () {
    $d = Flight::request()->data->getData();   // { id }
    DB::delete('apunte','apunte_id=%i',$d['id']);
    Flight::json(['ok'=>true]);
});

/*  api/ApunteService.php  (o donde tengas tus rutas)  */
Flight::route('GET /apunte/listar_pag', function () {

    // Parámetros ?page=1&limit=50
    $page  = isset($_GET['page'])  ? max(1, (int)$_GET['page'])  : 1;
    $limit = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 50;
    $offset = ($page - 1) * $limit;

    // dd($page);
    // dd($limit);

    // DB::debugMode(true);
    DB::$param_char = '?';

    $rows = DB::query(
        "SELECT a.apunte_id,
                a.texto,
                a.tipo_apunte_id,
                t.descripcion AS tipo,
                t.color AS color,
                DATE_FORMAT(a.fecha_creacion, '%d/%m/%Y %h:%i %p') AS fecha_creacion,
                a.is_visto,
                t.descripcion AS tipo_apunte_descripcion
         FROM apunte a
         LEFT JOIN tipo_apunte t ON t.tipo_apunte_id = a.tipo_apunte_id
         ORDER BY a.apunte_id DESC
         LIMIT ?d, ?d",
         $offset, $limit
    );

    // dd($rows);

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);
});

Flight::route('POST /apunte/is_visto', function () {
    $d = Flight::request()->data->getData();   // { id }
    DB::update('apunte',
        ['texto'=>$d['texto'],'is_visto'=>1],
        'apunte_id=%i', $d['apunte_id']
    );
    Flight::json(['ok'=>true]);
});

/* Listar apuntes por tipo con paginación */
Flight::route('GET /apuntesPorTipo/@tipo_apunte_id', function($tipo_apunte_id) {
    include DEFINITION;
    // (Opcional) validar autenticación
    // login_admin::autentificar_administrador();

    // Parámetros de paginación ?page=1&limit=50
    $page  = isset($_GET['page'])  ? max(1, (int)$_GET['page'])  : 1;
    $limit = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 50;
    $offset = ($page - 1) * $limit;

    // Para usar preparación de parámetros con “?”
    DB::$param_char = '?';

    // Consulta filtrada y paginada
    $rows = DB::query(
        "SELECT 
            a.apunte_id,
            a.texto,
            a.tipo_apunte_id,
            t.descripcion AS tipo,
            t.color,
            DATE_FORMAT(a.fecha_creacion, '%d/%m/%Y %h:%i %p') AS fecha_creacion,
            a.is_visto,
            t.descripcion AS tipo_apunte_descripcion
         FROM apunte a
         LEFT JOIN tipo_apunte t ON t.tipo_apunte_id = a.tipo_apunte_id
         WHERE a.tipo_apunte_id = ?d
         ORDER BY a.apunte_id DESC
         LIMIT ?d, ?d",
         (int)$tipo_apunte_id,
         $offset,
         $limit
    );

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);
});

/* ─── apunte: editar sólo tipo ─── */
Flight::route('POST /apunte/editar_tipo', function() {
    // Datos esperados: { apunte_id, tipo_apunte_id }
    $d = Flight::request()->data->getData();

    // Actualizamos únicamente el tipo_apunte_id
    DB::update('apunte',
        ['tipo_apunte_id' => $d['tipo_apunte_id']],
        'apunte_id=%i', $d['apunte_id']
    );

    // Devolvemos confirmación
    Flight::json(['ok' => true]);
});
