<?php
Flight::route('GET /mud/listaEvnt', function() {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $titulo_app = 'Agenda';
    $req        = Flight::request();
    $params     = $req->query->getData();
    $todo_get   = http_build_query($params);
    $base_get   = $apphost . '/mud/listaEvnt';

    include $path_public . '/admin/mud_evnt/inicio/inicio.php';
    // include $path_public . "/admin/mud_evnt/inicio/tabla_inicio.php";
});

// GET: Lista de eventos filtrada por mes
Flight::route('GET /mud/listaEvnt/@mes_id', function($mes_id) {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $titulo_app = 'Agenda';
    $req        = Flight::request();
    $params     = $req->query->getData();
    $todo_get   = http_build_query($params);
    $base_get   = $apphost . '/mud/listaEvnt';

    include $path_public . '/admin/mud_evnt/inicio/inicio.php';
});

// GET: Modal editar evento
Flight::route('GET /mud/editarEvnt/@evnt_id', function($evnt_id) {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $miURL        = Flight::request()->query->miURL;
    $detalle_evnt = mud_evnt::detalle_evnt($evnt_id);

    include $path_public . '/admin/mud_evnt/frm_modal/mud_evnt_editar.php';
});

// GET: Formulario completo editar evento
Flight::route('GET /mud/editarFullEvnt/@evnt_id', function($evnt_id) {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $titulo_app   = 'Editar Evnt';
    $todo_get     = '';
    $base_get     = $apphost . '/mud/listaEvnt';
    $detalle_evnt = mud_evnt::detalle_evnt($evnt_id);

    include $path_public . '/admin/mud_evnt/frm_full/inicio_full_editar.php';
});

// GET: Formulario completo agregar evento
Flight::route('GET /mud/agregarFullEvnt', function() {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $titulo_app = 'Agregar Evnt';
    $todo_get   = '';
    $base_get   = $apphost . '/mud/listaEvnt';

    include $path_public . '/admin/mud_evnt/frm_full/inicio_full_agregar.php';
});

// POST: Cambiar estado de un campo de evento
Flight::route('POST /mud/isEvnt', function() {
    include DEFINITION;
    extract($_POST);
    mud_evnt::editar_evnt($evnt_id, $campo, $valor);
    echo 'exito';
});

// POST: Edición genérica de un campo de evento
Flight::route('POST /mud/eduEvnt', function() {
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);

    $texto = util::guardar_palabra_latina($texto);
    mud_evnt::editar_evnt($edu_id, $campo, $texto);

    echo util::ok();
});

// POST: Agregar nuevo evento
Flight::route('POST /mud/agregarEvnt', function() {
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);

    $titulo       = util::guardar_palabra_latina($txt_titulo);
    $descripcion  = util::guardar_palabra_latina($txt_descripcion);
    $fecha        = util::fechaSlash2fechaMySQL($txt_fecha);
    $is_cancelado = 0;
    $tipevnt_id   = $txt_tipevnt_id;

    mud_evnt::agregar_evnt($titulo, $descripcion, $fecha, $is_cancelado, $tipevnt_id);
    $redir = $apphost . "/mud/listaEvnt";
    Flight::redirect($redir);
});

// GET: Buscar eventos
Flight::route('GET /mud/buscarEvnt', function() {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $titulo_app  = 'Resultado de evnt';
    $req         = Flight::request();
    $cbo_filtro  = strtolower($req->query->cbo_filtro);
    $txt_criterio = $req->query->txt_criterio;

    $params    = $req->query->getData();
    $todo_get  = http_build_query($params);
    $base_get  = $apphost . '/mud/buscarEvnt';

    include $path_public . '/admin/mud_evnt/inicio_buscar/inicio_buscar.php';
});

// POST: Guardar edición completa de evento
Flight::route('POST /mud/editarEvnt', function() {
    include DEFINITION;
    // var_dump($_POST);
    // exit;
    $post = array_map('trim', $_POST);
    extract($post);

    $evnt_id      = $txt_evnt_id;
    $titulo       = util::guardar_palabra_latina($txt_titulo);
    $descripcion  = util::guardar_palabra_latina($txt_descripcion);
    $fecha        = util::fechaSlash2fechaMySQL($txt_fecha);
    $is_cancelado = isset($_POST['txt_is_cancelado']) ? 1 : 0;
    $tipevnt_id   = $cbo_tipevnt_id_editar;

    mud_evnt::editar_evnt($evnt_id, 'titulo', $titulo);
    mud_evnt::editar_evnt($evnt_id, 'descripcion', $descripcion);
    mud_evnt::editar_evnt($evnt_id, 'fecha', $fecha);
    mud_evnt::editar_evnt($evnt_id, 'is_cancelado', $is_cancelado);
    mud_evnt::editar_evnt($evnt_id, 'tipevnt_id', $tipevnt_id);

    Flight::redirect($apphost . '/mud/listaEvnt');
});

// POST: Eliminar evento individual
Flight::route('POST /mud/eliminarEvnt', function() {
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);
    mud_evnt::eliminar_evnt($evnt_id);
});

// POST: Eliminar varios eventos
Flight::route('POST /mud/eliminarVariosEvnt', function() {
    include DEFINITION;
    extract($_POST);
    __::each($info, function($item) {
        mud_evnt::eliminar_evnt($item);
    });
    echo json_encode(['res' => 'ok']);
});

// POST: Editar orden de eventos
Flight::route('POST /mud/editarOrdenEvnt', function() {
    include DEFINITION;
    extract($_POST);
    __::each($info, function($item) {
        mud_evnt::editar_evnt($item['evnt_id'], 'orden', $item['orden']);
    });
    echo json_encode(['res' => 'ok']);
});

// GET: Generar reporte web de eventos
Flight::route('GET /mud/reporteWebEvnt', function() {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $membrete_institucion = variables_sistema::variable('MEMBRETE_INSTITUCION');
    $membrete_oficina     = 'OFICINA DE RECURSOS HUMANOS';
    $membrete_dependencia = Util::mostrar_palabra_latina(variables_sistema::variable('MEMBRETE_DEPENDENCIA'));
    $ruta_logo            = $varhost . '/public/reportes/logos/logo_unac.jpg';

    $template_data = [
        'informacion' => [
            'membrete_institucion' => $membrete_institucion,
            'membrete_oficina'     => $membrete_oficina,
            'membrete_dependencia' => $membrete_dependencia,
            'ruta_logo'            => $ruta_logo
        ],
        'listado' => mud_evnt::lista_evnt_paginacion(0, 100)
    ];

    $html = $mustache->render(
        file_get_contents(VARPATH . '/public/admin/mud_evnt/tpl_lista_evnt.html'),
        $template_data
    );

    $nombre_archivo = 'pdf_temporal' . time() . '.pdf';
    $ruta_archivo   = VARPATH . '/public/reportes/archivos_temporales/' . $nombre_archivo;
    $wkh_pdf->addPage($html);
    $comando = $wkh_pdf->getCommand($ruta_archivo);

    try {
        exec($comando);
        $ruta_pdf = $varhost . '/public/reportes/archivos_temporales/' . $nombre_archivo;
        Flight::redirect($ruta_pdf);
    } catch (Exception $e) {
        echo $e->getMessage();
    }
});

// GET: Generar reporte Excel de eventos
Flight::route('GET /mud/reporteExcelEvnt', function() {
    include DEFINITION;
    login_admin::autentificar_administrador();
    $proc_excel = new proc_excel_mud_evnt($objPHPExcel);
    $proc_excel->descargar_archivo();
});