<?php
$url_lista = $apphost . "/admin/listaVisita";

echo h::hn(array(
'tag'=> 'h3',
'texto'=>'Lista de Visita'
));

echo h::op(array());

//--- BTN AGREGAR
$tmp_i = h::i(array(
	'class'=>'fa fa-plus',
	'out_texto'=> 'Agregar'
));


echo h::a(array(
	'href'=>"#modal_agregar",
	'role'=>'button',
	'class'=>'btn btn-success',
	'data01' => data('data-toggle', "modal"),	
	'texto'=> $tmp_i
));


//--- BTN ORDEN
$tmp_i = h::i(array(
	'class'=>'fa fa-refresh icon-white',
	'out_texto'=> 'Orden'
));

echo h::a(array(
	'href'=>"#",	
	'class'=>'btn btn-info',
	'id'=>'btn_actualizar_orden',	
	'texto'=> $tmp_i
));

//--- BTN ELIMINAR
$tmp_i = h::i(array(
	'class'=>'icon-white icon-trash',
	'out_texto'=> 'Eliminar'
));

echo h::a(array(
	'href'=>"#",	
	'class'=>'btn btn-warning',
	'id'=>'btn_eliminar_varios',	
	'texto'=> $tmp_i
));

//--- BTN ACTUALIZAR
$tmp_i = h::i(array(
	'class'=>'fa fa-refresh',
	'out_texto'=> 'Actualizar'
));

echo h::a(array(
	'href'=> $url_lista,	
	'class'=>'btn btn-info',
	'target'=>"_self",
	'id'=>'btn_eliminar_varios',	
	'texto'=> $tmp_i
));

//--- BTN BUSCAR
$tmp_i = h::i(array(
	'class'=>'icon-white icon-search',
	'out_texto'=> 'Buscar'
));

echo h::a(array(
	'href'=> "#modal_buscar",	
	'class'=>'btn btn-info',
	'data01' => data('data-toggle', "modal"),	
	'texto'=> $tmp_i
));

$tmp_i = h::i(array(
	'class'=>'icon-white icon-print',
	'out_texto'=> 'Reportes'
));

echo h::a(array(
	'href'=> "#modal_reportes",	
	'class'=>'btn btn-info',
	'data01' => data('data-toggle', "modal"),	
	'texto'=> $tmp_i
));

echo h::cp();

echo h::odiv(array(
	'id'=> 'tabla_visita'
));

echo h::odiv(array());

include "visita_agregar.php"; 
include "visita_buscar.php";
include "modal_reportes.php";

echo h::cdiv();
echo h::cdiv();

boot::apprise();




