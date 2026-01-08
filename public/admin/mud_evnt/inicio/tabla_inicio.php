<?php
boot::block_ui();
boot::jred();
boot::apprise();
boot::perso();
$lista_anios = array();

$item = array(
	'anio'=>'2023',
	'valor'=>'2023'
);

array_push($lista_anios, $item);

$item = array(
	'anio'=>'2024',
	'valor'=>'2024'
);

array_push($lista_anios, $item);


$fecha_actual = date("Y-m-d");
if(isset($mes_id)) {
	$mes_actual = $mes_id;
} else {
	$mes_actual = util::mes($fecha_actual);	
}

$anio_actual = util::anio($fecha_actual);
$url_mes = $apphost . "/mud/listaEvnt/";
?>
<div class="row-fluid">
	<div class="span12">
		<div class="span2">
			<?php
				echo h2::cbo(array(
				    'id'                       => 'cbo_anio',
				    'name'                     => 'cbo_anio',
				    'lista_item_clasico'       => $lista_anios,
				    'item_clasico_id'          => 'anio',
				    'item_clasico_descripcion' => 'valor',
				    'palabra_latina'           => 1,
				    'item_seleccionado_id'     => $anio_actual,
				));
			?>	
		</div>
		<div class="span4">
			<?php
				echo h2::cbo(array(
				    'id'                         => 'cbo_mes_id',
				    'name'                       => 'cbo_mes_id',
				    'lista_item_clasico'         => util::lista_meses(),
				    'item_clasico_id'            => 'id_mes',
				    'palabra_latina'             => 1,
				    'item_clasico_descripcion'   => 'nombre',
				    'item_seleccionado_id'       => $mes_actual,
				));
			?>	
		</div>
		<div class="span4">
				<button id="btn_mes_id" class="btn btn-info">
					<i class="fa fa-chevron-right"></i>
				</button>
		</div>		
	</div>
</div>	
<?php
include VARPATH . "/public/admin/mud_evnt/calendario/Calendario.class.php";
$css_calendario = $varhost . "/public/admin/mud_evnt/calendario/calendar.css";

// Inicializamos mes y año actuales como enteros
$mes  = intval($mes_actual);
$anio = intval($anio_actual);

// Queremos mostrar el mes actual y los 5 meses siguientes (total 6 iteraciones)
for ($i = 0; $i < 6; $i++) {
    // Formatear el mes con dos dígitos
    $mes_formateado = util::zeros($mes, 2);
    // Obtener nombre del mes
    $nombre_mes = util::fecha_nombre_mes("$anio-$mes_formateado-01", 1) . " " . $anio;
    
    // Mostrar encabezado y calendario
    echo "<h3>$nombre_mes</h3><hr/>";
    $cal = new Calendario($mes_formateado, $anio);
    echo $cal->render() . "<hr/>";
    
    // Incrementar mes/año para la siguiente iteración
    if ($mes === 12) {
        $mes = 1;
        $anio++;
    } else {
        $mes++;
    }
}
?>
<link rel="stylesheet" type="text/css" href="<?php echo $css_calendario ?>" />	
<script type="text/javascript">
$('.agregar_calendario').click(function() {
	console.log("click agregar_calendario");
	var mi = $(this);
	var fecha_calendario = mi.attr('data-calendario');
	$('#txt_fecha').val(fecha_calendario);
});
//+++++++++
$("#btn_mes_id").click(function(){

var mes = $('#cbo_mes_id').val();
var url_destino = "<?php echo $url_mes ?>" + mes;


console.log("mes", mes);

$.redirect(url_destino, 
{
  mes_id: mes,   
}, "GET", "_self"); 

 }); 
</script>
<?php
  boot::chosen();  
?>  