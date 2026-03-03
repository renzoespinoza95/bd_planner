<?php
Flight::route('GET /vista/@id', function($id){
    include DEFINITION;

    $rows = DB::query("
        SELECT 
            pw.titulo AS pag_titulo,
            pr.parrweb_id,
            pr.titulo,
            pr.url_img,
            pr.url_video
        FROM pagweb pw
        LEFT JOIN parrweb pr ON pr.pagweb_id = pw.pagweb_id
        WHERE pw.proyecto_id = %i
        AND pw.clave_txt = 'BARSI_INICIO'
        ORDER BY pr.parrweb_id ASC
    ", $id);

    if (!$rows) die("No encontrado");

    $pagTitulo = $rows[0]['pag_titulo'];

    include 'regentis/index.php';
});


Flight::route('GET /landing/@id', function($id){

    include DEFINITION;

    $pagweb_id = intval($id);
    if ($pagweb_id <= 0) {
        http_response_code(400);
        die("ID inválido");
    }

    // PAGWEB
    $pagweb = DB::queryFirstRow("
        SELECT *
        FROM pagweb
        WHERE pagweb_id = %i
        LIMIT 1
    ", $pagweb_id);

    if (!$pagweb) {
        http_response_code(404);
        die("Página no encontrada");
    }

    // PROYECTO
    $proyecto = DB::queryFirstRow("
        SELECT proyecto_id, nombre, layout, color
        FROM proyecto
        WHERE proyecto_id = %i
        LIMIT 1
    ", $pagweb['proyecto_id']);

    if (!$proyecto) {
        http_response_code(404);
        die("Proyecto no encontrado");
    }

    // PARRWEB
    $parrwebs = DB::query("
        SELECT *
        FROM parrweb
        WHERE pagweb_id = %i
        ORDER BY parrweb_id ASC
    ", $pagweb_id);

    // VARIABLES GLOBALES
    $siteTitle       = $pagweb['titulo'];
    $siteDescripcion = $pagweb['metatag01'] ?? '';
    $siteKeywords    = $pagweb['metatag02'] ?? '';
    $siteColor       = $proyecto['color'] ?? '#5f4dee';
    $siteNombre      = $proyecto['nombre'];
    $headerImage     = $pagweb['url_img01'] ?? '';

    $imgBaseFullPag  = vari('PICS_PAG_WEB_FULL');
    $imgBaseFullParr = vari('PICS_PARR_WEB_FULL');

    include VARPATH . '/html/landing/index.php';
});