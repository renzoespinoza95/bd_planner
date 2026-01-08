<?php
$descripcion = util::guardar_palabra_latina($txt_busq_descripcion);

$total_registros = busq_descripcion2975::cantidad_por_descripcion(
    $descripcion
);
if($total_registros > 0) {
    $paginacion = new Paginator($total_registros,9); 
    // echo $paginacion->display_pages();   
} else {
    echo h::error_paginacion();   
}
?>
<table class="table table-striped">
<?php
	include $path_public . "/admin/mud_tipevnt/th_tabla.php";
?>	
    <tbody>
<?php
// if($total_registros > 0) {
// var_dump(busq_ap_descripcion2975::lista_por_descripcion(
//     $apellido_paterno,
//     $apellido_materno
//	));
// exit;

foreach(busq_descripcion2975::lista_por_descripcion(
    $descripcion
	) as $tipevnt) { 
    include $path_public . "/admin/mud_tipevnt/tr_tabla.php";
    }
// }    
?>   

    </tbody>
    </table>
<?php
// if($total_registros > 0) {
//     echo $paginacion->display_pages();
// } 


include $path_public . "/admin/mud_tipevnt/tabla_js.php";
//include "modal_edu_txt.php";
?>