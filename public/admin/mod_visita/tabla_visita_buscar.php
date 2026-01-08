<?php
$query_where = "";

//=== FILTRO VISITA_ID ===
if($cbo_filtro == "VISITA_ID") {
$query_where = " WHERE visita_id=".$txt_criterio;
}
//=== FILTRO MES ===
if($cbo_filtro == "MES") {
$query_where = " WHERE mes=".$txt_criterio;
}
//=== FILTRO DIA ===
if($cbo_filtro == "DIA") {
$query_where = " WHERE dia=".$txt_criterio;
}
//=== FILTRO ANIO ===
if($cbo_filtro == "ANIO") {
$query_where = " WHERE anio=".$txt_criterio;
}
//=== FILTRO CANT ===
if($cbo_filtro == "CANT") {
$query_where = " WHERE cant=".$txt_criterio;
}
//=== FILTRO ETVIS_ID ===
if($cbo_filtro == "ETVIS_ID") {
$query_where = " WHERE etvis_id=".$txt_criterio;
}


$total_registros = visita::cantidad_visita($query_where);
if($total_registros > 0) {
    $paginacion = new Paginator($total_registros,9); 
    //echo $paginacion->display_pages();   
} else {
    echo h::error_paginacion();   
}
?>
<table class="table table-striped">
<?php
	include "th_tabla.php";
?>	
    <tbody>
<?php
//=== COMBO VISITA_ID ===
if($cbo_filtro == 'VISITA_ID') {
$lista_visita = visita::lista_visita_por_visita_id($txt_criterio);
}
//=== COMBO MES ===
if($cbo_filtro == 'MES') {
$lista_visita = visita::lista_visita_por_mes($txt_criterio);
}
//=== COMBO DIA ===
if($cbo_filtro == 'DIA') {
$lista_visita = visita::lista_visita_por_dia($txt_criterio);
}
//=== COMBO ANIO ===
if($cbo_filtro == 'ANIO') {
$lista_visita = visita::lista_visita_por_anio($txt_criterio);
}
//=== COMBO CANT ===
if($cbo_filtro == 'CANT') {
$lista_visita = visita::lista_visita_por_cant($txt_criterio);
}
//=== COMBO ETVIS_ID ===
if($cbo_filtro == 'ETVIS_ID') {
$lista_visita = visita::lista_visita_por_etvis_id($txt_criterio);
}


//var_dump($cbo_filtro);
//var_dump($lista_dependencia);
//exit;


foreach($lista_visita as $visita) {    
    include "tr_tabla.php";
}
?>    
    </tbody>
    </table>
<?php
include "tabla_js.php";
?>