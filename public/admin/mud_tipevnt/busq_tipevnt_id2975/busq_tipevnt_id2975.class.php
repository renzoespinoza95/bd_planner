<?php
class busq_tipevnt_id2975 {
public static function lista_por_tipevnt_id(
    $tipevnt_id
) {
$query_select = mud_tipevnt::query_select();
$query = <<<EOF
$query_select
WHERE
tipevnt_id LIKE '%$tipevnt_id%'
ORDER BY
tipevnt.tipevnt_id DESC
LIMIT 0,600
EOF;

$res= DB::query($query);
//return $query;
return $res;
}

public static function cantidad_por_tipevnt_id(
    $tipevnt_id
) {
$query = <<<EOF
SELECT 
count(*) as cant FROM 
tipevnt
WHERE
tipevnt_id LIKE '%$tipevnt_id%'
EOF;

$res= DB::queryFirstRow($query);
return $res['cant'];
}

//+++++++++++++++
//+  FIN CLASS  +
//+++++++++++++++
}

