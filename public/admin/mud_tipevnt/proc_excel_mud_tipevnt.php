<?php
class proc_excel_mud_tipevnt {

private $objPHPExcel;
private $ruta_final;
private $nombre_archivo;

public function __construct($objPHPExcel) {
$this->objPHPExcel = $objPHPExcel;
$this->nombre_archivo = "mud_tipevnt" . time() . ".xls";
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



$ancho_celda = 35;

$valor_celdaA = "tipevnt_id";
$valor_celdaB = "descripcion";


$this->objPHPExcel->getActiveSheet()->setCellValue($celdaA, $valor_celdaA);
$this->objPHPExcel->getActiveSheet()->getStyle($celdaA)->getFont()->setBold(true);
$this->objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth($ancho_celda);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaB, $valor_celdaB);
$this->objPHPExcel->getActiveSheet()->getStyle($celdaB)->getFont()->setBold(true);
$this->objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth($ancho_celda);


}

function crear_contenido() {
$lista_tipevnt = mud_tipevnt::excel_tipevnt();
$fila = 2;

foreach($lista_tipevnt as $matriz) {

$celdaA = 'A' . $fila;
$celdaB = 'B' . $fila;


$tipevnt_id = $tipevnt['tipevnt_id'];
$descripcion = $tipevnt['descripcion'];


$valor_celdaA = $tipevnt_id;
$valor_celdaB = $descripcion;


$this->objPHPExcel->getActiveSheet()->setCellValue($celdaA, $valor_celdaA);
$this->objPHPExcel->getActiveSheet()->setCellValue($celdaB, $valor_celdaB);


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

 