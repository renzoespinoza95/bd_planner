<?php
/* -------------------------------
 * Vista /tab3
 * ------------------------------- */
Flight::route('GET /url/inicio', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public;                          // asegúrate de tener esta var en tu bootstrap
    include $path_public . '/admin/tab_url/inicio.php';
});


/* =========================================================
   LISTAR
========================================================= */

Flight::route('GET /plnn/url/listar', function() {
    try {

        DB::query("SET NAMES 'utf8mb4'");

        $rows = DB::query("
            SELECT 
                url_pagina_id,
                nombre,
                url,
                visita
            FROM plan_url_pagina
            ORDER BY visita DESC, url_pagina_id DESC
        ");

        Flight::json([
            'status'=>'ok',
            'data'=>$rows
        ]);

    } catch (Exception $e) {

        Flight::json([
            'status'=>'error',
            'msg'=>$e->getMessage()
        ],500);

    }
});

/* =========================================================
   CREAR
========================================================= */

Flight::route('POST /plnn/url/crear', function() {
    try {

        DB::query("SET NAMES 'utf8mb4'");
        $data = Flight::request()->data->getData();

        $nombre = isset($data['nombre']) ? trim($data['nombre']) : '';
        $url    = isset($data['url']) ? trim($data['url']) : '';
        $visita = isset($data['visita']) ? intval($data['visita']) : 0;

        if ($nombre === '') {
            Flight::json(['status'=>'error','msg'=>'Nombre requerido'],400); return;
        }

        if ($url === '') {
            Flight::json(['status'=>'error','msg'=>'URL requerida'],400); return;
        }

        DB::insert('plan_url_pagina',[
            'nombre' => $nombre,
            'url'    => $url,
            'visita' => $visita
        ]);

        Flight::json([
            'status'=>'ok',
            'url_pagina_id'=>DB::insertId()
        ]);

    } catch (Exception $e) {

        Flight::json([
            'status'=>'error',
            'msg'=>$e->getMessage()
        ],500);

    }
});

/* =========================================================
   EDITAR
========================================================= */

Flight::route('POST /plnn/url/editar', function() {
    try {

        DB::query("SET NAMES 'utf8mb4'");
        $data = Flight::request()->data->getData();

        $url_pagina_id = isset($data['url_pagina_id']) ? intval($data['url_pagina_id']) : 0;
        $nombre = isset($data['nombre']) ? trim($data['nombre']) : '';
        $url    = isset($data['url']) ? trim($data['url']) : '';
        $visita = isset($data['visita']) ? intval($data['visita']) : 0;

        if ($url_pagina_id <= 0) {
            Flight::json(['status'=>'error','msg'=>'url_pagina_id inválido'],400); return;
        }

        if ($nombre === '') {
            Flight::json(['status'=>'error','msg'=>'Nombre requerido'],400); return;
        }

        if ($url === '') {
            Flight::json(['status'=>'error','msg'=>'URL requerida'],400); return;
        }

        $row = DB::queryFirstRow("
            SELECT url_pagina_id 
            FROM plan_url_pagina 
            WHERE url_pagina_id=%i
        ",$url_pagina_id);

        if (!$row) {
            Flight::json(['status'=>'error','msg'=>'Registro no existe'],404); return;
        }

        DB::update('plan_url_pagina',[
            'nombre'=>$nombre,
            'url'=>$url,
            'visita'=>$visita
        ],"url_pagina_id=%i",$url_pagina_id);

        Flight::json(['status'=>'ok']);

    } catch (Exception $e) {

        Flight::json([
            'status'=>'error',
            'msg'=>$e->getMessage()
        ],500);

    }
});

/* =========================================================
   ELIMINAR
========================================================= */

Flight::route('POST /plnn/url/eliminar', function() {
    try {

        DB::query("SET NAMES 'utf8mb4'");
        $data = Flight::request()->data->getData();

        $url_pagina_id = isset($data['url_pagina_id']) ? intval($data['url_pagina_id']) : 0;

        if ($url_pagina_id <= 0) {
            Flight::json(['status'=>'error','msg'=>'url_pagina_id inválido'],400); return;
        }

        DB::delete('plan_url_pagina',"url_pagina_id=%i",$url_pagina_id);

        Flight::json(['status'=>'ok']);

    } catch (Exception $e) {

        Flight::json([
            'status'=>'error',
            'msg'=>$e->getMessage()
        ],500);

    }
});

/* =========================================================
   VISITAR
========================================================= */

Flight::route('POST /plnn/url/visitar', function() {
    try {

        DB::query("SET NAMES 'utf8mb4'");
        $data = Flight::request()->data->getData();

        $url_pagina_id = isset($data['url_pagina_id']) ? intval($data['url_pagina_id']) : 0;

        if ($url_pagina_id <= 0) {
            Flight::json(['status'=>'error','msg'=>'url_pagina_id inválido'],400); return;
        }

        DB::query("
            UPDATE plan_url_pagina
            SET visita = IFNULL(visita,0) + 1
            WHERE url_pagina_id = %i
        ", $url_pagina_id);

        Flight::json(['status'=>'ok']);

    } catch (Exception $e) {

        Flight::json([
            'status'=>'error',
            'msg'=>$e->getMessage()
        ],500);

    }
});