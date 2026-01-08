<?php
$id = $visita['visita_id'];
$h_checked = "";
if ($visita['etvis_id']) {
	$h_checked = "checked";
}

echo h::txt(array(
	'class'=>'toggle_on_off',
	'rel'=>$id,
	'type'=>"checkbox",
	'checked'=> $h_checked,
	'data01'=>data('data-toggle', 'toggle')
));

