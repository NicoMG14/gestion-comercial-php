<?php
include('../lib/conex.php');
require('../fpdf/fpdf.php');

/* =========================
   DATOS RECIBIDOS
========================= */
$venta_cod   = $_POST['venta_codM'];
$nota_total  = $_POST['nota_totalM'];
$usuario_nom = $_POST['usuario_nomM'];
$nota_fecha  = $_POST['nota_fechaM'];

/* =========================
   DATOS DEL NEGOCIO
========================= */
$nombre     = '';
$cuit       = '';
$telefono   = '';
$direccion  = '';

$query = "SELECT * FROM configuracion LIMIT 1";

$resultado = mysqli_query($link, $query);

if ($resultado && mysqli_num_rows($resultado) > 0) {

    $datos = mysqli_fetch_assoc($resultado);

    $nombre    = $datos['nombre'];
    $cuit      = $datos['cuit'];
    $telefono  = $datos['telefono'];
    $direccion = $datos['direccion'];
}

/* =========================
   CONFIGURACIÓN PDF
========================= */
$peso = "$ ";

$pdf = new FPDF('P', 'mm', array(58, 300));

$pdf->SetMargins(3, 3, 3);
$pdf->SetAutoPageBreak(true, 5);

$pdf->AddPage();

/* =========================
   CABECERA
========================= */
$pdf->SetFont('Helvetica', 'B', 11);
$pdf->Cell(52, 5, utf8_decode($nombre), 0, 1, 'C');

$pdf->SetFont('Helvetica', '', 8);

$pdf->Cell(52, 4, "CUIT: $cuit", 0, 1, 'C');
$pdf->Cell(52, 4, "Tel: $telefono", 0, 1, 'C');
$pdf->MultiCell(52, 4, utf8_decode("Dir: $direccion"), 0, 'C');

$pdf->Ln(2);

$pdf->Cell(52, 0, '', 'T');
$pdf->Ln(3);

/* =========================
   TITULO
========================= */
$pdf->SetFont('Helvetica', 'B', 10);

$pdf->Cell(52, 5, 'NOTA DE CREDITO', 0, 1, 'C');

$pdf->Ln(2);

/* =========================
   DATOS DE LA NOTA
========================= */
$pdf->SetFont('Helvetica', '', 8);

$pdf->Cell(20, 4, 'Fecha:', 0, 0);
$pdf->Cell(32, 4, $nota_fecha, 0, 1);

$pdf->Cell(20, 4, 'Usuario:', 0, 0);
$pdf->Cell(32, 4, utf8_decode($usuario_nom), 0, 1);

$pdf->Cell(20, 4, 'Venta N.:', 0, 0);
$pdf->Cell(32, 4, $venta_cod, 0, 1);

$pdf->Ln(2);

$pdf->Cell(52, 0, '', 'T');
$pdf->Ln(4);

/* =========================
   TOTAL
========================= */
$pdf->SetFont('Helvetica', 'B', 10);

$pdf->Cell(26, 6, 'TOTAL:', 0, 0, 'L');
$pdf->Cell(26, 6, $peso . number_format($nota_total, 2, ',', '.'), 0, 1, 'R');

$pdf->Ln(3);

$pdf->Cell(52, 0, '', 'T');
$pdf->Ln(4);

/* =========================
   PIE
========================= */
$pdf->SetFont('Helvetica', '', 8);

$pdf->Cell(52, 4, utf8_decode('LA NOTA DE CREDITO'), 0, 1, 'C');
$pdf->Cell(52, 4, utf8_decode('NO TIENE VENCIMIENTO'), 0, 1, 'C');

$pdf->Ln(8);

/* =========================
   SALIDA PDF
========================= */
$pdf->Output('I', 'nota_credito.pdf');

//baja del detalle
$query="DELETE FROM detallenota";
if (!($result = mysqli_query($link,$query))){
 $mensaje="no se pudo eliminar el registro";
}else{
 $mensaje="nota generada";
 mysqli_close($link);
} 

?>