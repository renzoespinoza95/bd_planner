<?php
$query_where = "";

if($total_registros > 0) {

//=== FILTRO EVNT_ID ===
if($cbo_filtro == "evnt_id") {
$total_registros = mud_evnt::cantidad_evnt_por_evnt_id($txt_criterio);
}
//=== FILTRO TITULO ===
if($cbo_filtro == "titulo") {
$total_registros = mud_evnt::cantidad_evnt_por_titulo($txt_criterio);
}
//=== FILTRO DESCRIPCION ===
if($cbo_filtro == "descripcion") {
$total_registros = mud_evnt::cantidad_evnt_por_descripcion($txt_criterio);
}
//=== FILTRO FECHA ===
if($cbo_filtro == "fecha") {
$total_registros = mud_evnt::cantidad_evnt_por_fecha($txt_criterio);
}
//=== FILTRO IS_CANCELADO ===
if($cbo_filtro == "is_cancelado") {
$total_registros = mud_evnt::cantidad_evnt_por_is_cancelado($txt_criterio);
}
//=== FILTRO TIPEVNT_ID ===
if($cbo_filtro == "tipevnt_id") {
$total_registros = mud_evnt::cantidad_evnt_por_tipevnt_id($txt_criterio);
}


}

$total_registros = mud_evnt::cantidad_evnt($query_where);
if($total_registros > 0) {
    $paginacion = new Paginator($total_registros,9); 
    echo $paginacion->display_pages();   
} else {
    echo h::error_paginacion(); 
	exit;	
}
?>
<table class="table table-striped">
<?php
	include $path_public . "/admin/mud_evnt/th_tabla.php";     	
?>	
    <tbody>
<?php
//=== COMBO EVNT_ID ===
if($cbo_filtro == 'evnt_id') {
$lista_evnt = mud_evnt::lista_evnt_por_evnt_id(
    $txt_criterio,
    $paginacion->limit_start, 
    $paginacion->limit_end);
}
//=== COMBO TITULO ===
if($cbo_filtro == 'titulo') {
$lista_evnt = mud_evnt::lista_evnt_por_titulo(
    $txt_criterio,
    $paginacion->limit_start, 
    $paginacion->limit_end);
}
//=== COMBO DESCRIPCION ===
if($cbo_filtro == 'descripcion') {
$lista_evnt = mud_evnt::lista_evnt_por_descripcion(
    $txt_criterio,
    $paginacion->limit_start, 
    $paginacion->limit_end);
}
//=== COMBO FECHA ===
if($cbo_filtro == 'fecha') {
$lista_evnt = mud_evnt::lista_evnt_por_fecha(
    $txt_criterio,
    $paginacion->limit_start, 
    $paginacion->limit_end);
}
//=== COMBO IS_CANCELADO ===
if($cbo_filtro == 'is_cancelado') {
$lista_evnt = mud_evnt::lista_evnt_por_is_cancelado(
    $txt_criterio,
    $paginacion->limit_start, 
    $paginacion->limit_end);
}
//=== COMBO TIPEVNT_ID ===
if($cbo_filtro == 'tipevnt_id') {
$lista_evnt = mud_evnt::lista_evnt_por_tipevnt_id(
    $txt_criterio,
    $paginacion->limit_start, 
    $paginacion->limit_end);
}


//var_dump($cbo_filtro);
//var_dump($lista_dependencia);
//exit;
if($total_registros > 0) {

foreach($lista_evnt as $evnt) {    
	include $path_public . "/admin/mud_evnt/tr_tabla.php";     
}

}
?>    
    </tbody>
    </table>
<?php
if($total_registros > 0) {
    echo $paginacion->display_pages();
} 


include $path_public . "/admin/mud_evnt/tabla_js.php";     
?>