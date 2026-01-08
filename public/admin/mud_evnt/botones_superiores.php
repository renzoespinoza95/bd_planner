<?php
$url_actual         = util::url_actual();
$url_lista          = $apphost . "/mud/listaEvnt";
$url_bs_agregar_full= $apphost . "/mud/agregarFullEvnt?url_actual=" . $url_actual;
?>

<h3><?= htmlspecialchars($titulo_app, ENT_QUOTES, 'UTF-8') ?></h3>

<p>
  <!-- BTN BUSCAR -->
  <a
    href="#modal_buscar"
    class="btn btn-info"
    data-toggle="modal"
  >
    <i class="icon-white icon-search"></i> Buscar
  </a>

  <!-- BTN REPORTES -->
  <a
    href="#modal_reportes"
    class="btn btn-info"
    data-toggle="modal"
  >
    <i class="icon-white icon-print"></i> Reportes
  </a>
</p>

<div id="tabla_evnt">
  <div>
    <?php include "frm_modal/mud_evnt_agregar.php"; ?>
    <?php //include "frm_modal/mud_evnt_buscar.php"; ?>
    <?php //include "frm_modal/modal_reportes.php"; ?>
  </div>
</div>agregar_calendario