<?php
session_start();
include ('../lib/conex.php');

$cant=$_POST['cant'] ?? null;

$usuario_nom=$_SESSION['usuario_nom'];
date_default_timezone_set('America/Argentina/Jujuy');
$fecha_actual=date("d-m-Y");

// CONFIGURACIÓN PREVIA
require('../fpdf/fpdf.php');

$peso="$ ";//simbolo peso
$pdf = new FPDF('P','mm','A4'); // Tamaño a4 (largo aprox)
$pdf->SetMargins(25, 10 , 25);
$pdf->SetAutoPageBreak(true,10); 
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

// CABECERA

$pdf->Ln(15);
$pdf->SetFont('Helvetica','',20);
$pdf->Cell(150,4,"$nombre",3,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Helvetica','',15);
$pdf->Cell(150,4,'Control de inventario',3,1,'C');
$pdf->Ln(3);
$pdf->SetFont('Helvetica','',12);
$pdf->Cell(60,4,"Usuario: $usuario_nom",0,1,'');
$pdf->Cell(60,4,"Fecha: $fecha_actual",0,1,'');
$pdf->Ln(3);

 


// COLUMNAS
$pdf->Ln(1);
$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell(25, 5, 'Fecha', 1,0,'');
$pdf->Cell(18, 5, 'Codigo', 1,0,'');
$pdf->Cell(75, 5, 'Descripcion',1,0,'');
$pdf->Cell(18, 5, 'Cant.',1,0,'');
$pdf->Cell(27, 5, 'Cant. Fisica',1,0,'L');
$pdf->Ln(5);
$pdf->Cell(54,0,'','T');
$pdf->Ln(1);
 

//PRODUCTOS

//consulta datos del detalle de la venta
$fila="";
if($conexion=="si"){
    $query = "SELECT fecha_mod, producto_cod,producto_desc,producto_cant FROM producto,rubro 
              

               ORDER BY RAND() LIMIT $cant;
             ";


    if ($resultado = mysqli_query($link, $query)){
        $rowcont = mysqli_num_rows($resultado);

        if($rowcont > 0){
            while ($datos=mysqli_fetch_array($resultado,MYSQLI_ASSOC)){
                $fecha_mod = $datos['fecha_mod'];
                $producto_cod = $datos['producto_cod'];
                $producto_desc = $datos['producto_desc'];
                $producto_cant = $datos['producto_cant'];
               

                $pdf->SetFont('Helvetica', '', 12);
                $pdf->Cell(25, 5, "$fecha_mod", 1,0,'');
                $pdf->Cell(18, 5, "$producto_cod", 1,0,'');
                $pdf->Cell(75, 5, "$producto_desc",1,0,'');
                $pdf->Cell(18, 5, "$producto_cant",1,0,'L');
                $pdf->Cell(27, 5, '',1,0,'L');
                $pdf->Ln(5);
            }
        }
    }
}

 
// SUMATORIO DE LOS PRODUCTOS Y EL IVA
$pdf->Ln(1);
$pdf->Ln(1);    
   


$pdf->Ln(1);    
   

$pdf->Output("Control de productos.pdf",'i');

?>