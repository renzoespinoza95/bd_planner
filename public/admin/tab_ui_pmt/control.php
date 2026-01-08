<?php

/* ==========================
 * VISTA PRINCIPAL EDITAR
 * ========================== */
Flight::route('GET /pmt_edit/@id', function($id) {
    include DEFINITION;
    login_admin::autentificar_administrador();

    global $path_public;
    $pmt_edit_id = $id;

    include $path_public . '/admin/tab_ui_pmt/inicio.php';
});


/* ==========================
 * Obtener datos de un pmt_edit
 * ========================== */
Flight::route('GET /pmt_edit/get/@id', function($id) {

    DB::query("SET NAMES 'utf8'");

    $row = DB::queryFirstRow("
        SELECT *
        FROM pmt_final
        WHERE pmt_final_id = %i
    ", $id);

    if (!$row) {
        Flight::json(['status'=>'error','msg'=>'No existe'], 404);
        return;
    }

    Flight::json($row);
});


/* ==========================
 * Actualizar datos de un pmt_edit existente
 * ========================== */
Flight::route('POST /pmt_edit/update', function() {

    $d = Flight::request()->data->getData();

    // =============================================================
    // LIMPIAR HTML → TEXTO PURO
    // =============================================================
    $cont_en = $d['cont_en'] ?? '';
    $cont_es = $d['cont_es'] ?? '';

    // Convertir <br> a espacios para no juntar palabras
    $plain_en = str_replace(["<br>", "<br/>", "<br />"], " ", $cont_en);
    $plain_es = str_replace(["<br>", "<br/>", "<br />"], " ", $cont_es);

    // Quitar etiquetas HTML → deja texto puro
    $plain_en = trim(strip_tags($plain_en));
    $plain_es = trim(strip_tags($plain_es));

    DB::update('pmt_final', [
        // HTML original
        'cont_en' => $cont_en,
        'cont_es' => $cont_es,

        // TEXTO PURO sin HTML
        'texto_en' => $plain_en,
        'texto_es' => $plain_es,

        // Cantidad total de caracteres del texto puro EN
        'cant_chars' => strlen($plain_en),

    ], "pmt_final_id=%i", $d['pmt_edit_id']);

    Flight::json(['status'=>'ok']);
});


Flight::route('GET /elemxfinal/listar/@id', function($pmt_final_id) {

    DB::query("SET NAMES 'utf8'");

    $rows = DB::query("
                SELECT 
          ex.elemxfinal_id,
          ex.pmt_final_id,
          ex.pmt_elem_id,
          ex.orden,
          ex.is_visible,
          pe.texto_en,
          pe.texto_es,
          pe.img AS img_elem,
          pe.cant_chars,
          te.descripcion AS descripcion_tipo
        FROM elemxfinal ex
        JOIN pmt_elem pe ON pe.pmt_elem_id = ex.pmt_elem_id
        JOIN tipelem te ON te.tipelem_id = pe.tipelem_id
        WHERE ex.pmt_final_id = %i
        ORDER BY ex.orden ASC
    ", $pmt_final_id);

    Flight::json($rows);
});

Flight::route('POST /elemxfinal/agregar', function() {
    $d = Flight::request()->data->getData();

    $nextOrden = DB::queryFirstField("
        SELECT IFNULL(MAX(orden),0)+1 
        FROM elemxfinal 
        WHERE pmt_final_id=%i
    ", $d['pmt_edit_id']);

    DB::insert('elemxfinal', [
        'pmt_final_id' => $d['pmt_edit_id'],
        'pmt_elem_id'  => $d['pmt_elem_id'],
        'orden'        => $nextOrden,
        'is_visible'   => 1
    ]);

    Flight::json(['status'=>'ok']);
});


Flight::route('POST /elemxfinal/estado', function() {

    $d = Flight::request()->data->getData();

    DB::update('elemxfinal', [
        'is_visible' => intval($d['is_visible'])
    ], "elemxfinal_id=%i", $d['elemxfinal_id']);

    Flight::json(['status'=>'ok']);
});

Flight::route('POST /elemxfinal/ordenar', function() {

    $d = Flight::request()->data->getData();
    $ordenes = $d['ordenes'];

    DB::startTransaction();

    foreach ($ordenes as $o) {
        DB::update('elemxfinal', [
            'orden' => intval($o['orden'])
        ], "elemxfinal_id=%i", $o['elemxfinal_id']);
    }

    DB::commit();

    Flight::json(['status'=>'ok']);
});

Flight::route('POST /elemxfinal/eliminar', function() {

    $d = Flight::request()->data->getData();

    DB::delete('elemxfinal', "elemxfinal_id=%i", $d['elemxfinal_id']);

    Flight::json(['status'=>'ok']);
});

Flight::route('GET /tipelem/listar', function() {

    DB::query("SET NAMES 'utf8'");

    $rows = DB::query("SELECT * FROM tipelem ORDER BY orden ASC");

    Flight::json($rows);
});


Flight::route('GET /pmt_elem/listar', function() {

    DB::query("SET NAMES 'utf8'");

    $rows = DB::query("
        SELECT
            e.*,
            t.descripcion AS descripcion_tipo,

            e.texto_en AS texto_en_limpio,
            e.texto_es AS texto_es_limpio

        FROM pmt_elem e
        LEFT JOIN tipelem t ON t.tipelem_id = e.tipelem_id
        ORDER BY e.pmt_elem_id DESC
    ");

    Flight::json([ 'data' => $rows ]);
});


Flight::route('POST /pmt_elem/crear', function() {

    $d = Flight::request()->data->getData();

    $texto_en = $d['texto_en'];
    $texto_es = $d['texto_es'];
    $img_html = $d['img'];

    // Extrar primera imagen del HTML <img src="...">
    preg_match('/<img[^>]+src="([^">]+)"/', $img_html, $m);
    $img_url = isset($m[1]) ? $m[1] : null;

    $cant = (strlen($texto_en) + strlen($texto_es));

    DB::insert('pmt_elem', [
        'tipelem_id' => intval($d['tipelem_id']),
        'texto_en'   => $texto_en,
        'texto_es'   => $texto_es,
        'img'        => $img_url,
        'cant_chars' => $cant
    ]);

    Flight::json(['status'=>'ok']);
});

Flight::route('GET /pmt_elem/obtener/@id', function($id){
    DB::query("SET NAMES 'utf8'");
    $row = DB::queryFirstRow("SELECT * FROM pmt_elem WHERE pmt_elem_id=%i", $id);
    Flight::json($row);
});

Flight::route('POST /pmt_elem/editar', function () {
    $d = Flight::request()->data->getData();

    // extraer imagen del HTML
    preg_match('/<img[^>]+src="([^">]+)"/', $d['img'], $m);
    $img_url = $m[1] ?? null;

    $cant = strlen($d['texto_en']) + strlen($d['texto_es']);

    DB::update('pmt_elem', [
        'tipelem_id' => intval($d['tipelem_id']),
        'texto_en'   => $d['texto_en'],
        'texto_es'   => $d['texto_es'],
        'img'        => $img_url,
        'cant_chars' => $cant
    ], "pmt_elem_id=%i", $d['pmt_elem_id']);

    Flight::json(['status'=>'ok']);
});

Flight::route('GET /pmt_elem/get/@id', function($id) {
    DB::query("SET NAMES 'utf8'");
    $d = DB::queryFirstRow("SELECT * FROM pmt_elem WHERE pmt_elem_id=%i", $id);
    Flight::json($d);
});

Flight::route('POST /pmt_elem/update', function () {
    $d = Flight::request()->data->getData();

    $cant = strlen($d['texto_en']) + strlen($d['texto_es']);

    // Obtener primera imagen del HTML
    preg_match('/<img[^>]+src="([^">]+)"/', $d['img'], $m);
    $img_url = $m[1] ?? null;

    DB::update('pmt_elem', [
        'tipelem_id' => $d['tipelem_id'],
        'texto_en'   => $d['texto_en'],
        'texto_es'   => $d['texto_es'],
        'img'        => $img_url,
        'cant_chars' => $cant
    ], "pmt_elem_id=%i", $d['pmt_elem_id']);

    Flight::json(['status' => 'ok']);
});
