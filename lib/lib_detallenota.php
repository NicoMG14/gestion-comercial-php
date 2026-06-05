<?php
include ('conex.php');

// alta de registros
if ($conexion=="si"){

    if (isset($_POST['Adetallenota'])){
        $producto_cod=$_POST['producto_cod'];
        $cantidad=$_POST['cantidad'];
        $query="SELECT producto_precio FROM producto where producto_cod=$producto_cod";
        $resultado=mysqli_query($link,$query);
        $datos=mysqli_fetch_assoc($resultado);
        $producto_precio=$datos['producto_precio'];
        $subtotal=$cantidad*$producto_precio;
        
        
        //aumenta stock
        $query="UPDATE producto SET producto_cant=producto_cant+$cantidad WHERE producto_cod=$producto_cod";
        if(!($result = mysqli_query($link,$query))){
         $mensaje = "Falló la conexión, inténtelo más tarde";
        }else{
         $mensaje = "Edicion Satisfactoria";
        }
        
        $campo="producto_cod,cantidad,subtotal";
        $newDatos="$producto_cod,$cantidad,$subtotal";
        $query="INSERT INTO detallenota ($campo) VALUES ($newDatos)";

        if(!($result = mysqli_query($link,$query))){
            $mensaje = "no";
        }else{
            $mensaje = "Registro Satisfactorio";
        }
        mysqli_close($link);
        header("Location: ../?id=detallenota&m=$mensaje");
    
    }
}

// baja de registros
if (isset($_POST['Bproducto'])){
        $detallenota_cod=$_POST['detallenota_codB'];
        $producto_cod=$_POST['producto_codB'];
        $cantidad=$_POST['cantidadB'];

        //disminuye stock
        $query="UPDATE producto SET producto_cant=producto_cant-$cantidad WHERE producto_cod=$producto_cod";
        if(!($result = mysqli_query($link,$query))){
         $mensaje = "Falló la conexión, inténtelo más tarde";
        }else{
         $mensaje = "Edicion Satisfactoria";
        }
    

        $query="DELETE FROM detallenota WHERE detallenota_cod=$detallenota_cod";
         if (!($result = mysqli_query($link,$query))){
            $mensaje="no se pudo eliminar el registro";
         }else{
            $mensaje="el registro se elimino correctamente";
            mysqli_close($link);
            header("Location: ../?id=detallenota&m=$mensaje");
         } 
}


// baja de nota
if (isset($_POST['Bnota'])){
        $rowcont=$_POST['rowcont'];
        if ($rowcont==0){
             $mensaje="nota descartada";
             header("Location: ../?id=venta&m=$mensaje");
        }else{
            $mensaje="br";
            header("Location: ../?id=detallenota&m=$mensaje");
        }
        
}


?>