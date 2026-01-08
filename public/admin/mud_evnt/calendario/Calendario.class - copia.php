<?php
class Calendario {

public $month;
public $year;

public function __construct($month,$year)
{
	$this->month = $month;
	$this->year = $year;
}

function boton_agregar($data_calendario) {

$res = <<<EOF
<a class="btn btn-success agregar_calendario" $data_calendario
data-toggle="modal" href="#modal_agregar">
<i class="fa fa-plus"></i>
</a>
EOF;

return $res;
}

function agenda_dia($fecha_completa) {

include DEFINITION;
$lista_eventos = mud_evnt::lista_evnt_por_fecha($fecha_completa);
$res = "";

foreach($lista_eventos as $evento) {

$id = $evento['evnt_id'];
$titulo = util::mostrar_palabra_latina($evento['titulo']);
$titulo = util::limite_palabras($titulo, 15);
$url_ver = $apphost . "/mud/editarEvnt/" . $id;
$estado = "";
$is_cancelado = $evento['is_cancelado'];

$fecha_evento = $evento['fecha'];
$fecha_actual = util::fecha_actual();

$miFecha_evento = strtotime($fecha_evento);
$miFecha_actual = strtotime($fecha_actual);

if($miFecha_actual < $miFecha_evento) {
	$estado = "badge-important";	
	if($is_cancelado) {
		$estado = "cancelado";
	}
}

if($miFecha_actual === $miFecha_evento) {
	$estado = "badge-info";	
}

$res.= <<<EOF
<p>
<a class="" rel="facebox"
 href="$url_ver">
<span class="badge $estado">
<i class="fa fa-exclamation-triangle"></i> $titulo</span>
</a>
</p>
EOF;

}


return $res;
}


function render(){

	$month = $this->month;
	$year = $this->year;
	$dia_actual = intval(date("d"));

	/* draw table */
	$calendar = '<table cellpadding="0" cellspacing="0" class="calendar">';

	/* table headings */
	$headings = array('DOM','LUN','MAR','MIE','JUE','VIE','SAB');
	$calendar.= '<tr class="calendar-row"><td class="calendar-day-head">'.implode('</td><td class="calendar-day-head">',$headings).'</td></tr>';

	/* days and weeks vars now ... */
	$running_day = date('w',mktime(0,0,0,$month,1,$year));
	$days_in_month = date('t',mktime(0,0,0,$month,1,$year));
	$days_in_this_week = 1;
	$day_counter = 0;
	$dates_array = array();

	/* row for week one */
	$calendar.= '<tr class="calendar-row">';

	/* print "blank" days until the first of the current week */
	for($x = 0; $x < $running_day; $x++):
		$calendar.= '<td class="calendar-day-np"> </td>';
		$days_in_this_week++;
	endfor;

	/* keep going with days.... */
	for($list_day = 1; $list_day <= $days_in_month; $list_day++):

		if($list_day == $dia_actual) {
			$css_sombrear = "dia_actual";
		} else {
			$css_sombrear = "";
		}	

$data_fecha_completa = util::zeros($list_day,2) . "/" . $month . "/" . $year;
$fecha_guion = util::fechaSlash2fechaMySQL($data_fecha_completa);
$data_calendario = 'data-calendario="' . $data_fecha_completa . '"';

			$calendar.= '<td class="calendar-day ' . $css_sombrear . '">';
			/* add in the day number */
			$calendar.= '<div class="day-number">'.$list_day.'</div>';

			/** QUERY THE DATABASE FOR AN ENTRY FOR THIS DAY !!  IF MATCHES FOUND, PRINT THEM !! **/
			$calendar.= $this->boton_agregar($data_calendario);
			$calendar.= '<p></p>';	


$calendar.= $this->agenda_dia($fecha_guion);

			if($list_day == $dia_actual) {
				
//$calendar.= agenda_dia($list_day);

			} 

			// if($list_day == 18) {
			// 	$calendar.= '<p><a href="">evento1</a> </p>';	
			// 	$calendar.= '<p><a href="">evento2</a> </p>';	
			// 	$calendar.= '<p><a href="">evento2</a> </p>';	
			// 	$calendar.= '<p><a href="">evento2</a> </p>';	
			// 	$calendar.= '<p><a href="">evento2</a> </p>';	
			// 	$calendar.= '<p><a href="">evento2</a> </p>';	
			// 	$calendar.= '<p><a href="">evento2</a> </p>';	
			// 	$calendar.= '<p><a href="">evento2</a> </p>';	
			// 	$calendar.= '<p><a href="">evento2</a> </p>';	

			// }
			
			
		$calendar.= '</td>';
		if($running_day == 6):
			$calendar.= '</tr>';
			if(($day_counter+1) != $days_in_month):
				$calendar.= '<tr class="calendar-row">';
			endif;
			$running_day = -1;
			$days_in_this_week = 0;
		endif;
		$days_in_this_week++; $running_day++; $day_counter++;
	endfor;

	/* finish the rest of the days in the week */
	if($days_in_this_week < 8):
		for($x = 1; $x <= (8 - $days_in_this_week); $x++):
			$calendar.= '<td class="calendar-day-np"> </td>';
		endfor;
	endif;

	/* final row */
	$calendar.= '</tr>';

	/* end the table */
	$calendar.= '</table>';
	
	/* all done, return result */
	return $calendar;
}

//+++++++++++++++
//+  FIN CLASS  +
//+++++++++++++++ 
}	