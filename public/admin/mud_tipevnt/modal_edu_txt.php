<script type="text/javascript">
<?php
if($total_registros > 0) {

$lista_tipevnt_edu = mud_tipevnt::lista_tipevnt_edu(
    $paginacion->limit_start, 
    $paginacion->limit_end
);
} else {
    $lista_tipevnt_edu = "";
}
?>	

window.lista_tipevnt_edu = <?php echo $lista_tipevnt_edu ?>;

$(document).ready(function() {
//--- INICIO ---
$('.edu_campo').click(function() {

 var self = $(this);
 var edu_id = self.attr('data-tipevnt_id'); 
 var nombre_campo = self.attr('data-nombre_campo');  

 console.log(edu_id);
 var texto = _.findWhere(window.lista_tipevnt_edu, 
 { tipevnt_id: parseInt(edu_id) });

 console.log(nombre_campo, texto[nombre_campo]);

 $('#txt_edu_tipevnt_tipevnt_id').val(edu_id); 
 $('#txt_edu_tipevnt_texto').val(texto[nombre_campo]);
 $('#txt_edu_tipevnt_campo').val(nombre_campo);

}); 


//---

$('#btn_edu_tipevnt').click(function() {

 // $.blockUI(config_blockui);
 var url_edu = "<?php echo $apphost ?>/mud/eduTipevnt";
 var texto = $('#txt_edu_tipevnt_texto').val(); 
 var edu_id = $('#txt_edu_tipevnt_movf_id').val(); 
 var texto = $('#txt_edu_tipevnt_texto ').val();
 var campo = $('#txt_edu_tipevnt_campo').val();
 var mId = "edu_" + campo + "_" + edu_id;

 $.ajax({
 type: 'POST',
 url: url_edu,
 dataType: "json",
 data: {
 edu_id: edu_id,
 texto: texto,
 campo: campo
 },
 success: function(data) {
 $('#' + mId).html(texto);
 // $.unblockUI();
 mostrar_mensaje_superior("success", "Registros editado exitosamente");
 
 }

 });

}); 


//--- FIN ---
});


 
</script>
<div id="modal_edu" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-header">
 <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
 <h3 id="myModalLabel">Edu mov_fichas</h3>
 </div>
 <div class="modal-body">

<div class="row">

<div class="span5">

<form class="well uniForm">
<?php
//=== USU_ORIGEN ===

echo h::txt(array(
    'id'=> 'txt_edu_tipevnt_tipevnt_id',
    'name'=> 'txt_edu_tipevnt_tipevnt_id',
    'value'=> '',
    'class'=> 'span3',
    'type'=> 'text'
));

echo h::txt(array(
    'id'=> 'txt_edu_tipevnt_campo',
    'name'=> 'txt_edu_tipevnt_campo',
    'value'=> '',
    'class'=> 'span3',
    'type'=> 'text'
));
?>	
 
<input type="text" id="txt_edu_tipevnt_texto" name="txt_edu_tipevnt_texto" value="" /> 

 
</div>
</div>

<!-- --> 
 </div>
 <div class="modal-footer">
 <button class="btn" data-dismiss="modal" aria-hidden="true">
 <i class="fa fa-mail-reply"></i> Cancelar</button>
 <button class="btn btn-primary" data-btn="0" id="btn_edu_mov_fichas" data-dismiss="modal" 
 aria-hidden="true">
 <i class="fa fa-save"></i> Guardar</button>
 </div>
</div>
</form>