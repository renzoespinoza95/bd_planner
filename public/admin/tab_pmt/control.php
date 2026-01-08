<?php
/* -------------------------------
 * Vista /tab3
 * ------------------------------- */
Flight::route('GET /pmt_final/inicio', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    include $path_public . '/admin/tab_pmt/inicio.php';
});

Flight::route('GET /pmt_final/listar', function() {
    DB::query("SET NAMES 'utf8'");
    $rows = DB::query("
        SELECT 
            p.*, 
            DATE_FORMAT(p.fecha_creacion,'%Y-%m-%d %H:%i:%s') AS fecha_creacion
        FROM pmt_final p
        ORDER BY p.pmt_final_id DESC
    ");
    Flight::json($rows);
});

Flight::route('POST /pmt_final/crear', function() {
    $d = Flight::request()->data->getData();

    DB::insert('pmt_final', [
        'texto_en'       => $d['texto_en'],
        'texto_es'       => $d['texto_es'],
        'img'            => $d['img'],
        'cant_chars'     => intval($d['cant_chars']),
        'fecha_creacion' => date('Y-m-d H:i:s')
    ]);

    Flight::json(['status'=>'ok']);
});

Flight::route('POST /pmt_final/editar', function() {
    $d = Flight::request()->data->getData();

    DB::update('pmt_final', [
        'texto_en'   => $d['texto_en'],
        'texto_es'   => $d['texto_es'],
        'img'        => $d['img'],
        'cant_chars' => intval($d['cant_chars'])
    ], "pmt_final_id=%i", $d['pmt_final_id']);

    Flight::json(['status'=>'ok']);
});

Flight::route('POST /pmt_final/eliminar', function() {
    $d = Flight::request()->data->getData();

    DB::delete('pmt_final', "pmt_final_id=%i", $d['id']);

    Flight::json(['status'=>'ok']);
});

Flight::route('POST /foto_pmt', function() {
    $d = Flight::request()->data->getData();

    if (!isset($d['base64']) || !$d['base64']) {
        Flight::json(['status'=>'error','msg'=>'base64 vacío'],400);
        return;
    }

    $b64 = $d['base64'];
    $imgData = explode(',', $b64);
    $bin = base64_decode(end($imgData));

    $filename = 'pmt_' . date('Ymd_His') . '_' . rand(100,999) . '.jpg';

    $path = __DIR__ . '/../public/pmt/' . $filename;
    file_put_contents($path, $bin);

    Flight::json([
        'status'=>'ok',
        'url'=> "/pmt/$filename"
    ]);
});

