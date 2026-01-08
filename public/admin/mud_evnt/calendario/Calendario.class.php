<?php
class Calendario {
    public $month;
    public $year;

    public function __construct($month, $year)
    {
        $this->month = $month;
        $this->year  = $year;
    }

    public function boton_agregar($data_calendario)
    {
        return '<a class="btn btn-success agregar_calendario" ' . $data_calendario . ' data-toggle="modal" href="#modal_agregar">'
             . '<i class="fa fa-plus"></i>'
             . '</a>';
    }
/*
    public function agenda_dia($fecha_completa)
    {
        include DEFINITION;
        $lista_eventos = mud_evnt::lista_evnt_por_fecha($fecha_completa);
        $res = '';

        foreach ($lista_eventos as $evento) {
            $id             = $evento['evnt_id'];
            $titulo         = util::mostrar_palabra_latina($evento['titulo']);
            $titulo         = util::limite_palabras($titulo, 15);
            $url_ver        = $apphost . "/mud/editarEvnt/" . $id;
            $is_cancelado   = $evento['is_cancelado'];
            $fecha_evento   = $evento['fecha'];
            $fecha_actual   = util::fecha_actual();
            $miFecha_evento = strtotime($fecha_evento);
            $miFecha_actual = strtotime($fecha_actual);
            $estado = '';

            if ($miFecha_actual < $miFecha_evento) {
                $estado = 'badge-important';
                if ($is_cancelado) {
                    $estado = 'cancelado';
                }
            } elseif ($miFecha_actual == $miFecha_evento) {
                $estado = 'badge-info';
            }

            $res .= '<p>'
                  . '<a rel="facebox" href="' . $url_ver . '">'  
                  . '<span class="badge ' . $estado . '">'  
                  . '<i class="fa fa-exclamation-triangle"></i> ' . $titulo
                  . '</span>'
                  . '</a>'
                  . '</p>';
        }

        return $res;
    }
*/

    public function agenda_dia($fecha_completa)
    {
        include DEFINITION;
        $lista_eventos = mud_evnt::lista_evnt_por_fecha($fecha_completa);
        $res = '';

        foreach ($lista_eventos as $evento) {
            $id           = $evento['evnt_id'];
            $titulo       = util::limite_palabras(
                               util::mostrar_palabra_latina($evento['titulo']),
                               15
                           );
            $url_ver      = $apphost . "/mud/editarEvnt/" . $id;
            $is_cancelado = (int)$evento['is_cancelado'] === 1;

            // Día de hoy vs fecha del evento
            $fecha_evento = strtotime($evento['fecha']);
            $hoy          = strtotime(util::fecha_actual());

            /* ───── Etiqueta de estado ───── */
            if ($is_cancelado) {
                $estado = 'cancelado';                 // clase CSS
            } elseif ($hoy < $fecha_evento) {
                $estado = 'badge-important';           // pendiente / futuro
            } elseif ($hoy == $fecha_evento) {
                $estado = 'badge-info';                // hoy
            } else {
                $estado = '';                          // pasado
            }

            /* ───── Subrayado cuando está cancelado ───── */
            //$style_subrayado = $is_cancelado ? ' style="text-decoration:underline;"' : '';
            $style_subrayado = "";

            $res .= '<p>'
                  . '<a rel="facebox" href="' . $url_ver . '">'
                  . '<span class="badge ' . $estado . '"' . $style_subrayado . '>'
                  . '<i class="fa fa-exclamation-triangle"></i> ' . $titulo
                  . '</span>'
                  . '</a>'
                  . '</p>';
        }

        return $res;
    }
    
    public function render()
    {
        $month         = $this->month;
        $year          = $this->year;
        // Datos del día actual
        $dia_hoy       = intval(date('d'));
        $mes_hoy       = intval(date('m'));
        $anio_hoy      = intval(date('Y'));

        $calendar      = '<table cellpadding="0" cellspacing="0" class="calendar">';
        $headings      = ['DOM','LUN','MAR','MIE','JUE','VIE','SAB'];
        $calendar     .= '<tr class="calendar-row"><td class="calendar-day-head">'
                       . implode('</td><td class="calendar-day-head">', $headings)
                       . '</td></tr>';

        $running_day   = date('w', mktime(0, 0, 0, $month, 1, $year));
        $days_in_month = date('t', mktime(0, 0, 0, $month, 1, $year));
        $days_in_week  = 1;
        $day_counter   = 0;

        $calendar     .= '<tr class="calendar-row">';
        // Celdas en blanco al inicio
        for ($x = 0; $x < $running_day; $x++) {
            $calendar .= '<td class="calendar-day-np"></td>';
            $days_in_week++;
        }

        for ($list_day = 1; $list_day <= $days_in_month; $list_day++) {
            // Detectar fin de semana
            $es_fin_semana = ($running_day == 0 || $running_day == 6);
            $clase_fin_semana = $es_fin_semana ? ' weekend' : '';

            // Detectar día actual
            $es_dia_actual = ($list_day == $dia_hoy && $month == $mes_hoy && $year == $anio_hoy);
            $clase_actual = $es_dia_actual ? ' dia_actual' : '';

            $data_fecha_completa = util::zeros($list_day, 2) . '/' . $month . '/' . $year;
            $fecha_guion         = util::fechaSlash2fechaMySQL($data_fecha_completa);
            $data_cal            = 'data-calendario="' . $data_fecha_completa . '"';

            $calendar .= '<td class="calendar-day' . $clase_fin_semana . $clase_actual . '">'
                      . '<div class="day-number">' . $list_day . '</div>'
                      . $this->boton_agregar($data_cal)
                      . '<p></p>'
                      . $this->agenda_dia($fecha_guion)
                      . '</td>';

            // Cierre de fila semanal
            if ($running_day == 6) {
                $calendar .= '</tr>';
                if (($day_counter + 1) != $days_in_month) {
                    $calendar .= '<tr class="calendar-row">';
                }
                $running_day  = -1;
                $days_in_week = 0;
            }

            $days_in_week++;
            $running_day++;
            $day_counter++;
        }

        // Celdas en blanco al final
        if ($days_in_week < 8) {
            for ($x = $days_in_week; $x <= 7; $x++) {
                $calendar .= '<td class="calendar-day-np"></td>';
            }
        }

        $calendar .= '</tr>';
        $calendar .= '</table>';
        return $calendar;
    }
}
