<?php
class etiq_visita {

public static function lista_etiq_visita_paginacion(
    $start,
    $end
) {
$query = <<<EOF
SELECT * 
FROM
etiq_visita
ORDER BY
etiq_visita.etvis_id DESC
LIMIT $start, $end
EOF;

$res= DB::query($query);
return $res;
}

public static function lista_etiq_visita_edu(
) {
$query = <<<EOF
SELECT *
FROM
etiq_visita
ORDER BY
etiq_visita.etvis_id DESC
EOF;

$listado = DB::query($query);
$res = array();
__::each($listado, function($item) use (&$res) {
$agregar = array();
 $agregar['etvis_id']=(int)$item['etvis_id'];
 $agregar['nombre']=utf8_encode($item['nombre']);
array_push($res, $agregar);
});
return json_encode($res);

}

public static function lista_etiq_visita(
    $start,
    $end
) {
$query = <<<EOF
SELECT *
FROM
etiq_visita
ORDER BY
etiq_visita.etvis_id DESC
EOF;

$res= DB::query($query);
return $res;
}

public static function lista_etiq_visita_por_etvis_id(
    $etvis_id
) {
$query = <<<EOF
SELECT
    etiq_visita.etvis_id,
    etiq_visita.nombre
FROM
etiq_visita 
WHERE etiq_visita.etvis_id=$etvis_id
ORDER BY
etiq_visita.etvis_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_etiq_visita_por_nombre(
    $nombre
) {
$query = <<<EOF
SELECT
    etiq_visita.etvis_id,
    etiq_visita.nombre
FROM
etiq_visita 
WHERE etiq_visita.nombre LIKE '%$nombre%'
ORDER BY
etiq_visita.etvis_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function detalle_etiq_visita_por_nombre(
    $nombre
) {
$query = <<<EOF
SELECT
    etiq_visita.etvis_id,
    etiq_visita.nombre
FROM
etiq_visita 
WHERE etiq_visita.nombre LIKE '%$nombre%'
ORDER BY
etiq_visita.etvis_id DESC
EOF;

$res= DB::queryFirstRow($query);
return $res;
}
//++++++++++++++++++++++
public static function cant_etiq_visita_por_nombre(
    $nombre
) {
$query = <<<EOF
SELECT
    COUNT(etiq_visita.etvis_id) AS cant    
FROM
etiq_visita 
WHERE etiq_visita.nombre LIKE '%$nombre%'
ORDER BY
etiq_visita.etvis_id DESC
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++
public static function agregar_etiq_visita(
    $nombre
) {
DB::insert('etiq_visita', array(
    'nombre'=>$nombre
));
$res = DB::insertId();
return $res;
}

public static function detalle_etiq_visita(
    $etvis_id
) {
$query = <<<EOF
SELECT *  FROM etiq_visita WHERE etvis_id=$etvis_id
EOF;

$res = DB::queryFirstRow($query);
return $res;
}

public static function editar_etiq_visita(
    $etvis_id,
    $nombre_campo,
    $valor
) {
DB::update('etiq_visita', array(
    $nombre_campo=>$valor
),"etvis_id=%s",$etvis_id);
}

public static function eliminar_etiq_visita(
    $etvis_id
) {
DB::delete('etiq_visita','etvis_id=%s',$etvis_id);
}

public static function cantidad_etiq_visita(
) {
$query = <<<EOF
SELECT count(*) as cant FROM etiq_visita 
EOF;

$res = DB::queryFirstRow($query);
return $res['cant'];
}

public static function cantidad_etiq_visita_por_etvis_id(
    $etvis_id
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
etiq_visita 
WHERE etiq_visita.etvis_id=$etvis_id
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function cantidad_etiq_visita_por_nombre(
    $nombre
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
etiq_visita 
WHERE etiq_visita.nombre LIKE '%$nombre%'
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++

public static function is_is_id(
    $etvis_id,
    $valor
) {
DB::update('etiq_visita', array(
    'is_is_id'=>$valor
),"etvis_id=%s",$etvis_id);
}

//+++++++++++++++
//+  FIN CLASS  +
//+++++++++++++++
}

