<?php

$total_registros = visita::cantidad_visita();
if($total_registros > 0) {
    $paginacion = new Paginator($total_registros,9); 
    echo $paginacion->display_pages();   
} else {
    echo h::error_paginacion();   
}
?>
<section id="no-more-tables">
<table class="table table-striped">
<?php
	include "th_tabla.php";
?>	
    <tbody>
<?php
if($total_registros > 0) {
foreach(visita::lista_visita_paginacion($paginacion->limit_start, $paginacion->limit_end) as $visita) { 
    include "tr_tabla.php";
    }
}    
?>   

    </tbody>
    </table>
</section>	
<?php
if($total_registros > 0) {
    echo $paginacion->display_pages();
} 

include "tabla_js.php";
?>