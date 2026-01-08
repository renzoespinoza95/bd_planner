<?php
$query_where = "";

if($total_registros > 0) {

//=== FILTRO TIPEVNT_ID ===
if($cbo_filtro == "tipevnt_id") {
$total_registros = mud_tipevnt::cantidad_tipevnt_por_tipevnt_id($txt_criterio);
}
//=== FILTRO DESCRIPCION ===
if($cbo_filtro == "descripcion") {
$total_registros = mud_tipevnt::cantidad_tipevnt_por_descripcion($txt_criterio);
}


}

$total_registros = mud_tipevnt::cantidad_tipevnt($query_where);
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
	include $path_public . "/admin/mud_tipevnt/th_tabla.php";     	
?>	
    <tbody>
<?php
//=== COMBO TIPEVNT_ID ===
if($cbo_filtro == 'tipevnt_id') {
$lista_tipevnt = mud_tipevnt::lista_tipevnt_por_tipevnt_id(
    $txt_criterio,
    $paginacion->limit_start, 
    $paginacion->limit_end);
}
//=== COMBO DESCRIPCION ===
if($cbo_filtro == 'descripcion') {
$lista_tipevnt = mud_tipevnt::lista_tipevnt_por_descripcion(
    $txt_criterio,
    $paginacion->limit_start, 
    $paginacion->limit_end);
}


//var_dump($cbo_filtro);
//var_dump($lista_dependencia);
//exit;
if($total_registros > 0) {

foreach($lista_tipevnt as $tipevnt) {    
	include $path_public . "/admin/mud_tipevnt/tr_tabla.php";     
}

}
?>    
    </tbody>
    </table>
<?php
if($total_registros > 0) {
    echo $paginacion->display_pages();
} 

include $path_public . "/admin/mud_tipevnt/tabla_js.php";     
?>