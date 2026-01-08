<?php

$total_registros = mud_tipevnt::cantidad_tipevnt();
if($total_registros > 0) {
    $paginacion = new Paginator($total_registros,9); 
    echo $paginacion->display_pages();   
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
if($total_registros > 0) {
foreach(mud_tipevnt::lista_tipevnt_paginacion($paginacion->limit_start, $paginacion->limit_end) as $tipevnt) { 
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
//include "modal_edu_txt.php";
?>