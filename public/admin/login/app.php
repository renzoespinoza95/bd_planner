<?php
// POST /coral/login
Flight::route('POST /coral/login', function () {

    try {

        $data = Flight::request()->data->getData();

        if (!isset($data['sobrenombre']) || !isset($data['clavel'])) {
            Flight::json([
                'status' => 'error',
                'msg'    => 'Payload incompleto'
            ], 400);
            return;
        }

        // 🔐 1️⃣ Desencriptar credenciales
        try {
            $sobrenombre = trim(des_barsi($data['sobrenombre']));
            $clavel      = trim(des_barsi($data['clavel']));
        } catch (Exception $e) {
            Flight::json([
                'status' => 'error',
                'msg'    => 'Error al desencriptar credenciales'
            ], 400);
            return;
        }

        if ($sobrenombre === '' || $clavel === '') {
            Flight::json([
                'status' => 'error',
                'msg'    => 'Credenciales vacías'
            ], 400);
            return;
        }

        // 🔎 2️⃣ Buscar usuario
        $row = DB::queryFirstRow(
            "
            SELECT
                u.usu_id,
                u.cod_usu,
                u.nombres_apellidos,
                u.email,
                u.img_perfil,
                u.sobrenombre,
                u.celular,
                u.dni,
                u.provincia,
                u.map_lat,
                u.map_lng,
                u.fecha_creacion,
                u.is_premium,
                u.fecha_fin_premium,
                u.tipoxusu_id,
                t.descripcion AS tipo_usuario,
                u.rol_id,
                u.is_fantasma,
                u.is_acepto_terminos
            FROM reg_usu u
            LEFT JOIN reg_tipoxusu t
                ON t.tipoxusu_id = u.tipoxusu_id
            WHERE u.sobrenombre = %s
            AND u.clavel = %s
            AND (u.is_activo = 1 OR u.is_activo IS NULL)
            LIMIT 1
            ",
            $sobrenombre,
            $clavel
        );

        if (!$row) {
            Flight::json([
                'status' => 'error',
                'msg'    => 'Credenciales incorrectas'
            ], 401);
            return;
        }

        // 🕒 3️⃣ Actualizar último acceso
        DB::update(
            'reg_usu',
            ['fecha_ultimo_acceso' => date('Y-m-d H:i:s')],
            'usu_id=%i',
            $row['usu_id']
        );

        Flight::json([
            'status' => 'ok',
            'data'   => $row
        ], 200, JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {

        Flight::json([
            'status' => 'error',
            'msg'    => 'Error interno del servidor ' . $e
        ], 500);
    }
});