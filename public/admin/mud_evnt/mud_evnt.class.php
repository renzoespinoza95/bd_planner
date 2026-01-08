<?php
class mud_evnt {

public static function lista_evnt_paginacion(
    $start,
    $end
) {
$query_select = self::query_select();
$query = <<<EOF
$query_select
ORDER BY
evnt.evnt_id DESC
LIMIT $start, $end
EOF;

$res= DB::query($query);
return $res;
}

public static function lista_evnt_edu(
) {
$query = <<<EOF
SELECT *
FROM
evnt
ORDER BY
evnt.evnt_id DESC
EOF;

$listado = DB::query($query);
$res = array();
__::each($listado, function($item) use (&$res) {
$agregar = array();
 $agregar['']=(int)$item['evnt_id'];
 $agregar['']=utf8_encode($item['titulo']);
 $agregar['']=utf8_encode($item['descripcion']);
 $agregar['']=utf8_encode($item['fecha']);
 $agregar['']=(int)$item['is_cancelado'];
 $agregar['']=(int)$item['tipevnt_id'];
array_push($res, $agregar);
});
return json_encode($res);

}

public static function lista_evnt_clasico()
{
$query = <<<EOF
SELECT * 
FROM
evnt
ORDER BY
evnt.evnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}

public static function lista_evnt_por_evnt_id(
   $evnt_id
) {
// $campos_imagen = self::campos_imagen();
// $campos_archivo = self::campos_archivo();
// $query_select = self::query_select(
// );
$query_select = self::query_select();
$query = <<<EOF
SELECT
    evnt.evnt_id,
    evnt.titulo,
    evnt.descripcion,
    evnt.fecha,
    evnt.is_cancelado,
    evnt.tipevnt_id
FROM
evnt 
WHERE evnt.evnt_id=$evnt_id
ORDER BY
evnt.evnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_evnt_por_titulo(
   $titulo
) {
// $campos_imagen = self::campos_imagen();
// $campos_archivo = self::campos_archivo();
// $query_select = self::query_select(
// );
$query_select = self::query_select();
$query = <<<EOF
SELECT
    evnt.evnt_id,
    evnt.titulo,
    evnt.descripcion,
    evnt.fecha,
    evnt.is_cancelado,
    evnt.tipevnt_id
FROM
evnt 
WHERE evnt.titulo LIKE '%$titulo%'
ORDER BY
evnt.evnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_evnt_por_descripcion(
   $descripcion
) {
// $campos_imagen = self::campos_imagen();
// $campos_archivo = self::campos_archivo();
// $query_select = self::query_select(
// );
$query_select = self::query_select();
$query = <<<EOF
SELECT
    evnt.evnt_id,
    evnt.titulo,
    evnt.descripcion,
    evnt.fecha,
    evnt.is_cancelado,
    evnt.tipevnt_id
FROM
evnt 
WHERE evnt.descripcion LIKE '%$descripcion%'
ORDER BY
evnt.evnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_evnt_por_fecha(
   $fecha
) {
// $campos_imagen = self::campos_imagen();
// $campos_archivo = self::campos_archivo();
// $query_select = self::query_select(
// );
$query_select = self::query_select();
$query = <<<EOF
SELECT
    evnt.evnt_id,
    evnt.titulo,
    evnt.descripcion,
    evnt.fecha,
    evnt.is_cancelado,
    evnt.tipevnt_id
FROM
evnt 
WHERE evnt.fecha = '$fecha'
ORDER BY
evnt.evnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_evnt_por_is_cancelado(
   $is_cancelado
) {
// $campos_imagen = self::campos_imagen();
// $campos_archivo = self::campos_archivo();
// $query_select = self::query_select(
// );
$query_select = self::query_select();
$query = <<<EOF
SELECT
    evnt.evnt_id,
    evnt.titulo,
    evnt.descripcion,
    evnt.fecha,
    evnt.is_cancelado,
    evnt.tipevnt_id
FROM
evnt 
WHERE evnt.is_cancelado=$is_cancelado
ORDER BY
evnt.evnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_evnt_por_tipevnt_id(
   $tipevnt_id
) {
// $campos_imagen = self::campos_imagen();
// $campos_archivo = self::campos_archivo();
// $query_select = self::query_select(
// );
$query_select = self::query_select();
$query = <<<EOF
SELECT
    evnt.evnt_id,
    evnt.titulo,
    evnt.descripcion,
    evnt.fecha,
    evnt.is_cancelado,
    evnt.tipevnt_id
FROM
evnt 
WHERE evnt.tipevnt_id=$tipevnt_id
ORDER BY
evnt.evnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++

public static function agregar_evnt(
$titulo,
$descripcion,
$fecha,
$is_cancelado,
$tipevnt_id
)
{
DB::insert('evnt', array(
    'titulo'=>$titulo,
    'descripcion'=>$descripcion,
    'fecha'=>$fecha,
    'is_cancelado'=>$is_cancelado,
    'tipevnt_id'=>$tipevnt_id
));
$res = DB::insertId();
return $res;
}

public static function detalle_evnt(
    $evnt_id
) {
$query = <<<EOF
SELECT *  FROM evnt WHERE evnt_id=$evnt_id
EOF;

$res = DB::queryFirstRow($query);
return $res;
}

public static function editar_evnt(
    $evnt_id,
    $nombre_campo,
    $valor
) {
DB::update('evnt', array(
    $nombre_campo=>$valor
),"evnt_id=%s",$evnt_id);
}

public static function eliminar_evnt(
    $evnt_id
) {
DB::delete('evnt','evnt_id=%s',$evnt_id);
}

public static function cantidad_evnt(
) {
$query = <<<EOF
SELECT count(*) as cant FROM evnt 
EOF;

$res = DB::queryFirstRow($query);
return $res['cant'];
}

public static function cantidad_evnt_por_evnt_id(
    $evnt_id
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
evnt 
WHERE evnt.evnt_id=$evnt_id
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++
public static function cantidad_evnt_por_titulo(
    $titulo
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
evnt 
WHERE evnt.titulo LIKE '%$titulo%'
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++
public static function cantidad_evnt_por_descripcion(
    $descripcion
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
evnt 
WHERE evnt.descripcion LIKE '%$descripcion%'
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++
public static function cantidad_evnt_por_fecha(
    $fecha
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
evnt 
WHERE evnt.fecha LIKE '%$fecha%'
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++
public static function cantidad_evnt_por_is_cancelado(
    $is_cancelado
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
evnt 
WHERE evnt.is_cancelado=$is_cancelado
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++
public static function cantidad_evnt_por_tipevnt_id(
    $tipevnt_id
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
evnt 
WHERE evnt.tipevnt_id=$tipevnt_id
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++

public static function maximo_evnt_por_evnt_id(
    $evnt_id
) {
$query = <<<EOF
SELECT
MAX(evnt_id) as maximo FROM 
evnt 
EOF;

$res= DB::queryFirstRow($query);
return $res['maximo'];
}
//++++++++++++++++++++++
public static function maximo_evnt_por_titulo(
    $titulo
) {
$query = <<<EOF
SELECT
MAX(titulo) as maximo FROM 
evnt 
EOF;

$res= DB::queryFirstRow($query);
return $res['maximo'];
}
//++++++++++++++++++++++
public static function maximo_evnt_por_descripcion(
    $descripcion
) {
$query = <<<EOF
SELECT
MAX(descripcion) as maximo FROM 
evnt 
EOF;

$res= DB::queryFirstRow($query);
return $res['maximo'];
}
//++++++++++++++++++++++
public static function maximo_evnt_por_fecha(
    $fecha
) {
$query = <<<EOF
SELECT
MAX(fecha) as maximo FROM 
evnt 
EOF;

$res= DB::queryFirstRow($query);
return $res['maximo'];
}
//++++++++++++++++++++++
public static function maximo_evnt_por_is_cancelado(
    $is_cancelado
) {
$query = <<<EOF
SELECT
MAX(is_cancelado) as maximo FROM 
evnt 
EOF;

$res= DB::queryFirstRow($query);
return $res['maximo'];
}
//++++++++++++++++++++++
public static function maximo_evnt_por_tipevnt_id(
    $tipevnt_id
) {
$query = <<<EOF
SELECT
MAX(tipevnt_id) as maximo FROM 
evnt 
EOF;

$res= DB::queryFirstRow($query);
return $res['maximo'];
}
//++++++++++++++++++++++

public static function query_select(
    $campos_imagen = "",
    $campos_archivo = ""
)
{
if($campos_imagen) {
    $campos_imagen = "," . $campos_imagen;
}
if($campos_archivo) {
    $campos_archivo = "," . $campos_archivo;
}

$query = <<<EOF
SELECT
    evnt.evnt_id,
    evnt.titulo,
    evnt.descripcion,
    evnt.fecha,
    evnt.is_cancelado,
    evnt.tipevnt_id
FROM
evnt
EOF;

return $query;

}

public static function excel_evnt()
{
$query = <<<EOF
SELECT * 
FROM
evnt
ORDER BY
evnt.evnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}

public static function editar_evnt_por_is_cancelado(
    $is_cancelado
) {
DB::update('evnt', array(
    'is_is_cancelado'=>$valor
),"evnt_id=%s",$evnt_id);
}

//+++++++++++++++
//+  FIN CLASS  +
//+++++++++++++++
}

