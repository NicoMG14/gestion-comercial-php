<?php
include ('conex.php');

// alta de registros
if ($conexion=="si"){

    if (isset($_POST['Apresupuesto'])){
        $producto_cod=$_POST['producto_cod'];
        $cantidad=$_POST['cantidad'];
        $query="SELECT producto_precio FROM producto where producto_cod=$producto_cod";
        $resultado=mysqli_query($link,$query);
        $datos=mysqli_fetch_assoc($resultado);
        $producto_precio=$datos['producto_precio'];
        $subtotal=$cantidad*$producto_precio;
        
        $campo="producto_cod,cantidad,subtotal";
        $newDatos="$producto_cod,$cantidad,$subtotal";
        $query="INSERT INTO presupuesto ($campo) VALUES ($newDatos)";

        if(!($result = mysqli_query($link,$query))){
            $mensaje = "no";
        }else{
            $mensaje = "Registro Satisfactorio";
        }
        mysqli_close($link);
        header("Location: ../?id=presupuesto&m=$mensaje");
    
    }
}

// baja de registros
if (isset($_POST['Bproducto'])){
        $presupuesto_cod=$_POST['presupuesto_codB'];
        $producto_cod=$_POST['producto_codB'];
        $cantidad=$_POST['cantidadB'];

        $query="DELETE FROM presupuesto WHERE presupuesto_cod=$presupuesto_cod";
         if (!($result = mysqli_query($link,$query))){
            $mensaje="no se pudo eliminar el registro";
         }else{
            $mensaje="el registro se elimino correctamente";
            mysqli_close($link);
            header("Location: ../?id=presupuesto&m=$mensaje");
         } 
}


// baja de nota
if (isset($_POST['Bpresupuesto'])){
   
        //baja del detalle
        $query="DELETE FROM presupuesto";
        if (!($result = mysqli_query($link,$query))){
         $mensaje="no se pudo eliminar";
         header("Location: ../?id=venta&m=$mensaje");
        }else{
         $mensaje="eliminado";
         mysqli_close($link);
         header("Location: ../?id=venta&m=$mensaje");
        }    
}


?>