<?php
include ('conex.php');
include ('lib_remito.php');
// alta de venta

if ($conexion=="si"){
    if (isset($_POST['Aventa'])){
        $query="INSERT INTO venta () VALUES ()";
        if(!($result = mysqli_query($link,$query))){
            $mensaje = "Falló la conexión, inténtelo más tarde";
        }else{
            $mensaje = "Registro Satisfactorio";
        }
        $venta_cod = mysqli_insert_id($link);

        mysqli_close($link);
        header("Location: ../?id=remito&m=$mensaje&venta=$venta_cod");
    }
}






// modificacion de venta
if ($conexion=="si"){
    if (isset($_POST['Mventa'])){
        $venta_cod=$_POST['venta_codM'];
        $venta_fecha=$_POST['venta_fechaM'];
        $total=$_POST['totalM'];
        $venta_cliente=$_POST['venta_cliente'];
        $usuario_cod=$_POST['usuario_codM'];
        $descuento=$_POST['descuento'];

      
        //si venta es igual a 0
        if ($total==0){
            $mensaje="ar";
            header("Location: ../?id=remito&venta=$venta_cod&m=$mensaje");
        // cliente es null    
        }elseif ($venta_cliente==NULL) {
             $mensaje="c";
            header("Location: ../?id=remito&venta=$venta_cod&m=$mensaje");

        //si descuento es mayor a venta a pagar
        }elseif ($descuento>$total) { 
            $venta_total=0;
            $nota_resto=$descuento-$total;
            $query="INSERT INTO notadecredito (nota_fecha,nota_total,nota_estado,venta_cod,usuario_cod) VALUES ('$venta_fecha',$nota_resto,1,$venta_cod,$usuario_cod)";
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde7";
            }else{
                $mensaje = "Registro Satisfactorio";
            }
            $nota_cod1 = mysqli_insert_id($link);

            $newDatos="venta_fecha='$venta_fecha',venta_total=$venta_total,venta_cliente='$venta_cliente',usuario_cod=$usuario_cod,descuento=$descuento";
            $query="UPDATE venta SET $newDatos WHERE venta_cod=$venta_cod";
            
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde6";
            }else{
                $mensaje = "Edicion Satisfactoria";
            }
            mysqli_close($link);

            $mensaje="not";
            header("Location: ../?id=venta&nota=$nota_cod1&m=$mensaje");
        }else{
            // cuando se aplica descuento
            if ($descuento>0){
                $venta_total=$total-$descuento;
            }else{
                // cuando es una venta normal
                $venta_total=$total;
            }

            $newDatos="venta_fecha='$venta_fecha',venta_total=$venta_total,venta_cliente='$venta_cliente',usuario_cod=$usuario_cod,descuento=$descuento";
            $query="UPDATE venta SET $newDatos WHERE venta_cod=$venta_cod";
            
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde1";
            }else{
                $mensaje = "Edicion Satisfactoria";
            }
            mysqli_close($link);
            header("Location: ../generadorpdf/pdfventa.php?venta=$venta_cod");
        }
        
    }
}



// baja de venta
if (isset($_POST['Bventa'])){
        $rowcont=$_POST['rowcont'];
        $venta_cod=$_POST['venta_codB'];

            $query="DELETE FROM venta
            WHERE venta.venta_cod=$venta_cod
            ";
            if (!($result = mysqli_query($link,$query))){
             $mensaje="no se pudo eliminar el registro";
            }else{
                $mensaje="el registro se elimino correctamente";
            mysqli_close($link);
            header("Location: ../?id=venta&m=$mensaje");
            } 
    
        
}


?>