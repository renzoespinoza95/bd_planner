<?php
$url_actual = util::url_procesado($app);
boot::uniform();
boot::masked();
boot::mSwitch();
$frm_editar = $apphost . "/mud/editarEvnt";
$frm_inicio = $apphost . "/mud/listaEvnt";

$id = $detalle_evnt['evnt_id'];

    $titulo=util::mostrar_palabra_latina($detalle_evnt['titulo']);
    $descripcion=util::mostrar_palabra_latina($detalle_evnt['descripcion']);
    $fecha=util::fechaMSSQL2fechaSlash($detalle_evnt['fecha']);
    $is_cancelado=$detalle_evnt['is_cancelado'];
    $tipevnt_id=$detalle_evnt['tipevnt_id'];

?>
<div class="row-fluid">

<div class="span12">
<h3>Detalle agenda</h3>


<form class="form uniForm" method="post" action="<?php echo $frm_editar ?>">
<?php

// Campo oculto “url_inicio”
echo h2::txt(array(
    'id'    => 'txt_url_inicio',
    'name'  => 'txt_url_inicio',
    'type'  => 'hidden',
    'value' => $url_actual,
    'class' => 'span12',
));

//=== EVNT_ID ===
echo h2::txt(array(
    'id'    => 'txt_evnt_id',
    'name'  => 'txt_evnt_id',
    'type'  => 'hidden',
    'value' => $id,
    'class' => 'span12 required',
));


?>
<div class="row-fluid">
    <div class="span12">
<?php
//=== TIPEVNT_ID ===
// Label “Categoría”
echo '<label for="cbo_tipevnt_id_editar">Categoría</label>';

// Select “Tipo Evento” (edición)
echo h2::cbo(array(
    'id'                       => 'cbo_tipevnt_id_editar',
    'name'                     => 'cbo_tipevnt_id_editar',
    'class'                    => '',               // sin clase adicional
    'width'                    => '340px',          // ancho personalizado
    'lista_item_clasico'       => mud_tipevnt::lista_tipevnt_clasico(),
    'item_clasico_id'          => 'tipevnt_id',
    'item_clasico_descripcion' => 'descripcion',
    'palabra_latina'           => 1,
    'item_seleccionado_id'     => $tipevnt_id,
));

?>        
    </div>
</div>

<div class="row-fluid">
    <div class="span12">
<?php
//=== TITULO ===
// Campo “Titulo”
echo '<label for="txt_titulo">Titulo</label>';
echo h2::txt(array(
    'id'           => 'txt_titulo',
    'name'         => 'txt_titulo',
    'type'         => 'text',
    'value'        => $titulo,
    'class'        => 'span12 required',
    'autocomplete' => 'off',
));

?>
    </div>
</div>    

<div class="row-fluid">
    <div class="span12">
<?php
//=== DESCRIPCION ===
// Campo “Descripcion”
echo '<label for="txt_descripcion">Descripcion</label>';
echo h2::txt(array(
    'id'           => 'txt_descripcion',
    'name'         => 'txt_descripcion',
    'type'         => 'text',
    'value'        => $descripcion,
    'class'        => 'span12',
    'autocomplete' => 'off',
));

?>
    </div>
</div>   


<div class="row-fluid">
    <div class="span12">
<?php
//=== FECHA ===
// Campo “Fecha”
echo '<label for="txt_fecha">Fecha</label>';
echo h2::txt(array(
    'id'           => 'txt_fecha',
    'name'         => 'txt_fecha',
    'type'         => 'text',
    'value'        => $fecha,
    'class'        => 'span6 masked required',
    'autocomplete' => 'off',
));

?>
    </div>
</div>   




<div class="row-fluid">
    <div class="span12">
<?php
//=== IS_CANCELADO ===
// Campo “Cancelado”
echo '<label for="txt_is_cancelado">Completado</label>';

// Checkbox “is_cancelado”
// echo h2::txt(array(
//     'id'      => 'txt_is_cancelado',
//     'name'    => 'txt_is_cancelado',
//     'type'    => 'checkbox',
//     'value'   => $id,               // antes usabas 'rel' para pasar el id
//     'class'   => 'toSwitch',
//     'checked' => $detalle_evnt['is_cancelado'] ? 'checked' : null,
// ));


?>

 <input 
    type="checkbox" 
    id="txt_is_cancelado" 
    name="txt_is_cancelado"
    class="toSwitch" 
    value="1"
    <?php if (!empty($detalle_evnt['is_cancelado'])) echo 'checked'; ?>
  >
    </div>
</div>   
<div class="row-fluid">
    <div class="span12">

    </div>
</div>   
<div class="form-actions">
             <button type="button" class="btn btn-warning" id="btn_cancelar"><i class="fa fa-mail-reply"></i> Cancelar</button>   
            <button class="btn btn-primary" type="submit">
            <i class="fa fa-save"> </i> Guardar</button>  
<button type="button" class="btn btn-danger link_eliminar_evnt_cal" data-id="<?php echo $id ?>">
                <i class="fa fa-thumbs-o-down"></i> Eliminar</button>
</div>
<script type="text/javascript">
$('#btn_cancelar').click(function(){
   $.facebox.close();
});

//===
$('.link_eliminar_evnt_cal').click(function(e){
  e.preventDefault();
  var evnt_id = $(this).attr('data-id');
  
    // con apprise
    apprise('Desea eliminar el evnt_id:' + evnt_id, 
            {'verify':true}, 
            function(r) {
            // --    
            if(r) {   

                $.blockUI(config_blockui);
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo $apphost . "/mud/eliminarEvnt" ?>',
                        dataType: "html",
                        data: 'evnt_id=' + evnt_id,
                        success: function(data){
                          $.unblockUI();
                          window.location.href = "<?php echo $frm_inicio ?>";                                                       
                        }
                    });
            //--
             }
    //--
    });
  
});  

</script>

</form>
</div>
</div>
