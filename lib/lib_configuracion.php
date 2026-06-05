<?php
include ('conex.php');

// modificacion de registros
if ($conexion=="si"){
    if (isset($_POST['Mconf'])){
        $codigo=$_POST['codigo'];
        $nombre=$_POST['nombre'];
        $direccion=$_POST['direccion'];
        $telefono=$_POST['telefono'];
        $cuit=$_POST['cuit'];

        $newDatos="nombre='$nombre',direccion='$direccion',telefono=$telefono,cuit='$cuit'";
        
        $query="UPDATE configuracion SET $newDatos WHERE codigo=$codigo";
        
        if(!($result = mysqli_query($link,$query))){
            $mensaje = "Falló la conexión, inténtelo más tarde";
        }else{
            $mensaje = "Edicion Satisfactoria";
        }
        mysqli_close($link);
        header("Location: ../?id=configuracion&m=$mensaje");
    }
}

?>