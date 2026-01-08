<?php
$miURL = $app->request()->params('miURL'); 

$frm_agregar = $apphost . "/mud/agregarEvnt";
$url_cancelar = util::traducir_url($miURL); 
?>
<div class="row">
<div class="span8">
<?php 
include $path_public . "/admin/mud_evnt/botones_superiores.php";
?> 
<div class="row-fluid">

<div class="span12">


<form class="well uniForm" method="post" action="<?php echo $frm_agregar ?>"> 

<table class="table">
<thead></thead>    
<tbody>
<tr>
<td>    
<?php
//=== TITULO ===
// Campo “titulo”
echo '<label for="txt_titulo">titulo</label>';
echo h2::txt(array(
    'id'           => 'txt_titulo',
    'name'         => 'txt_titulo',
    'type'         => 'text',
    'value'        => '',
    'class'        => 'span3 required',
    'autocomplete' => 'off',
));

?>
</td>
</tr>
<tr>
<td>    
<?php
//=== DESCRIPCION ===
// Campo “descripcion”
echo '<label for="txt_descripcion">descripcion</label>';
echo h2::txt(array(
    'id'    => 'txt_descripcion',
    'name'  => 'txt_descripcion',
    'type'  => 'text',
    'value' => '',
    'class' => 'span3 required',
    // 'autocomplete' => 'off'  // opcional, h2::txt ya añade por defecto autocomplete="off"
));

?>
</td>
</tr>
<tr>
<td>    
<?php
//=== FECHA ===
// Campo “fecha”
echo '<label for="txt_fecha">fecha</label>';
echo h2::txt(array(
    'id'           => 'txt_fecha',
    'name'         => 'txt_fecha',
    'type'         => 'text',
    'value'        => '01/01/2000',
    'class'        => 'span3 required masked',
    'autocomplete' => 'off',
));

?>
</td>
</tr>
<tr>
<td>    
<?php
//=== IS_CANCELADO ===
// Campo “is_cancelado”
echo '<label for="txt_is_cancelado">is_cancelado</label>';
echo h2::txt(array(
    'id'           => 'txt_is_cancelado',
    'name'         => 'txt_is_cancelado',
    'type'         => 'text',
    'value'        => '',
    'class'        => 'span3 required',
    'autocomplete' => 'off',
));

?>
</td>
</tr>
<tr>
<td>    
<?php
//=== TIPEVNT_ID ===
// Campo “tipevnt_id”
echo '<label for="txt_tipevnt_id">tipevnt_id</label>';
echo h2::txt(array(
    'id'           => 'txt_tipevnt_id',
    'name'         => 'txt_tipevnt_id',
    'type'         => 'text',
    'value'        => '',
    'class'        => 'span3 required',
    'autocomplete' => 'off',
));

?>
</td>
</tr>


</tbody>
</table>
  <div class="modal-footer">
        <a href="<?php echo $url_cancelar ?>" class="btn btn-warning" id="btn_cancelar">
        <i class="fa fa-mail-reply"></i> Cancelar</a>  
        <button class="btn btn-primary">
            <i class="fa fa-save"></i> Guardar
        </button>
  </div>
</form>
                
</div>
</div>
</div>
    </div>
