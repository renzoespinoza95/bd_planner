<?php
 $id=$visita['visita_id'];
 $h_tr_id="tr_visita_id_".$id;
//=== ATRIBUTOS ===

$dia = str_pad($visita['dia'], 2, '0', STR_PAD_LEFT);
$mes = str_pad($visita['mes'], 2, '0', STR_PAD_LEFT);
$anio = $visita['anio'];

$fecha = DateTime::createFromFormat(
'Ymd',
$anio.
$mes .
$dia);

$fecha_texto = $fecha->format('D');
// var_dump($fecha_texto);
// exit;

$fecha_texto = util::nombre_dia($fecha_texto);


    $item_mes=util::nombre_mes($visita['mes']);
    $item_dia=$fecha_texto . " " . $visita['dia'];
    $item_anio=$visita['anio'];
    $item_cant=$visita['cant'];
    $item_nombre=$visita['nombre'];
//=== VISITA_ID ===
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
'data01'=>data('data-title','visita_id')
));
//=== DIA ===
echo h::td(array(
    'texto'=> $item_dia,
    'data01'=>data('data-title','dia')
));
//=== MES ===
echo h::td(array(
    'texto'=> $item_mes,
    'data01'=>data('data-title','mes')
));
//=== ANIO ===
echo h::td(array(
    'texto'=> $item_anio,
    'data01'=>data('data-title','anio')
));
//=== CANT ===
echo h::td(array(
    'texto'=> $item_cant,
    'data01'=>data('data-title','cant')
));
//=== ETVIS_ID ===
//=== CANT ===
echo h::td(array(
    'texto'=> $item_nombre,
    'data01'=>data('data-title','nombre')
));
echo h::ctd();
//=== BOTONES ACCIONES ===
echo h::otd(array());
include "botones_acciones.php";
echo h::ctd();
//============
echo h::ctr();
