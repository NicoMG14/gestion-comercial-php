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
        $nota_cod=$_POST['nota_codM'];
        $descuento=$_POST['descuento'];

        $nota_total=0;

        $query="SELECT nota_cod,nota_total FROM notadecredito where nota_cod=$nota_cod";
        $resultado=mysqli_query($link,$query);
        $datos=mysqli_fetch_assoc($resultado);
        $nota_total=$datos['nota_total'];
        
        $venta_total=0;
        if ($nota_total==NULL){
            $nota_total=0;
            $nota_resto=0;
        }

        //si venta es igual a 0
        if ($total==0){
            $mensaje="ar";
            header("Location: ../?id=remito&venta=$venta_cod&m=$mensaje");
        }elseif ($venta_cliente==NULL) {
             $mensaje="c";
            header("Location: ../?id=remito&venta=$venta_cod&m=$mensaje");

        //si nota es mayor a venta a pagar
        }elseif ($nota_total>$total) { 
            
            // update de nota cargada
            $query="UPDATE notadecredito SET nota_estado=0 WHERE nota_cod=$nota_cod";
            
            if(!($result = mysqli_query($link,$query))){
             $mensaje = "Falló la conexión, inténtelo más tarde8";
            }else{
             $mensaje = "Edicion Satisfactoria";
            }

            $nota_resto=$nota_total-$total;
            
            $query="INSERT INTO notadecredito (nota_fecha,nota_total,nota_estado,venta_cod,usuario_cod) VALUES ('$venta_fecha',$nota_resto,1,$venta_cod,$usuario_cod)";
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde7";
            }else{
                $mensaje = "Registro Satisfactorio";
            }
            $nota_cod1 = mysqli_insert_id($link);

            $newDatos="venta_fecha='$venta_fecha',venta_total=$venta_total,venta_cliente='$venta_cliente',usuario_cod=$usuario_cod,nota_resto=$nota_total";

            $query="UPDATE venta SET $newDatos WHERE venta_cod=$venta_cod";
            
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde6";
            }else{
                $mensaje = "Edicion Satisfactoria";
            }
            mysqli_close($link);

            $mensaje="not";
            header("Location: ../?id=venta&nota=$nota_cod1&m=$mensaje");

        // si la venta a pagar es igual a la nota
        }else if($total==$nota_total){ 
                $venta_total=0;

            // update de nota cargada
            $query="UPDATE notadecredito SET nota_estado=0 WHERE nota_cod=$nota_cod";
            
            if(!($result = mysqli_query($link,$query))){
             $mensaje = "Falló la conexión, inténtelo más tarde5";
            }else{
             $mensaje = "Edicion Satisfactoria";
            }
            
            $newDatos="venta_fecha='$venta_fecha',venta_total=$venta_total,venta_cliente='$venta_cliente',usuario_cod=$usuario_cod,nota_resto=$nota_total";

            $query="UPDATE venta SET $newDatos WHERE venta_cod=$venta_cod";
            
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde4";
            }else{
                $mensaje = "Edicion Satisfactoria";
            }
            mysqli_close($link);
            header("Location: ../?id=venta&m=$mensaje");
        // nota menor a venta
        }else if($total>$nota_total){
            $venta_total=$total-$nota_total;

            // update de nota cargada
            $query="UPDATE notadecredito SET nota_estado=0 WHERE nota_cod=$nota_cod";
            
            if(!($result = mysqli_query($link,$query))){
             $mensaje = "Falló la conexión, inténtelo más tarde3";
            }else{
             $mensaje = "Edicion Satisfactoria";
            }

            $newDatos="venta_fecha='$venta_fecha',venta_total=$venta_total,venta_cliente='$venta_cliente',usuario_cod=$usuario_cod,nota_resto=$nota_total";
            $query="UPDATE venta SET $newDatos WHERE venta_cod=$venta_cod";
           
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde2";
            }else{
                $mensaje = "Edicion Satisfactoria";
            }
            mysqli_close($link);
            header("Location: ../?id=venta&m=$mensaje");
        // nota null 
        }else{
            $newDatos="venta_fecha='$venta_fecha',venta_total=$venta_total,venta_cliente='$venta_cliente',usuario_cod=$usuario_cod,nota_resto=$nota_total";
            echo $newDatos;
            exit;
            $query="UPDATE venta SET $newDatos WHERE venta_cod=$venta_cod";
            
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde1";
            }else{
                $mensaje = "Edicion Satisfactoria";
            }
            mysqli_close($link);
            header("Location: ../?id=venta&m=$mensaje");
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