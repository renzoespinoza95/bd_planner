<?php
/* ─── tipo_apunte: CRUD ─── */
Flight::route('GET /mud/listaTipoApunte', function(){
    include DEFINITION;
    login_admin::autentificar_administrador();
    include $path_public . '/admin/mud_tipo_apunte/inicio.php';
});

/* Listar */
Flight::route('GET /tipo_apunte/listar', function () {
    $rows = DB::query("SELECT tipo_apunte_id, descripcion, color FROM tipo_apunte ORDER BY tipo_apunte_id DESC");
    Flight::json($rows);
});

/* Crear */
Flight::route('POST /tipo_apunte/crear', function () {
    $p = Flight::request()->data->getData();          // { descripcion }
    DB::insert('tipo_apunte', [
      'descripcion' => $p['descripcion'],
      'color'       => $p['color']
    ]);
    Flight::json(['ok' => true, 'id' => DB::insertId()]);
});

/* Editar */
Flight::route('POST /tipo_apunte/editar', function () {
    $p = Flight::request()->data->getData();          // { tipo_apunte_id, descripcion }
    DB::update('tipo_apunte',
        [
          'descripcion' => $p['descripcion'],
          'color'       => $p['color']
        ],
        'tipo_apunte_id = %i', $p['tipo_apunte_id']
    );
    Flight::json(['ok' => true]);
});

/* Eliminar */
Flight::route('POST /tipo_apunte/eliminar', function () {
    $p = Flight::request()->data->getData();          // { id }
    DB::delete('tipo_apunte', 'tipo_apunte_id=%i', $p['id']);
    Flight::json(['ok' => true]);
});