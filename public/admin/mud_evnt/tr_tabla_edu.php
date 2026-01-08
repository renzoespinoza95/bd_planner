<?php
 $id=$evnt['evnt_id'];
 $h_tr_id="tr_evnt_id_".$id;
//=== ATRIBUTOS ===
    $item_titulo=util::mostrar_palabra_latina($evnt['titulo']);
    $item_descripcion=util::mostrar_palabra_latina($evnt['descripcion']);
    $item_fecha=util::conv_fecha_normal_hacia_fecha_sello($evnt['fecha']);
    $item_is_cancelado=$evnt['is_cancelado'];
    $item_tipevnt_id=$evnt['tipevnt_id'];
//=== EVNT_ID ===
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
'data01'=>data('data-title','evnt_id')
));
//=== TITULO ===
$html_a = h::a(array(
    'href'=>'#modal_edu',
    'class'=>'edu_campo',
    'data01' => heq('data-evnt_id', $id),
    'data02' => heq('data-toggle', "modal"),    
    'data03' => heq('data-nombre_campo', "titulo"),    
    'id'=> "edu_titulo_" . $id,
    'texto'=> $item_titulo
));
echo h::td(array(
    'texto'=> $html_a,
    'data01'=>data('data-title','titulo')
));
//=== DESCRIPCION ===
$html_a = h::a(array(
    'href'=>'#modal_edu',
    'class'=>'edu_campo',
    'data01' => heq('data-evnt_id', $id),
    'data02' => heq('data-toggle', "modal"),    
    'data03' => heq('data-nombre_campo', "descripcion"),    
    'id'=> "edu_descripcion_" . $id,
    'texto'=> $item_descripcion
));
echo h::td(array(
    'texto'=> $html_a,
    'data01'=>data('data-title','descripcion')
));
//=== FECHA ===
$html_a = h::a(array(
    'href'=>'#modal_edu',
    'class'=>'edu_campo',
    'data01' => heq('data-evnt_id', $id),
    'data02' => heq('data-toggle', "modal"),    
    'data03' => heq('data-nombre_campo', "fecha"),    
    'id'=> "edu_fecha_" . $id,
    'texto'=> $item_fecha
));
echo h::td(array(
    'texto'=> $html_a,
    'data01'=>data('data-title','fecha')
));
//=== IS_CANCELADO ===
 echo h::otd(array());
include "boton_on_off_is_cancelado.php";
echo h::ctd();
//=== TIPEVNT_ID ===
$html_a = h::a(array(
    'href'=>'#modal_edu',
    'class'=>'edu_campo',
    'data01' => heq('data-evnt_id', $id),
    'data02' => heq('data-toggle', "modal"),    
    'data03' => heq('data-nombre_campo', "tipevnt_id"),    
    'id'=> "edu_tipevnt_id_" . $id,
    'texto'=> $item_tipevnt_id
));
echo h::td(array(
    'texto'=> $html_a,
    'data01'=>data('data-title','tipevnt_id')
));
//=== BOTONES ACCIONES ===
echo h::otd(array());
include "botones_acciones.php";
echo h::ctd();
//============
echo h::ctr();
