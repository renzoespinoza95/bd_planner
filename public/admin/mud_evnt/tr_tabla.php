<?php
 $id=$evnt['evnt_id'];
 $h_tr_id="tr_evnt_id_".$id;
//=== ATRIBUTOS ===
    $item_titulo=util::mostrar_palabra_latina($evnt['titulo']);
    $item_descripcion=util::mostrar_palabra_latina($evnt['descripcion']);
    $item_fecha=util::conv_fecha_normal_hacia_fecha_sello($evnt['fecha']);
    $item_is_cancelado=$evnt['is_cancelado'];
    $item_tipevnt_id=$evnt['tipevnt_id'];
?>
<tr id="<?php echo $h_tr_id ?>">
<?php
$html_checkbox = h::txt(array(
 'type'=>'checkbox',
'name'=>'check_eliminar[]',
'value'=>$id
));

echo h::td(array(
'texto'=> $html_checkbox . $id,
));
?>
<!-- === TITULO === -->
<td><?php echo $item_titulo ?></td>
<!-- === DESCRIPCION === -->
<td><?php echo $item_descripcion ?></td>
<!-- === FECHA === -->
<td><?php echo $item_fecha ?></td>
<?php
//=== IS_CANCELADO ===
 echo h::otd(array());
include "boton_on_off_is_cancelado.php";
echo h::ctd();
?>
<?php
//=== TIPEVNT_ID ===
 echo h::otd(array());
include "boton_on_off_tipevnt_id.php";
echo h::ctd();
?>
<?php
//=== BOTONES ACCIONES ===
echo h::otd(array());
include "botones_acciones.php";
echo h::ctd();
//============
?>
</tr>
