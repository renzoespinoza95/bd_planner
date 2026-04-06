<?php

Flight::route('GET /app/tipo_apunte/listar', function () {

    $tipos = DB::query("SELECT tipo_apunte_id, descripcion FROM tipo_apunte ORDER BY descripcion");
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($tipos, JSON_UNESCAPED_UNICODE);
});

Flight::route('POST /app/apunte/crear', function () {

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

Flight::route('POST /app/apunte/editar', function () {
    $d = Flight::request()->data->getData();   // { apunte_id, tipo_apunte_id, texto }
    $textoEscapado = util::convertirEmojisAEntidadesHtml($d['texto']);

    DB::update('apunte',
        ['texto'=>$textoEscapado,'tipo_apunte_id'=>$d['tipo_apunte_id']],
        'apunte_id=%i', $d['apunte_id']
    );
    Flight::json(['ok'=>true]);
});

Flight::route('GET /app/apunte/listar_pag', function () {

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

Flight::route('POST /app/apunte/eliminar', function () {
    $d = Flight::request()->data->getData();   // { id }
    DB::delete('apunte','apunte_id=%i',$d['id']);
    Flight::json(['ok'=>true]);
});

Flight::route('POST /app/apunte/is_visto', function () {
    $d = Flight::request()->data->getData();   // { id }
    DB::update('apunte',
        ['texto'=>$d['texto'],'is_visto'=>1],
        'apunte_id=%i', $d['apunte_id']
    );
    Flight::json(['ok'=>true]);
});

Flight::route('POST /app/punte/editar_tipo', function() {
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


Flight::route('GET /app/apunte/listar_modelo_pmt', function () {

    // Parámetros ?page=1&limit=50
    $page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 50;

    $offset = ($page - 1) * $limit;

    $rows = DB::query(
        "SELECT
            m.*,
            t.*
        FROM modelo_pmt m
        LEFT JOIN tipo_pmt t 
            ON t.tipo_pmt_id = m.tipo_pmt_id
        ORDER BY m.modelo_pmt_id DESC
        LIMIT %i, %i",
        $offset,
        $limit
    );

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);

});


Flight::route('GET /app/detalleApunte/@apunte_id', function($apunte_id){

    $row = DB::queryFirstRow(
        "SELECT
            a.apunte_id,
            a.titulo,
            a.texto,
            a.tipo_apunte_id,
            t.descripcion AS tipo_apunte,
            t.color,
            a.is_visto,
            a.fecha_creacion
        FROM apunte a
        LEFT JOIN tipo_apunte t 
            ON t.tipo_apunte_id = a.tipo_apunte_id
        WHERE a.apunte_id = %i",
        $apunte_id
    );

    if(!$row){
        Flight::json([
            "ok" => false,
            "mensaje" => "Apunte no encontrado"
        ]);
        return;
    }

    Flight::json([
        "ok" => true,
        "data" => $row
    ]);
});

Flight::route('POST /app/modelo/eliminar', function () {

    $d = Flight::request()->data->getData();   // { modelo_pmt_id }

    DB::delete(
        'modelo_pmt',
        'modelo_pmt_id=%i',
        $d['modelo_pmt_id']
    );

    Flight::json([
        'ok' => true
    ]);

});

Flight::route('GET /app/detalleModelo/@modelo_pmt_id', function($modelo_pmt_id){

    $row = DB::queryFirstRow(
        "SELECT
            m.modelo_pmt_id,
            m.desc01,
            m.desc02,
            m.prompt,
            m.img,
            m.tipo_pmt_id,
            t.descripcion AS tipo_pmt_descripcion,
            m.fecha_creacion
        FROM modelo_pmt m
        LEFT JOIN tipo_pmt t 
            ON t.tipo_pmt_id = m.tipo_pmt_id
        WHERE m.modelo_pmt_id = %i",
        $modelo_pmt_id
    );

    if(!$row){
        Flight::json([
            'ok' => false,
            'mensaje' => 'Modelo no encontrado'
        ]);
        return;
    }

    Flight::json([
        'ok' => true,
        'data' => $row
    ]);

});

Flight::route('POST /app/modelo/editar', function () {

    $d = Flight::request()->data->getData(); 
    // { modelo_pmt_id, desc01, desc02, prompt, img, tipo_pmt_id }

    DB::update(
        'modelo_pmt',
        [
            'desc01' => $d['desc01'],
            'desc02' => $d['desc02'],
            'prompt' => $d['prompt'],
            'img' => $d['img'],
            'tipo_pmt_id' => $d['tipo_pmt_id']
        ],
        'modelo_pmt_id=%i',
        $d['modelo_pmt_id']
    );

    Flight::json([
        'ok' => true
    ]);

});

Flight::route('GET /app/tipo_pmt/listado', function () {

    $rows = DB::query(
        "SELECT
            tipo_pmt_id,
            descripcion,
            is_favorito
        FROM tipo_pmt
        ORDER BY tipo_pmt_id ASC"
    );

    Flight::json($rows);

});

Flight::route('GET /app/modelos/listaxTipo/@tipo_pmt_id', function($tipo_pmt_id){

    $rows = DB::query(
        "SELECT
            modelo_pmt_id,
            desc01,
            desc02,
            prompt,
            img,
            tipo_pmt_id,
            fecha_creacion
        FROM modelo_pmt
        WHERE tipo_pmt_id = %i
        ORDER BY modelo_pmt_id DESC",
        $tipo_pmt_id
    );

    Flight::json($rows);

});

Flight::route('POST /app/modelos/buscar', function () {

    $d = Flight::request()->data->getData(); 

    $texto = isset($d['texto']) ? trim($d['texto']) : '';

    if ($texto === '') {
        Flight::json([
            "ok" => false,
            "mensaje" => "Texto de búsqueda vacío"
        ]);
        return;
    }

    $buscar = "%" . $texto . "%";

    $rows = DB::query(
        "SELECT
            m.modelo_pmt_id,
            m.desc01,
            m.desc02,
            m.prompt,
            m.img,
            m.tipo_pmt_id,
            m.fecha_creacion,
            t.descripcion AS descripcion,
            CONCAT(t.descripcion,' ',m.desc01) AS texto_busqueda
        FROM modelo_pmt m
        LEFT JOIN tipo_pmt t 
            ON t.tipo_pmt_id = m.tipo_pmt_id
        WHERE CONCAT(
                t.descripcion COLLATE utf8mb4_unicode_ci,
                ' ',
                m.desc01 COLLATE utf8mb4_unicode_ci
        ) LIKE %s
        ORDER BY m.modelo_pmt_id DESC
        LIMIT 0,100",
        $buscar
    );

    Flight::json([
        "ok" => true,
        "data" => $rows
    ]);

});