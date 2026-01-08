<?php
$modal_titulo = "Buscar Evnt";
$url_buscar = $apphost . "/mud/buscarEvnt";

boot::jred();
?>
<div id="modal_buscar" class="modal hide fade" tabindex="-1" role="dialog" 
aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h3 id="myModalLabel">
<?php echo $modal_titulo ?>      
    </h3>
  </div>
  <div class="modal-body">
<?php
boot::uniform();
?>
<div class="row-fluid">

<div class="span12">

<div class="tabbable" style="margin-bottom: 18px;">
<!-- INICIO ENCABEZADOS -->
       <ul class="nav nav-tabs">
        <li class="active">
          <a href="#tab1" data-toggle="tab">ID</a>
        </li>        
        <li class="dropdown">
          <a class="dropdown-toggle" data-toggle="dropdown" href="#">Filtros <b class="caret"></b></a>
          <ul class="dropdown-menu">
<li><a href="#tab2" data-toggle="tab">titulo</a></li>
<li><a href="#tab3" data-toggle="tab">descripcion</a></li>
<li><a href="#tab4" data-toggle="tab">fecha</a></li>
<li><a href="#tab5" data-toggle="tab">is_cancelado</a></li>
<li><a href="#tab6" data-toggle="tab">tipevnt_id</a></li>

          </ul>
        </li>
      </ul>
<!-- FIN ENCABEZADOS --> 

<!-- INICIO FORMULARIOS -->     
        <div class="tab-content" style="padding-bottom: 9px; border-bottom: 1px solid #ddd;">
<!-- INICIO TAB 1 -->
<div class="tab-pane active" id="tab1" >
<label >buscar por evnt</label>
<form class="well form-inline">
<input type="text" name="cbo_filtro" id="cbo_filtro" value="EVNT_ID" class="span2" readonly="true"  />
<input type="text" name="txt_criterio" id="txt_criterio" value="" class="span2" autocomplete="off" />
<button type="button" id="btn_filtro" class="btn btn-primary btn_filtro" >
  <i class="fa fa-save" ></i> Buscar
</button>
</form>
</div>
<!-- INICIO TAB 2 -->
<div class="tab-pane " id="tab2" >
<label >buscar por evnt</label>
<form class="well form-inline">
<input type="text" name="cbo_filtro" id="cbo_filtro" value="TITULO" class="span2" readonly="true"  />
<input type="text" name="txt_criterio" id="txt_criterio" value="" class="span2" autocomplete="off" />
<button type="button" id="btn_filtro" class="btn btn-primary btn_filtro" >
  <i class="fa fa-save" ></i> Buscar
</button>
</form>
</div>
<!-- INICIO TAB 3 -->
<div class="tab-pane " id="tab3" >
<label >buscar por evnt</label>
<form class="well form-inline">
<input type="text" name="cbo_filtro" id="cbo_filtro" value="DESCRIPCION" class="span2" readonly="true"  />
<input type="text" name="txt_criterio" id="txt_criterio" value="" class="span2" autocomplete="off" />
<button type="button" id="btn_filtro" class="btn btn-primary btn_filtro" >
  <i class="fa fa-save" ></i> Buscar
</button>
</form>
</div>
<!-- INICIO TAB 4 -->
<div class="tab-pane " id="tab4" >
<label >buscar por evnt</label>
<form class="well form-inline">
<input type="text" name="cbo_filtro" id="cbo_filtro" value="FECHA" class="span2" readonly="true"  />
<input type="text" name="txt_criterio" id="txt_criterio" value="" class="span2" autocomplete="off" />
<button type="button" id="btn_filtro" class="btn btn-primary btn_filtro" >
  <i class="fa fa-save" ></i> Buscar
</button>
</form>
</div>
<!-- INICIO TAB 5 -->
<div class="tab-pane " id="tab5" >
<label >buscar por evnt</label>
<form class="well form-inline">
<input type="text" name="cbo_filtro" id="cbo_filtro" value="IS_CANCELADO" class="span2" readonly="true"  />
<input type="text" name="txt_criterio" id="txt_criterio" value="" class="span2" autocomplete="off" />
<button type="button" id="btn_filtro" class="btn btn-primary btn_filtro" >
  <i class="fa fa-save" ></i> Buscar
</button>
</form>
</div>
<!-- INICIO TAB 6 -->
<div class="tab-pane " id="tab6" >
<label >buscar por evnt</label>
<form class="well form-inline">
<input type="text" name="cbo_filtro" id="cbo_filtro" value="TIPEVNT_ID" class="span2" readonly="true"  />
<input type="text" name="txt_criterio" id="txt_criterio" value="" class="span2" autocomplete="off" />
<button type="button" id="btn_filtro" class="btn btn-primary btn_filtro" >
  <i class="fa fa-save" ></i> Buscar
</button>
</form>
</div>


        </div>
      </div>
<!-- FIN FORMULARIOS -->
</form> 


                
</div>
</div>

 <div class="modal-footer">
    <button class="btn btn-info" data-dismiss="modal" aria-hidden="true">
        <i class="fa fa-mail-reply"></i> Cancelar</button>    
  </div>

<!-- -->    
  </div>

</div>
<script type="text/javascript">
$(".btn_filtro").click(function(){

 var url_destino = "<?php echo $url_buscar ?>";
 var miURL = $('#txt_miURL').val();
 
 var formulario = $(this).parents();
 var cbo_filtro = formulario[0][0];
 var txt_criterio = formulario[0][1];
 
 var campo = $(cbo_filtro).val().toLowerCase();
 var valor = $(txt_criterio).val();

 console.log("campo", campo);
 console.log("valor", valor);

  $.redirect(url_destino, 
{
  cbo_filtro: campo, 
  txt_criterio: valor,
  miURL: miURL
}, "GET", "_self"); 

 });    
</script>
