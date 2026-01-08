<?php
class proc_excel_mud_evnt {

private $objPHPExcel;
private $ruta_final;
private $nombre_archivo;

public function __construct($objPHPExcel) {
$this->objPHPExcel = $objPHPExcel;
$this->nombre_archivo = "mud_evnt" . time() . ".xls";
$this->ruta_final = VARPATH . "/data/excel/" . $this->nombre_archivo;
}


function crear_archivo() {
include DEFINITION;
$objPHPExcel->getProperties()
->setCreator($nombre_app);
}


function crear_encabezados() {
include DEFINITION;

$celdaA = 'A1';
$celdaB = 'B1';
$celdaC = 'C1';
$celdaD = 'D1';
$celdaE = 'E1';
$celdaF = 'F1';



$ancho_celda = 35;

$valor_celdaA = "evnt_id";
$valor_celdaB = "titulo";
$valor_celdaC = "descripcion";
$valor_celdaD = "fecha";
$valor_celdaE = "is_cancelado";
$valor_celdaF = "tipevnt_id";


$this->objPHPExcel->getActiveSheet()->setCellValue($celdaA, $valor_celdaA);
$this->objPHPExcel->getActiveSheet()->getStyle($celdaA)->getFont()->setBold(true);
$this->objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth($ancho_celda);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaB, $valor_celdaB);
$this->objPHPExcel->getActiveSheet()->getStyle($celdaB)->getFont()->setBold(true);
$this->objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth($ancho_celda);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaC, $valor_celdaC);
$this->objPHPExcel->getActiveSheet()->getStyle($celdaC)->getFont()->setBold(true);
$this->objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth($ancho_celda);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaD, $valor_celdaD);
$this->objPHPExcel->getActiveSheet()->getStyle($celdaD)->getFont()->setBold(true);
$this->objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth($ancho_celda);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaE, $valor_celdaE);
$this->objPHPExcel->getActiveSheet()->getStyle($celdaE)->getFont()->setBold(true);
$this->objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth($ancho_celda);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaF, $valor_celdaF);
$this->objPHPExcel->getActiveSheet()->getStyle($celdaF)->getFont()->setBold(true);
$this->objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth($ancho_celda);


}

function crear_contenido() {
$lista_evnt = mud_evnt::excel_evnt();
$fila = 2;

foreach($lista_evnt as $matriz) {

$celdaA = 'A' . $fila;
$celdaB = 'B' . $fila;
$celdaC = 'C' . $fila;
$celdaD = 'D' . $fila;
$celdaE = 'E' . $fila;
$celdaF = 'F' . $fila;


$evnt_id = $evnt['evnt_id'];
$titulo = $evnt['titulo'];
$descripcion = $evnt['descripcion'];
$fecha = $evnt['fecha'];
$is_cancelado = $evnt['is_cancelado'];
$tipevnt_id = $evnt['tipevnt_id'];


$valor_celdaA = $evnt_id;
$valor_celdaB = $titulo;
$valor_celdaC = $descripcion;
$valor_celdaD = $fecha;
$valor_celdaE = $is_cancelado;
$valor_celdaF = $tipevnt_id;


$this->objPHPExcel->getActiveSheet()->setCellValue($celdaA, $valor_celdaA);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaB, $valor_celdaB);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaC, $valor_celdaC);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaD, $valor_celdaD);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaE, $valor_celdaE);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaF, $valor_celdaF);


$fila++;

}

}


function finalizar_archivo()
{

$this->crear_archivo();
$this->crear_encabezados();
$this->crear_contenido();

$this->objPHPExcel
->getActiveSheet()
->getPageSetup()
->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);

$this->objPHPExcel
->getActiveSheet()
->getPageSetup()
->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

//+++ nombre de la hoja +++
$nombre_hoja = "listado";

$this->objPHPExcel
->getActiveSheet()
->setTitle($nombre_hoja);


//+++ al abrir mostrar primero esta hoja
$this->objPHPExcel->setActiveSheetIndex(0);

//+++ guardar el archivo en XLS
$this->objWriter = PHPExcel_IOFactory::createWriter($this->objPHPExcel, 'Excel5');
$this->objWriter->save(str_replace('.php', '.xls', $this->ruta_final ));

return $this->ruta_final;
}

function descargar_archivo()
{
$this->finalizar_archivo();
//Clear the cache
clearstatcache();

//Check the file path exists or not
if(file_exists($this->ruta_final)) {

//Define header information
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.basename($this->ruta_final).'"');
header('Content-Length: ' . filesize($this->ruta_final));
header('Pragma: public');

//Clear system output buffer
flush();

//Read the size of the file
readfile($this->ruta_final,true);

//Terminate from the script
die();
}
}


//+++++++++++++++
//+ FIN CLASS +
//+++++++++++++++
}

 