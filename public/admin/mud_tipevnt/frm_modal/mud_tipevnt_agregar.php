<?php
$url_actual = util::url_procesado($app);
$frm_agregar = $apphost . "/mud/agregarTipevnt";
$modal_titulo = "Agregar Tipevnt";
?>
<div id="modal_agregar" class="modal hide fade" tabindex="-1" role="dialog" 
aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h3 id="myModalLabel"><?php echo $modal_titulo ?></h3>
  </div>
  <div class="modal-body">
<?php
boot::uniform();
//boot::img_input();
?>
<div class="row-fluid">

<div class="span12">


<form class="well uniForm" method="post" action="<?php echo $frm_agregar ?>"> 
<?php
//=== URL ===
echo h::txt(array(
    'id'=> 'txt_url_inicio',
    'name'=> 'txt_url_inicio',
    'value'=> $url_actual,
    'class'=> 'span12',
    'type'=> 'hidden'
));

?>
<table class="table">
<thead></thead>    
<tbody>       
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
    'value'=> '',
    'class'=> 'span12 required',
    'type'=> 'text'
));
?>
</td>
</tr>

</tbody>
</table>

</div>
</div>

<!-- -->    
  </div>
<?php
echo h::footer_modal_agregar();
?>
</div>
</form>
<?php
boot::final_chosen();
?>
</script>
<style type="text/css">
.uniForm #errorMsg h3 {
  color: white;
}  

.uniForm input {
  color: black !important;
}
</style>


