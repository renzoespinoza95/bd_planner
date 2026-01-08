<?php
Flight::route('GET /mud/listaTipevnt', function(){
    include DEFINITION;
    login_admin::autentificar_administrador();
    $titulo_app = 'Lista de Tipevnt';
    $req    = Flight::request();
    $params = $req->query->getData();
    $todo_get = http_build_query($params);
    $base_get = $apphost . '/mud/listaTipevnt';
    include $path_public . '/admin/mud_tipevnt/inicio/inicio.php';
});

// GET: Formulario modal editar tipo de evento
Flight::route('GET /mud/editarTipevnt/@tipevnt_id', function($tipevnt_id){
    include DEFINITION;
    login_admin::autentificar_administrador();
    $miURL = Flight::request()->query->miURL;
    $detalle_tipevnt = mud_tipevnt::detalle_tipevnt($tipevnt_id);
    include $path_public . '/admin/mud_tipevnt/frm_modal/mud_tipevnt_editar.php';
});

// GET: Formulario full editar tipo de evento
Flight::route('GET /mud/editarFullTipevnt/@tipevnt_id', function($tipevnt_id){
    include DEFINITION;
    login_admin::autentificar_administrador();
    $titulo_app = 'Editar Tipevnt';
    $todo_get = '';
    $base_get = $apphost . '/mud/listaTipevnt';
    $detalle_tipevnt = mud_tipevnt::detalle_tipevnt($tipevnt_id);
    include $path_public . '/admin/mud_tipevnt/frm_full/inicio_full_editar.php';
});

// GET: Formulario full agregar tipo de evento
Flight::route('GET /mud/agregarFullTipevnt', function(){
    include DEFINITION;
    login_admin::autentificar_administrador();
    $titulo_app = 'Agregar Tipevnt';
    $todo_get = '';
    $base_get = $apphost . '/mud/listaTipevnt';
    include $path_public . '/admin/mud_tipevnt/frm_full/inicio_full_agregar.php';
});

// POST: Cambiar estado (IS)
Flight::route('POST /mud/isTipevnt', function(){
    include DEFINITION;
    extract($_POST);
    mud_tipevnt::editar_tipevnt($tipevnt_id, $campo, $valor);
    echo 'exito';
});

// POST: Edición genérica (EDU)
Flight::route('POST /mud/eduTipevnt', function(){
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);
    $texto = util::guardar_palabra_latina($texto);
    mud_tipevnt::editar_tipevnt($edu_id, $campo, $texto);
    echo util::ok();
});

// POST: Agregar tipo de evento
Flight::route('POST /mud/agregarTipevnt', function(){
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);
    $descripcion = util::guardar_palabra_latina($txt_descripcion);
    mud_tipevnt::agregar_tipevnt($descripcion);
    $redir = util::traducir_url($txt_miURL);
    Flight::redirect($redir);
});

// GET: Buscar tipo de evento
Flight::route('GET /mud/buscarTipevnt', function(){
    include DEFINITION;
    login_admin::autentificar_administrador();
    $titulo_app = 'Resultado de tipevnt';
    $req = Flight::request();
    $cbo_filtro   = strtolower($req->query->cbo_filtro);
    $txt_criterio = $req->query->txt_criterio;
    $params   = $req->query->getData();
    $todo_get = http_build_query($params);
    $base_get = $apphost . '/mud/buscarTipevnt';
    include $path_public . '/admin/mud_tipevnt/inicio_buscar/inicio_buscar.php';
});

// POST: Guardar edición tipo de evento
Flight::route('POST /mud/editarTipevnt', function(){
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);
    $tipevnt_id  = $txt_tipevnt_id;
    $descripcion = util::guardar_palabra_latina($txt_descripcion);
    mud_tipevnt::editar_tipevnt($tipevnt_id, 'descripcion', $descripcion);
    $redir = util::traducir_url($txt_miURL);
    Flight::redirect($redir);
});

// POST: Eliminar tipo de evento individual
Flight::route('POST /mud/eliminarTipevnt', function(){
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);
    mud_tipevnt::eliminar_tipevnt($tipevnt_id);
});

// POST: Eliminar varios tipos de evento
Flight::route('POST /mud/eliminarVariosTipevnt', function(){
    include DEFINITION;
    extract($_POST);
    __::each($info, function($item){
        mud_tipevnt::eliminar_tipevnt($item);
    });
    echo json_encode(['res'=>'ok']);
});

// POST: Editar orden de tipos de evento
Flight::route('POST /mud/editarOrdenTipevnt', function(){
    include DEFINITION;
    extract($_POST);
    __::each($info, function($item){
        tipevnt::editar_mud_tipevnt($item['tipevnt_id'], 'orden', $item['orden']);
    });
    echo json_encode(['res'=>'ok']);
});

// GET: Generar reporte web de tipos de evento
Flight::route('GET /mud/reporteWebTipevnt', function(){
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
        'listado' => mud_tipevnt::lista_tipevnt_paginacion(0,100)
    ];
    $html = $mustache->render(
        file_get_contents(VARPATH . '/public/admin/mud_tipevnt/tpl_lista_tipevnt.html'),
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

// GET: Generar reporte Excel de tipos de evento
Flight::route('GET /mud/reporteExcelTipevnt', function(){
    include DEFINITION;
    login_admin::autentificar_administrador();
    $proc_excel = new proc_excel_mud_tipevnt($objPHPExcel);
    $proc_excel->descargar_archivo();
});