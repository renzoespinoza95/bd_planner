<?php
$id = $evnt['evnt_id'];
$url_editar = $apphost . "/mud/editarEvnt/" 
. $id
. "?miURL=" . util::url_vivaldi($base_get, $todo_get);
$url_editar_full = $apphost . "/mud/editarFullEvnt/" 
. $id 
. "?miURL=" . util::url_vivaldi($base_get, $todo_get);
$l_eliminar = "link_eliminar_evnt";
?>
<div class="btn-group">
      <a class="btn btn-primary" href="#">
        <i class="icon-cog icon-white"></i>
      </a>
      <a class="btn btn-primary dropdown-toggle" data-toggle="dropdown" href="#"><span class="caret">
      </span></a>

<ul class="dropdown-menu">

<li>
	<a rel="facebox" 
	href="<?php echo $url_editar ?>">
	<i class="icon-pencil"></i> Editar
	</a>
</li>
        
<li>
	<a href="<?php echo $url_editar_full ?>">
	<i class="icon-pencil"></i> Editar Full
	</a>
</li>

<li>
	<a class ="<?php echo $l_eliminar ?>"
	href="<?php echo $id ?>">
	<i class="icon-trash"></i> Eliminar
	</a>
</li>            

</ul>
</div>