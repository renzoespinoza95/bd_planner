<?php
$url_excel = $varhost . "/public/reportes/excel/excel_visita.php";
$url_pdf_web = $apphost . "/admin/reporteWebVisita";
?>
<div id="modal_reportes" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h3 id="myModalLabel">Reportes</h3>
  </div>
  <div class="modal-body">

<div class="row">

<div class="span6">

<table class="table table-striped">
  <thead>
    <th>Descripción</th>
    <th></th>
  </thead>

  <tbody>
    <tr>
      <td>
        excel visita
      </td>
      <td>
        <a href="<?php echo $url_excel ?>" target="_blank" class="btn btn-info">
            <i class="icon-white icon-print"></i> 
        </a> 
      </td>
    </tr>

     <tr>
      <td>
        Listado web visita
      </td>
      <td>
         <a href="<?php echo $url_pdf_web ?>" target="_blank" class="btn btn-info">
            <i class="icon-white icon-print"></i> 
        </a>         
      </td>
    </tr>

  </tbody>

</table>
  
                
</div>
</div>

<!-- -->    
  </div>
  
</div>

<?php
boot::final_chosen();
?>

