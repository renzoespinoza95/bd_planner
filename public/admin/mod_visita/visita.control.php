<?php
Flight::route('GET /admin/listaVisita', function() {
    login_admin::autentificar_administrador();
    include $path_public . '/admin/mod_visita/inicio.php';
});

Flight::route('GET /admin/editarVisita/@visita_id', function($visita_id) {
    login_admin::autentificar_administrador();
    $detalle_visita = visita::detalle_visita($visita_id);
    include $path_public . '/admin/mod_visita/visita_editar.php';
});

// Rutas POST (IS)
Flight::route('POST /admin/isIta_IdVisita', function() {
    include DEFINITION;
    extract($_POST);
    visita::is_ita_id($visita_id, $valor);
    echo 'exito';
});

Flight::route('POST /admin/isIs_IdVisita', function() {
    include DEFINITION;
    extract($_POST);
    visita::is_is_id($visita_id, $valor);
    echo 'exito';
});

// Rutas POST (EDU)
$edit_fields = [
    'VisitaVisita_Id' => 'visita_id',
    'VisitaMes'        => 'mes',
    'VisitaDia'        => 'dia',
    'VisitaAnio'       => 'anio',
    'VisitaCant'       => 'cant',
    'VisitaEtvis_Id'   => 'etvis_id'
];

foreach ($edit_fields as $postKey => $field) {
    Flight::route('POST /admin/edu' . $postKey, function() use ($field) {
        include DEFINITION;
        $data = array_map('trim', $_POST);
        extract($data);
        facultad::editar_visita($visita_id, $field, util::guardar_palabra_latina($$field));
        echo 'exito';
    });
}

// Agregar visita
Flight::route('POST /admin/agregarVisita', function() {
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);
    visita::agregar_visita($txt_mes, $txt_dia, $txt_anio, $txt_cant, $txt_etvis_id);
    Flight::redirect($apphost . '/admin/listaVisita');
});

// Buscar visita
Flight::route('POST /admin/buscarVisita', function() {
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);
    include $path_public . '/admin/mod_visita/inicio_buscar.php';
});

// Editar visita (formulario)
Flight::route('POST /admin/editarVisita', function() {
    include DEFINITION;
    $post = array_map('trim', $_POST);
    extract($post);
    visita::editar_visita($txt_visita_id, 'mes', $txt_mes);
    visita::editar_visita($txt_visita_id, 'dia', $txt_dia);
    visita::editar_visita($txt_visita_id, 'anio', $txt_anio);
    visita::editar_visita($txt_visita_id, 'cant', $txt_cant);
    visita::editar_visita($txt_visita_id, 'etvis_id', $txt_etvis_id);
    Flight::redirect($apphost . '/admin/listaVisita');
});

// Eliminar visita individual
Flight::route('POST /admin/eliminarVisita', function() {
    include DEFINITION;
    extract($_POST);
    visita::eliminar_visita($visita_id);
});

// Eliminar varias visitas
Flight::route('POST /admin/eliminarVariosVisita', function() {
    include DEFINITION;
    extract($_POST);
    __::each($info, function($item) {
        visita::eliminar_visita($item);
    });
    echo json_encode(['res' => 'ok']);
});

// Editar orden de visitas
Flight::route('POST /admin/editarOrdenVisita', function() {
    include DEFINITION;
    extract($_POST);
    __::each($info, function($item) {
        visita::editar_visita($item['visita_id'], 'orden', $item['orden']);
    });
    echo json_encode(['res' => 'ok']);
});

// Reporte web de visitas
Flight::route('GET /admin/reporteWebVisita', function() {
    include DEFINITION;
    login_admin::autentificar_administrador();

    $membrete_institucion  = variables_sistema::variable('MEMBRETE_INSTITUCION');
    $membrete_oficina      = 'OFICINA DE RECURSOS HUMANOS';
    $membrete_dependencia  = Util::mostrar_palabra_latina(variables_sistema::variable('MEMBRETE_DEPENDENCIA'));
    $ruta_logo             = $varhost . '/public/reportes/logos/logo_unac.jpg';

    $template_data = [
        'informacion' => [
            'membrete_institucion' => $membrete_institucion,
            'membrete_oficina'     => $membrete_oficina,
            'membrete_dependencia' => $membrete_dependencia,
            'ruta_logo'            => $ruta_logo
        ],
        'listado' => visita::lista_visita_paginacion(0, 100)
    ];

    $html = $mustache->render(
        file_get_contents(VARPATH . '/public/admin/mod_visita/tpl_lista_visita.html'),
        $template_data
    );

    $nombre_archivo  = 'pdf_temporal' . time() . '.pdf';
    $ruta_archivo    = VARPATH . '/public/reportes/archivos_temporales/' . $nombre_archivo;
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