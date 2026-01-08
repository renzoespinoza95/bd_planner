<?php
$url_actual = util::url_procesado($app);
$frm_agregar = $apphost . "/mud/agregarEvnt";
$modal_titulo = "Agregar Evnt";
?>
<div id="modal_agregar" class="modal hide fade fullscreen" tabindex="-1" role="dialog" 
aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h3 id="myModalLabel"><?php echo $modal_titulo ?></h3>
  </div>
  <div class="modal-body">
<?php
boot::uniform();
?>
<div class="row-fluid">

<div class="span12">


<form class="well uniForm" method="post" action="<?php echo $frm_agregar ?>"> 
<?php
//=== URL ===
echo h2::txt(array(
    'id'    => 'txt_url_inicio',
    'name'  => 'txt_url_inicio',
    'type'  => 'hidden',
    'value' => $url_actual,
    'class' => 'span12',
));
?>
<div class="row-fluid">
    <div class="span12">
<?php
// Campo “Fecha”
echo '<label for="txt_fecha">Fecha</label>';
echo h2::txt(array(
    'id'           => 'txt_fecha',
    'name'         => 'txt_fecha',
    'type'         => 'text',
    'value'        => '01/01/2000',
    'class'        => 'span12 required masked',
    'autocomplete' => 'off',
));

?>
    </div>
</div>


    <div class="form-control">
<?php
// Campo “Tipo”
echo '<label for="txt_tipevnt_id">Tipo</label>';
echo h2::cbo(array(
    'id'                       => 'txt_tipevnt_id',
    'name'                     => 'txt_tipevnt_id',
    'class'                    => 'span8',
    'lista_item_clasico'       => mud_tipevnt::lista_tipevnt_clasico(),
    'item_clasico_id'          => 'tipevnt_id',
    'item_clasico_descripcion' => 'descripcion',
    'palabra_latina'           => 1,
    'item_seleccionado_id'     => null,
));


?>
    </div>



<div class="row-fluid">
    <div class="span12">
<?php
// Campo “Titulo”
echo '<label for="txt_titulo">Titulo</label>';
echo h2::txt(array(
    'id'           => 'txt_titulo',
    'name'         => 'txt_titulo',
    'type'         => 'text',
    'value'        => '',
    'class'        => 'span12 required',
    'autocomplete' => 'off',
));

?>
    </div>
</div>


<div class="row-fluid">
    <div class="span12">
<?php

// Campo “Descripcion”
echo '<label for="txt_descripcion">Descripcion</label>';
echo h2::txt(array(
    'id'           => 'txt_descripcion',
    'name'         => 'txt_descripcion',
    'type'         => 'text',
    'value'        => '',
    'class'        => 'span12',
    'autocomplete' => 'off',
));

?>
    </div>
</div>



<div class="row-fluid">
    <div class="span12">

    </div>
</div>


</div>
</div>

  <div class="modal-footer">
    <button class="btn" data-dismiss="modal" aria-hidden="true">
        <i class="fa fa-mail-reply"></i> Cancelar</button>
    <button class="btn btn-primary">
        <i class="fa fa-save"></i> Guardar</button>
  </div>
</form>