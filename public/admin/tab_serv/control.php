<?php
/* -------------------------------
 * Vista /tab3
 * ------------------------------- */
Flight::route('GET /tabserv', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public;                          // asegúrate de tener esta var en tu bootstrap
    include $path_public . '/admin/tab_serv/inicio.php';
});

Flight::route('GET /runrun', function(){

    /* ======================================
       CAPTURAR ERRORES FATALES
    ====================================== */

    register_shutdown_function(function(){

        $error = error_get_last();

        if(
            $error
            &&
            in_array(
                $error['type'],
                [
                    E_ERROR,
                    E_PARSE,
                    E_CORE_ERROR,
                    E_COMPILE_ERROR,
                    E_USER_ERROR
                ]
            )
        ){

            @header('Content-Type: application/json');

            echo json_encode([

                'status'  => 'error',

                'msg'     => 'Fatal error',

                'detalle' => $error['message'],

                'archivo' => $error['file'],

                'linea'   => $error['line']

            ]);

        }

    });

    try {

        /* ======================================
           TIMESTAMP INICIAL
        ====================================== */

        $fecha_check   = date('Y-m-d H:i:s');

        $start_total   = $_SERVER['REQUEST_TIME_FLOAT'];

        $now_php_start = microtime(true);

        /* ======================================
           NGINX -> PHP
        ====================================== */

        $tiempo_nginx_ms = (

            $now_php_start
            -
            $_SERVER['REQUEST_TIME_FLOAT']

        ) * 1000;

        /* ======================================
           MYSQL
        ====================================== */

        $start_mysql = microtime(true);

        $mysql_error = null;

        try {

            DB::query("
                SELECT 1
                FROM administradortbl
                LIMIT 1
            ");

        } catch (\Exception $e) {

            $mysql_error = $e->getMessage();

        }

        $end_mysql = microtime(true);

        $tiempo_mysql_ms = (

            $end_mysql
            -
            $start_mysql

        ) * 1000;

        /* ======================================
           TOTAL
        ====================================== */

        $end_total = microtime(true);

        $tiempo_total_ms = (

            $end_total
            -
            $start_total

        ) * 1000;

        /* ======================================
           PHP PURO
        ====================================== */

        $tiempo_php_ms =

            $tiempo_total_ms
            -
            $tiempo_mysql_ms
            -
            $tiempo_nginx_ms;

        /* ======================================
           ESTADO
        ====================================== */

        if($mysql_error !== null){

            $estado_servidor = 'DOWN';

            $mensaje_error = $mysql_error;

            $http_status = 500;

        } else {

            $mensaje_error = null;

            if($tiempo_total_ms > 500){

                $estado_servidor = 'DEGRADED';

            } else {

                $estado_servidor = 'UP';

            }

            $http_status = 200;

        }

        /* ======================================
           GUARDAR LOG
        ====================================== */

        try {

            $data = [

                'fecha_check'     => $fecha_check,

                'estado_servidor' => $estado_servidor,

                'http_status'     => $http_status,

                'tiempo_nginx_ms' => $tiempo_nginx_ms,

                'tiempo_mysql_ms' => $tiempo_mysql_ms,

                'tiempo_php_ms'   => $tiempo_php_ms,

                'tiempo_total_ms' => $tiempo_total_ms,

                'mensaje_error'   => $mensaje_error

            ];

            DB::insert(
                'cronjob_logs',
                $data
            );

            $insertId = DB::insertId();

        } catch(\Exception $e){

            $insertId = 0;

        }

        /* ======================================
           SI MYSQL FALLA
        ====================================== */

        if($mysql_error !== null){

            Flight::json([

                'status' => 'error',

                'msg'    => 'MYSQL_DOWN',

                'detalle'=> $mysql_error,

                'estado_servidor' => 'DOWN',

                'timings_ms' => [

                    'nginx' => round($tiempo_nginx_ms, 2),

                    'mysql' => round($tiempo_mysql_ms, 2),

                    'php'   => round($tiempo_php_ms, 2),

                    'total' => round($tiempo_total_ms, 2)

                ]

            ], 500);

            return;

        }

        /* ======================================
           RESPUESTA OK
        ====================================== */

        Flight::json([

            'status' => 'ok',

            'insertId' => $insertId,

            'estado_servidor' => $estado_servidor,

            'http_status' => $http_status,

            'timings_ms' => [

                'nginx' => round($tiempo_nginx_ms, 2),

                'mysql' => round($tiempo_mysql_ms, 2),

                'php'   => round($tiempo_php_ms, 2),

                'total' => round($tiempo_total_ms, 2)

            ]

        ], 200);

    } catch(\Throwable $e){

        Flight::json([

            'status' => 'error',

            'msg' => 'SERVER_ERROR',

            'detalle' => $e->getMessage(),

            'archivo' => $e->getFile(),

            'linea' => $e->getLine()

        ], 500);

    }

});

