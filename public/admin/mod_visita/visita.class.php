<?php
class visita {

public static function lista_visita_paginacion(
    $start,
    $end
) {
$query = <<<EOF
Select
  visita.visita_id,
  visita.mes,
  visita.dia,
  visita.anio,
  visita.cant,
  visita.etvis_id,
  etiq_visita.nombre
From
  visita Inner Join
  etiq_visita On visita.etvis_id = etiq_visita.etvis_id
ORDER BY
visita.visita_id DESC
LIMIT $start, $end
EOF;

$res= DB::query($query);
return $res;
}

public static function lista_visita_edu(
) {
$query = <<<EOF
SELECT *
FROM
visita
ORDER BY
visita.visita_id DESC
EOF;

$listado = DB::query($query);
$res = array();
__::each($listado, function($item) use (&$res) {
$agregar = array();
 $agregar['visita_id']=(int)$item['visita_id'];
 $agregar['mes']=(int)$item['mes'];
 $agregar['dia']=(int)$item['dia'];
 $agregar['anio']=(int)$item['anio'];
 $agregar['cant']=(int)$item['cant'];
 $agregar['etvis_id']=(int)$item['etvis_id'];
array_push($res, $agregar);
});
return json_encode($res);

}

public static function lista_visita(
    $start,
    $end
) {
$query = <<<EOF
SELECT *
FROM
visita
ORDER BY
visita.visita_id DESC
EOF;

$res= DB::query($query);
return $res;
}

public static function lista_visita_por_visita_id(
    $visita_id
) {
$query = <<<EOF
SELECT
    visita.visita_id,
    visita.mes,
    visita.dia,
    visita.anio,
    visita.cant,
    visita.etvis_id
FROM
visita 
WHERE visita.visita_id=$visita_id
ORDER BY
visita.visita_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_visita_por_mes(
    $mes
) {
$query = <<<EOF
SELECT
    visita.visita_id,
    visita.mes,
    visita.dia,
    visita.anio,
    visita.cant,
    visita.etvis_id
FROM
visita 
WHERE visita.mes=$mes
ORDER BY
visita.visita_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_visita_por_dia(
    $dia
) {
$query = <<<EOF
SELECT
    visita.visita_id,
    visita.mes,
    visita.dia,
    visita.anio,
    visita.cant,
    visita.etvis_id
FROM
visita 
WHERE visita.dia=$dia
ORDER BY
visita.visita_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_visita_por_anio(
    $anio
) {
$query = <<<EOF
SELECT
    visita.visita_id,
    visita.mes,
    visita.dia,
    visita.anio,
    visita.cant,
    visita.etvis_id
FROM
visita 
WHERE visita.anio=$anio
ORDER BY
visita.visita_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_visita_por_cant(
    $cant
) {
$query = <<<EOF
SELECT
    visita.visita_id,
    visita.mes,
    visita.dia,
    visita.anio,
    visita.cant,
    visita.etvis_id
FROM
visita 
WHERE visita.cant=$cant
ORDER BY
visita.visita_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function lista_visita_por_etvis_id(
    $etvis_id
) {
$query = <<<EOF
SELECT
    visita.visita_id,
    visita.mes,
    visita.dia,
    visita.anio,
    visita.cant,
    visita.etvis_id
FROM
visita 
WHERE visita.etvis_id=$etvis_id
ORDER BY
visita.visita_id DESC
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++

public static function agregar_visita(
    $mes,
    $dia,
    $anio,
    $cant,
    $etvis_id
) {
DB::insert('visita', array(
    'mes'=>$mes,
    'dia'=>$dia,
    'anio'=>$anio,
    'cant'=>$cant,
    'etvis_id'=>$etvis_id
));
$res = DB::insertId();
return $res;
}
//++++++++++++++++++++++++++++++
public static function visitante(    
    $nombre
) {


$cant_etiq_visita_por_nombre = etiq_visita::cant_etiq_visita_por_nombre($nombre);

if($cant_etiq_visita_por_nombre == "0") {
    $nombre = "NO_DEFINIDO";
}


$detalle_etiq_visita = etiq_visita::detalle_etiq_visita_por_nombre($nombre);
$etvis_id = $detalle_etiq_visita['etvis_id'];

$dia = date("d");
$mes = date("m");
$anio = date("Y");

$cant_visitas = self::cantidad_visita_por_dia_mes_anio(
    $dia, 
    $mes, 
    $anio,
    $etvis_id);

//$cant_visitas = $cant_visitas;

// var_dump($cant_visitas);
// exit;

$cant = 0;
if($cant_visitas == "0") {
    $cant= 1;
    self::agregar_visita(
        $mes, 
        $dia, 
        $anio, 
        $cant,
        $etvis_id);
} else {
    //$cant = $cant_visitas + 1;
    $detalle_visita = self::detalle_visita_por_dia_mes_anio(
        $dia, 
        $mes, 
        $anio,
        $etvis_id
    );
    $visita_id = $detalle_visita['visita_id'];
    $cant = $detalle_visita['cant'];
    $cant = $cant + 1;

    self::editar_visita($visita_id, "cant", $cant);
}


}

public static function detalle_visita(
    $visita_id
) {
$query = <<<EOF
SELECT *  FROM visita WHERE visita_id=$visita_id
EOF;

$res = DB::queryFirstRow($query);
return $res;
}
//+++++++++++++++++++++++++++++++++++++
public static function detalle_visita_por_dia_mes_anio(
    $dia,
    $mes,
    $anio,
    $etvis_id
) {
$query = <<<EOF
SELECT *  FROM visita WHERE 
dia = '$dia'
AND
mes = '$mes'
AND
anio = '$anio'
AND
etvis_id = $etvis_id
EOF;

$res = DB::queryFirstRow($query);
return $res;
}

public static function editar_visita(
    $visita_id,
    $nombre_campo,
    $valor
) {
DB::update('visita', array(
    $nombre_campo=>$valor
),"visita_id=%s",$visita_id);
}

public static function eliminar_visita(
    $visita_id
) {
DB::delete('visita','visita_id=%s',$visita_id);
}

public static function cantidad_visita(
) {
$query = <<<EOF
SELECT count(*) as cant FROM visita 
EOF;

$res = DB::queryFirstRow($query);
return $res['cant'];
}

public static function cantidad_visita_por_visita_id(
    $visita_id
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
visita 
WHERE visita.visita_id=$visita_id
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function cantidad_visita_por_dia_mes_anio(
    $dia,
    $mes,
    $anio,
    $etvis_id
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
visita 
WHERE
visita.dia=$dia
AND
visita.mes=$mes
AND
visita.anio=$anio
AND
visita.etvis_id=$etvis_id
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}
//++++++++++++++++++++++
public static function cantidad_visita_por_dia(
    $dia
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
visita 
WHERE visita.dia=$dia
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function cantidad_visita_por_anio(
    $anio
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
visita 
WHERE visita.anio=$anio
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function cantidad_visita_por_cant(
    $cant
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
visita 
WHERE visita.cant=$cant
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++
public static function cantidad_visita_por_etvis_id(
    $etvis_id
) {
$query = <<<EOF
SELECT
count(*) as cant FROM 
visita 
WHERE visita.etvis_id=$etvis_id
EOF;

$res= DB::query($query);
return $res;
}
//++++++++++++++++++++++

public static function is_ita_id(
    $visita_id,
    $valor
) {
DB::update('visita', array(
    'is_ita_id'=>$valor
),"visita_id=%s",$visita_id);
}

public static function is_is_id(
    $visita_id,
    $valor
) {
DB::update('visita', array(
    'is_is_id'=>$valor
),"visita_id=%s",$visita_id);
}

//+++++++++++++++
//+  FIN CLASS  +
//+++++++++++++++
}

