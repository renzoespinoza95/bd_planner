<!-- INICIO TEMPLATE EDU_FACULTAD_ID -->
<script type="text/template" class="template_facultad_id">
  <select id="cbo_edu_facultad_id" class="span3 chzn-select" name="cbo_edu_facultad_id">
  <% _.each( lista_edu_facultad, function(item) { %> 
  <option value="<%= item.facultad_id %>">
    <%= item.descripcion %>
  </option>
  <% }); %>
  </select>
</script>
<!-- FIN TEMPLATE -->
<script type="text/javascript">
<?php
/*
if($total_registros > 0) {

$lista = contacto::lista_contacto_edu(
    $paginacion->limit_start, 
    $paginacion->limit_end
);

//$lista_facultad = facultad::lista_facultad_edu_combo();
} else {

//$lista = json_encode(array());    
//$lista_facultad = json_encode(array());   

}
*/
?>



//+++++++++++++++++
//+   ELIMINAR    +
//+++++++++++++++++   

            
$('.link_eliminar_visita').click(function(e){
  e.preventDefault();
  var visita_id = $(this).attr('href');
  
    // con apprise
    apprise('Desea eliminar el visita_id:' + visita_id, 
            {'verify':true}, 
            function(r) {
            // --    
            if(r) {   

                $.blockUI(config_blockui);
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo $apphost . "/admin/eliminarVisita" ?>',
                        dataType: "html",
                        data: 'visita_id=' + visita_id,
                        success: function(data){
                          $.unblockUI();
                          $('#tr_visita_id_' + visita_id).fadeOut();                                                       
                        }
                    });
            //--
             }
    //--
    });
  
});  

$('#btn_eliminar_varios').click(function(e) {
    e.preventDefault();

    var checked = [];
    var visita_id = "";
	
	//---
	
	var cantidad =  $("input[name='check_eliminar[]']:checked").length;
    
    if(cantidad == 0) {
        apprise("No ha seleccionado ningun item.");
        return false;
    }
	
	//---

    apprise('¿Desea eliminar los items seleccionados?', {
            'verify': true
        },
        function(r) {
            // --    
            if (r) {
                //--------------                

                $("input[name='check_eliminar[]']:checked").each(function() {
                    visita_id = parseInt($(this).val());
                    checked.push(visita_id);
					//agregar remove
                    $('#tr_visita_id_' + visita_id).fadeOut().remove();
                });

                $.blockUI(config_blockui);

                $.ajax({
                    type: 'POST',
                    url: '<?php echo $apphost . "/admin/eliminarVariosVisita" ?>',
                    dataType: "json",
                    data: {
                        info: checked
                    },
                    success: function(data) {
                        $.unblockUI();
                        mostrar_mensaje_superior("success", "Registros eliminados exitosamente");
                    }

                });


                //--------------                

            }
        }
    );



});

// INICIO ON/OFF
// Nueva version moderna
$(document).ready( function(){


$(function() {
    $('.toggle_on_off').change(function() {
      //$('#console-event').html('Toggle: ' + $(this).prop('checked'))
      //var activado = $(this).prop('checked');
      var activado = $(this).prop('checked') ? 1 : 0;
      var visita_id = $(this).attr('rel');
      console.log("visita_id", visita_id);
      console.log("activado", activado);      

      $.ajax({
              url: "<?php echo $apphost ?>/admin/isIs_IdVisita",
              dataType: "html",
              data: 'visita_id=' + visita_id + '&valor=' + activado,
              type: "POST"      
            });
      
      })
})


}); 
// Fin ON/OFF

var taffy_enviar_datos = TAFFY();

$('#btn_actualizar_orden').click(function(){
    //


     $("input[name='txt_numero_orden[]']").each(function() {

        var visita_id = $(this).data('visita_id');
        var orden = $(this).val();
    
    //----
    
      

    if(_.isEmpty(orden) || !(_.isFinite(parseFloat(orden)))) {        
        orden = 0;
    } else {
        orden = numeral(orden).value();
    }
    
    
    //---
        
        
        taffy_enviar_datos.insert({"visita_id": visita_id, "orden": orden});
        
     });   
     
     var res = taffy_enviar_datos().get();
     //console.log("res", res);
  
  $.blockUI(config_blockui);        
  $.ajax({
    type: 'POST',
    url: '<?php echo $apphost . "/admin/editarOrdenVisita" ?>',
    dataType: "json",
    data: { info : res },
    success: function(data){
      $.unblockUI();
      mostrar_mensaje_superior("success", "Orden guardado exitosamente");
    }     
    
});

});  

</script>  