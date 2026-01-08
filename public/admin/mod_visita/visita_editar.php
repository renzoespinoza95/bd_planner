<?php
boot::uniform();
$frm_editar = $apphost . "/admin/editarVisita";

$id = $detalle_visita['visita_id'];

    $mes=$detalle_visita['mes'];
    $dia=$detalle_visita['dia'];
    $anio=$detalle_visita['anio'];
    $cant=$detalle_visita['cant'];
    $etvis_id=$detalle_visita['etvis_id'];

?>
<div class="row">

<div class="span4">
    <h3>
        Editar Visita
    </h3>


<form class="form uniForm" method="post" action="<?php echo $frm_editar ?>">
<?php
// Campo oculto “visita_id”
echo h2::txt(array(
    'id'    => 'txt_visita_id',
    'name'  => 'txt_visita_id',
    'type'  => 'hidden',
    'value' => $id,
    'class' => 'span3 required',
));

//=== MES ===
echo '<label for="txt_mes">mes</label>';
echo h2::txt(array(
    'id'    => 'txt_mes',
    'name'  => 'txt_mes',
    'type'  => 'text',
    'value' => $mes,
    'class' => 'span3 required',
));

//=== DIA ===
echo '<label for="txt_dia">dia</label>';
echo h2::txt(array(
    'id'    => 'txt_dia',
    'name'  => 'txt_dia',
    'type'  => 'text',
    'value' => $dia,
    'class' => 'span3 required',
));

//=== ANIO ===
echo '<label for="txt_anio">anio</label>';
echo h2::txt(array(
    'id'    => 'txt_anio',
    'name'  => 'txt_anio',
    'type'  => 'text',
    'value' => $anio,
    'class' => 'span3 required',
));

//=== CANT ===
echo '<label for="txt_cant">cant</label>';
echo h2::txt(array(
    'id'    => 'txt_cant',
    'name'  => 'txt_cant',
    'type'  => 'text',
    'value' => $cant,
    'class' => 'span3 required',
));

//=== ETVIS_ID ===
echo '<label for="txt_etvis_id">etvis_id</label>';
echo h2::txt(array(
    'id'    => 'txt_etvis_id',
    'name'  => 'txt_etvis_id',
    'type'  => 'text',
    'value' => $etvis_id,
    'class' => 'span3 required',
));



echo h::footer_facebox();

?>
</form>

</div>
</div>