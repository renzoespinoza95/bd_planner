<?php
$frm_agregar = $apphost . "/admin/agregarVisita";
$modal_titulo = "Agregar Visita";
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
<div class="row">

<div class="span5">


<form class="well uniForm" method="post" action="<?php echo $frm_agregar ?>"> 
        
<?php
//=== MES ===
echo h::label(array(
    'texto'=>'mes'
));
echo h::txt(array(
    'id'=> 'txt_mes',
    'name'=> 'txt_mes',
    'value'=> '',
    'class'=> 'span3 required',
    'type'=> 'text'
));
//=== DIA ===
echo h::label(array(
    'texto'=>'dia'
));
echo h::txt(array(
    'id'=> 'txt_dia',
    'name'=> 'txt_dia',
    'value'=> '',
    'class'=> 'span3 required',
    'type'=> 'text'
));
//=== ANIO ===
echo h::label(array(
    'texto'=>'anio'
));
echo h::txt(array(
    'id'=> 'txt_anio',
    'name'=> 'txt_anio',
    'value'=> '',
    'class'=> 'span3 required',
    'type'=> 'text'
));
//=== CANT ===
echo h::label(array(
    'texto'=>'cant'
));
echo h::txt(array(
    'id'=> 'txt_cant',
    'name'=> 'txt_cant',
    'value'=> '',
    'class'=> 'span3 required',
    'type'=> 'text'
));
//=== ETVIS_ID ===
echo h::label(array(
    'texto'=>'etvis_id'
));
echo h::txt(array(
    'id'=> 'txt_etvis_id',
    'name'=> 'txt_etvis_id',
    'value'=> '',
    'class'=> 'span3 required',
    'type'=> 'text'
));

?>
                
</div>
</div>

<!-- -->    
  </div>
<?php
echo h::footer_modal_agregar();
?>
</div>
</form>

