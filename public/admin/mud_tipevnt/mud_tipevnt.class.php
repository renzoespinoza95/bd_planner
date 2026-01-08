<?php
class mud_tipevnt {

public static function lista_tipevnt_paginacion(
    $start,
    $end
) {
$query_select = self::query_select();
$query = <<<EOF
$query_select
ORDER BY
tipevnt.tipevnt_id DESC
LIMIT $start, $end
EOF;

$res= DB::query($query);
return $res;
}

public static function lista_tipevnt_clasico()
{
$query = <<<EOF
SELECT * 
FROM
tipevnt
ORDER BY
tipevnt.tipevnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}

public static function lista_tipevnt_por_tipevnt_id(
   $tipevnt_id
) {
// $campos_imagen = self::campos_imagen();
// $campos_archivo = self::campos_archivo();
// $query_select = self::query_select(
// );
$query_select = self::query_select();
$query = <<<EOF
SELECT
    tipevnt.tipevnt_id,
    tipevnt.descripcion
FROM
tipevnt 
WHERE tipevnt.tipevnt_id=$tipevnt_id
ORDER BY
tipevnt.tipevnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_tipevnt_por_descripcion(
   $descripcion
) {
// $campos_imagen = self::campos_imagen();
// $campos_archivo = self::campos_archivo();
// $query_select = self::query_select(
// );
$query_select = self::query_select();
$query = <<<EOF
SELECT
    tipevnt.tipevnt_id,
    tipevnt.descripcion
FROM
tipevnt 
WHERE tipevnt.descripcion LIKE '%$descripcion%'
ORDER BY
tipevnt.tipevnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++

public static function agregar_tipevnt(
$descripcion
)
{
DB::insert('tipevnt', array(
    'descripcion'=>$descripcion
));
$res = DB::insertId();
return $res;
}

public static function detalle_tipevnt(
    $tipevnt_id
) {
$query = <<<EOF
SELECT *  FROM tipevnt WHERE tipevnt_id=$tipevnt_id
EOF;

$res = DB::queryFirstRow($query);
return $res;
}

public static function editar_tipevnt(
    $tipevnt_id,
    $nombre_campo,
    $valor
) {
DB::update('tipevnt', array(
    $nombre_campo=>$valor
),"tipevnt_id=%s",$tipevnt_id);
}

public static function eliminar_tipevnt(
    $tipevnt_id
) {
DB::delete('tipevnt','tipevnt_id=%s',$tipevnt_id);
}

public static function cantidad_tipevnt(
) {
$query = <<<EOF
SELECT count(*) as cant FROM tipevnt 
EOF;

$res = DB::queryFirstRow($query);
return $res['cant'];
}

public static function cantidad_tipevnt_por_tipevnt_id(
    $tipevnt_id
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
tipevnt 
WHERE tipevnt.tipevnt_id=$tipevnt_id
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++
public static function cantidad_tipevnt_por_descripcion(
    $descripcion
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
tipevnt 
WHERE tipevnt.descripcion LIKE '%$descripcion%'
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++

public static function maximo_tipevnt_por_tipevnt_id(
    $tipevnt_id
) {
$query = <<<EOF
SELECT
MAX(tipevnt_id) as maximo FROM 
tipevnt 
EOF;

$res= DB::queryFirstRow($query);
return $res['maximo'];
}
//++++++++++++++++++++++
public static function maximo_tipevnt_por_descripcion(
    $descripcion
) {
$query = <<<EOF
SELECT
MAX(descripcion) as maximo FROM 
tipevnt 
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
    tipevnt.tipevnt_id,
    tipevnt.descripcion
FROM
tipevnt
EOF;

return $query;

}

public static function excel_tipevnt()
{
$query = <<<EOF
SELECT * 
FROM
tipevnt
ORDER BY
tipevnt.tipevnt_id DESC
EOF;

$res= DB::query($query);
return $res;
}

//+++++++++++++++
//+  FIN CLASS  +
//+++++++++++++++
}

