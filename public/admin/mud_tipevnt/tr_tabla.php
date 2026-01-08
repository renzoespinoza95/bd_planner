<?php
 $id=$tipevnt['tipevnt_id'];
 $h_tr_id="tr_tipevnt_id_".$id;
//=== ATRIBUTOS ===
    $item_descripcion=util::mostrar_palabra_latina($tipevnt['descripcion']);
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
<!-- === DESCRIPCION === -->
<td><?php echo $item_descripcion ?></td>
<?php
//=== BOTONES ACCIONES ===
echo h::otd(array());
include "botones_acciones.php";
echo h::ctd();
//============
?>
</tr>
