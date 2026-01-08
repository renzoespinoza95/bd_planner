<?php
boot::uniform();
boot::masked();
$frm_editar = $apphost . "/mud/editarTipevnt";

$id = $detalle_tipevnt['tipevnt_id'];

    $descripcion=util::mostrar_palabra_latina($detalle_tipevnt['descripcion']);

?>
<div class="row">
<div class="span8">
<?php 
include $path_public . "/admin/mud_tipevnt/botones_superiores.php";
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
//=== TIPEVNT_ID ===
echo h::txt(array(
'id'=>'txt_tipevnt_id',
'name'=>'txt_tipevnt_id',
'value'=>$id,
'class'=>'span3 required',
'type'=>'hidden'
));
?>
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

