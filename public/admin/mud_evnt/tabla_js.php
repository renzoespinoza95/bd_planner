<script type="text/javascript">
//+++++++++++++++++
//+   ELIMINAR    +
//+++++++++++++++++   

            
$('.link_eliminar_evnt').click(function(e){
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
                          $('#tr_evnt_id_' + evnt_id).fadeOut();                                                       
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
    var evnt_id = "";
	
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
                    evnt_id = parseInt($(this).val());
                    checked.push(evnt_id);
					//agregar remove
                    $('#tr_evnt_id_' + evnt_id).fadeOut().remove();
                });

                $.blockUI(config_blockui);

                $.ajax({
                    type: 'POST',
                    url: '<?php echo $apphost . "/mud/eliminarVariosEvnt" ?>',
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





}); 
// Fin ON/OFF

var taffy_enviar_datos = TAFFY();

$('#btn_actualizar_orden').click(function(){
    //


     $("input[name='txt_numero_orden[]']").each(function() {

        var evnt_id = $(this).data('evnt_id');
        var orden = $(this).val();
    
    //----
    
      

    if(_.isEmpty(orden) || !(_.isFinite(parseFloat(orden)))) {        
        orden = 0;
    } else {
        orden = numeral(orden).value();
    }
    
    
    //---
        
        
        taffy_enviar_datos.insert({"evnt_id": evnt_id, "orden": orden});
        
     });   
     
     var res = taffy_enviar_datos().get();
     //console.log("res", res);
  
  $.blockUI(config_blockui);        
  $.ajax({
    type: 'POST',
    url: '<?php echo $apphost . "/mud/editarOrdenEvnt" ?>',
    dataType: "json",
    data: { info : res },
    success: function(data){
      $.unblockUI();
      mostrar_mensaje_superior("success", "Orden guardado exitosamente");
    }     
    
});

});  

</script>  