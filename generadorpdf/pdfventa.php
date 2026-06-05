<?php
include('../lib/conex.php');
require('../fpdf/fpdf.php');

$venta_cod = $_GET['venta'];


/* =========================
   DATOS de la factura
========================= */
// consulta datos de la venta
if($conexion=="si"){
    $query = "SELECT venta.venta_cod,venta_fecha,venta_total,venta_cliente,usuario.usuario_nom,descuento FROM venta
        INNER JOIN usuario
        ON venta.usuario_cod=usuario.usuario_cod
        WHERE venta.venta_cod=$venta_cod
    ";
    if ($resultado = mysqli_query($link, $query)){
        $rowcont = mysqli_num_rows($resultado);
        if($rowcont > 0){
            while ($datos=mysqli_fetch_array($resultado,MYSQLI_ASSOC)){

                $venta_cod = $datos['venta_cod'];
                $venta_fecha = $datos['venta_fecha'];
                $venta_total = $datos['venta_total'];
                $venta_cliente = $datos['venta_cliente'];
                $usuario_nom = $datos['usuario_nom'];
                $descuento = $datos['descuento'];
            }
        }
    }
}

$peso = "$ ";

/* =========================
   CONFIGURACIÓN PDF
========================= */
$pdf = new FPDF('P', 'mm', array(58, 200));
$pdf->SetMargins(3, 3, 3);
$pdf->SetAutoPageBreak(true, 5);
$pdf->AddPage();

/* =========================
   DATOS NEGOCIO
========================= */
$query = "SELECT * FROM configuracion LIMIT 1";
$resultado = mysqli_query($link, $query);

$nombre = $cuit = $telefono = $direccion = "";

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $datos = mysqli_fetch_assoc($resultado);

    $nombre    = $datos['nombre'];
    $cuit      = $datos['cuit'];
    $telefono  = $datos['telefono'];
    $direccion = $datos['direccion'];
}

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
$pdf->Cell(52, 5, 'FACTURA', 0, 1, 'C');

$pdf->Ln(2);

/* =========================
   DATOS GENERALES
========================= */
$pdf->SetFont('Helvetica', '', 8);

$pdf->Cell(20, 4, 'Venta N.:', 0, 0);
$pdf->Cell(32, 4, $venta_cod, 0, 1);

$pdf->Cell(20, 4, 'Fecha:', 0, 0);
$pdf->Cell(32, 4, $venta_fecha, 0, 1);

$pdf->Cell(20, 4, 'Cliente:', 0, 0);
$pdf->Cell(32, 4, utf8_decode($venta_cliente), 0, 1);

$pdf->Cell(20, 4, 'Usuario:', 0, 0);
$pdf->Cell(32, 4, utf8_decode($usuario_nom), 0, 1);

$pdf->Ln(3);
$pdf->Cell(52, 0, '', 'T');
$pdf->Ln(4);

/* =========================
   DETALLE DEL PRESUPUESTO
========================= */
$total = 0;

$query = "SELECT producto.producto_desc,cantidad,detalleventa.producto_precio,subtotal FROM detalleventa,producto
        WHERE venta_cod=$venta_cod AND detalleventa.producto_cod=producto.producto_cod";

$resultado = mysqli_query($link, $query);

if ($resultado && mysqli_num_rows($resultado) > 0) {

    while ($row = mysqli_fetch_assoc($resultado)) {

        $pdf->SetFont('Helvetica', '', 8);

        $pdf->Cell(52, 4, utf8_decode($row['producto_desc']), 0, 1);

        $pdf->Cell(20, 4, $row['cantidad'] . " x", 0, 0);
        $pdf->Cell(15, 4, $peso . $row['producto_precio'], 0, 0);
        $pdf->Cell(17, 4, $peso . $row['subtotal'], 0, 1, 'R');

        $total += $row['subtotal'];
    }
}

/* =========================
   TOTAL
========================= */
$pdf->Ln(2);
$pdf->Cell(52, 0, '', 'T');
$pdf->Ln(3);

$pdf->SetFont('Helvetica', 'B', 10);
$pdf->Cell(26, 6, 'TOTAL:', 0, 0);
$pdf->Cell(26, 6, $peso . number_format($venta_total, 2, ',', '.'), 0, 1, 'R');

/* =========================
   PIE
========================= */
$pdf->Ln(4);
$pdf->SetFont('Helvetica', '', 8);
$pdf->Cell(52, 4, utf8_decode('GRACIAS POR SU COMPRA!'), 0, 1, 'C');
$pdf->Cell(52, 4, utf8_decode('DEVOLUCION'), 0, 1, 'C');
$pdf->Cell(52, 4, utf8_decode('HASTA: 24HS.'), 0, 1, 'C');

/* =========================
   BORRAR DETALLE (SOLO ESTE PRESUPUESTO)
========================= */
$query = "DELETE FROM presupuesto";
mysqli_query($link, $query);

mysqli_close($link);

/* =========================
   SALIDA PDF
========================= */
$pdf->Output('I', 'presupuesto.pdf');
?>