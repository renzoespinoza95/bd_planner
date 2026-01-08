<?php
$app->post('/busq/busq_descripcion2975',
'p_busq_descripcion2975');
function p_busq_descripcion2975()
{
include DEFINITION;

// var_dump($_POST);
// exit;
$post_enviado=array_map('trim',$_POST);

extract($post_enviado);

$titulo_app ="Lista de tipevnt";
$request = Slim::getInstance()->request();
$todo_get = http_build_query($request->get());
$base_get = $apphost . "/mud/listaTipevnt";

include $path_public . "/admin/mud_tipevnt/busq_descripcion2975/inicio_busq_descripcion2975.php";
}

