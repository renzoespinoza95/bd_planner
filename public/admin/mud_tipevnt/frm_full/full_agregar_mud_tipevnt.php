<?php
$frm_agregar = $apphost . "/mud/agregarTipevnt";
$url_cancelar = util::traducir_url($miURL); 
?>
<div class="row">
<div class="span8">
<?php 
include $path_public . "/admin/mud_tipevnt/botones_superiores.php";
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
// Campo “descripcion”
echo '<label for="txt_descripcion">descripcion</label>';
echo h2::txt(array(
    'id'           => 'txt_descripcion',
    'name'         => 'txt_descripcion',
    'type'         => 'text',
    'value'        => '',
    'class'        => 'span12 required',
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
        <i class="fa fa-save"></i> Guardar</button>
  </div>
</form>
                
</div>
</div>
</div>
    </div>
