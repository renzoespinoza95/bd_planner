<?php
class busq_descripcion2975 {
public static function lista_por_descripcion(
    $descripcion
) {
$query_select = mud_tipevnt::query_select();
$query = <<<EOF
$query_select
WHERE
descripcion LIKE '%$descripcion%'
ORDER BY
tipevnt.tipevnt_id DESC
LIMIT 0,600
EOF;

$res= DB::query($query);
//return $query;
return $res;
}

public static function cantidad_por_descripcion(
    $descripcion
) {
$query = <<<EOF
SELECT 
count(*) as cant FROM 
tipevnt
WHERE
descripcion LIKE '%$descripcion%'
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}

//+++++++++++++++
//+  FIN CLASS  +
//+++++++++++++++
}

