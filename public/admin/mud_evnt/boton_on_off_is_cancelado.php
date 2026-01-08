<?php
$id = $evnt['evnt_id'];
$h_checked = "";
if ($evnt['is_cancelado']) {
	$h_checked = "checked";
}

echo h::txt(array(
	'class'=>'toggle_on_off',
	'rel'=>$id,
	'type'=>"checkbox",
	'checked'=> $h_checked,
	'data01'=>data('data-toggle', 'toggle'),
	'data02'=>data('data-id', $id),
	'data03'=>data('data-is', 'is_cancelado')
));

