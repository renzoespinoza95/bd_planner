<?php
 $id=$tipevnt['tipevnt_id'];
 $h_tr_id="tr_tipevnt_id_".$id;
//=== ATRIBUTOS ===
    $item_descripcion=util::mostrar_palabra_latina($tipevnt['descripcion']);
//=== TIPEVNT_ID ===
echo h::otr(array(
'id'=> $h_tr_id	
));
$input = h::txt(array(
 'type'=>'checkbox',
'name'=>'check_eliminar[]',
'value'=>$id
));
echo h::td(array(
'texto'=> $input . $id,
'data01'=>data('data-title','tipevnt_id')
));
//=== DESCRIPCION ===
$html_a = h::a(array(
    'href'=>'#modal_edu',
    'class'=>'edu_campo',
    'data01' => heq('data-tipevnt_id', $id),
    'data02' => heq('data-toggle', "modal"),    
    'data03' => heq('data-nombre_campo', "descripcion"),    
    'id'=> "edu_descripcion_" . $id,
    'texto'=> $item_descripcion
));
echo h::td(array(
    'texto'=> $html_a,
    'data01'=>data('data-title','descripcion')
));
//=== BOTONES ACCIONES ===
echo h::otd(array());
include "botones_acciones.php";
echo h::ctd();
//============
echo h::ctr();
