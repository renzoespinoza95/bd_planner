<script type="text/javascript">
//+++++++++++++++++
//+   ELIMINAR    +
//+++++++++++++++++   

            
$('.link_eliminar_tipevnt').click(function(e){
  e.preventDefault();
  var tipevnt_id = $(this).attr('href');
  
    // con apprise
    apprise('Desea eliminar el tipevnt_id:' + tipevnt_id, 
            {'verify':true}, 
            function(r) {
            // --    
            if(r) {   

                $.blockUI(config_blockui);
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo $apphost . "/mud/eliminarTipevnt" ?>',
                        dataType: "html",
                        data: 'tipevnt_id=' + tipevnt_id,
                        success: function(data){
                          $.unblockUI();
                          $('#tr_tipevnt_id_' + tipevnt_id).fadeOut();                                                       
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
    var tipevnt_id = "";
	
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
                    tipevnt_id = parseInt($(this).val());
                    checked.push(tipevnt_id);
					//agregar remove
                    $('#tr_tipevnt_id_' + tipevnt_id).fadeOut().remove();
                });

                $.blockUI(config_blockui);

                $.ajax({
                    type: 'POST',
                    url: '<?php echo $apphost . "/mud/eliminarVariosTipevnt" ?>',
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
      var valor = $(this).prop('checked') ? 1 : 0;
      var tipevnt_id = $(this).attr('data-id');
      var campo = $(this).attr('data-is');

      console.log("tipevnt_id", tipevnt_id);
      console.log("campo", campo);   
      console.log("valor", valor);   

	  
      var url_post = "<?php echo $apphost ?>/mud/isTipevnt";	  

      $.ajax({
              url: url_post,
              dataType: "html",
              data: 'tipevnt_id=' + tipevnt_id+ '&campo='+ campo + '&valor=' + valor,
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

        var tipevnt_id = $(this).data('tipevnt_id');
        var orden = $(this).val();
    
    //----
    
      

    if(_.isEmpty(orden) || !(_.isFinite(parseFloat(orden)))) {        
        orden = 0;
    } else {
        orden = numeral(orden).value();
    }
    
    
    //---
        
        
        taffy_enviar_datos.insert({"tipevnt_id": tipevnt_id, "orden": orden});
        
     });   
     
     var res = taffy_enviar_datos().get();
     //console.log("res", res);
  
  $.blockUI(config_blockui);        
  $.ajax({
    type: 'POST',
    url: '<?php echo $apphost . "/mud/editarOrdenTipevnt" ?>',
    dataType: "json",
    data: { info : res },
    success: function(data){
      $.unblockUI();
      mostrar_mensaje_superior("success", "Orden guardado exitosamente");
    }     
    
});

});  

</script>  