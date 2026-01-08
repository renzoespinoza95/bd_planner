<?php
boot::uniform();
boot::masked();
$frm_editar = $apphost . "/mud/editarEvnt";

$id = $detalle_evnt['evnt_id'];

    $titulo=util::mostrar_palabra_latina($detalle_evnt['titulo']);
    $descripcion=util::mostrar_palabra_latina($detalle_evnt['descripcion']);
    $fecha=util::fechaMSSQL2fechaSlash($detalle_evnt['fecha']);
    $is_cancelado=$detalle_evnt['is_cancelado'];
    $tipevnt_id=$detalle_evnt['tipevnt_id'];

?>
<div class="row">
<div class="span8">
<?php 
include $path_public . "/admin/mud_evnt/botones_superiores.php";
?> 

<div class="row-fluid">

<div class="span12">
<form class="form uniForm" method="post" action="<?php echo $frm_editar ?>">
<?php
$miURL = $app->request()->params('miURL');  
?>
<table class="table">
<thead></thead>
<tbody>
<?php
//=== EVNT_ID ===
echo h::txt(array(
'id'=>'txt_evnt_id',
'name'=>'txt_evnt_id',
'value'=>$id,
'class'=>'span3 required',
'type'=>'hidden'
));
?>
<tr>
<td>
<?php
//=== TITULO ===
echo h::label(array(
    'texto'=>'titulo'
));
echo h::txt(array(
    'id'=> 'txt_titulo',
    'name'=> 'txt_titulo',
    'value'=>$titulo,
    'class'=> 'span3 required',
    'type'=> 'text'
));
?>
</td>
</tr>
<tr>
<td>
<?php
//=== DESCRIPCION ===
echo h::label(array(
    'texto'=>'descripcion'
));
echo h::txt(array(
    'id'=> 'txt_descripcion',
    'name'=> 'txt_descripcion',
    'value'=>$descripcion,
    'class'=> 'span3 required',
    'type'=> 'text'
));
?>
</td>
</tr>
<tr>
<td>
<?php
//=== FECHA ===
echo h::label(array(
    'texto'=>'fecha'
));
echo h::txt(array(
    'id'=> 'txt_fecha',
    'name'=> 'txt_fecha',
    'value'=>$fecha,
    'class'=> 'span3 masked required',
    'type'=> 'text'
));
?>
</td>
</tr>
<tr>
<td>
<?php
//=== IS_CANCELADO ===
echo h::label(array(
    'texto'=>'is_cancelado'
));
echo h::txt(array(
    'id'=> 'txt_is_cancelado',
    'name'=> 'txt_is_cancelado',
    'value'=>$is_cancelado,
    'class'=> 'span3 required',
    'type'=> 'text'
));
?>
</td>
</tr>
<tr>
<td>
<?php
//=== TIPEVNT_ID ===
echo h::label(array(
    'texto'=>'tipevnt_id'
));
echo h::txt(array(
    'id'=> 'txt_tipevnt_id',
    'name'=> 'txt_tipevnt_id',
    'value'=>$tipevnt_id,
    'class'=> 'span3 required',
    'type'=> 'text'
));
?>
</td>
</tr>

</tbody>
</table>

<?php
echo h::footer_facebox();
?>
</form>

</div>
</div>

</div>
    </div>

