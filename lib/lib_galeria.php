<?php
include ('conex.php');
if ($conexion=="si"){
    // Registro de nuevas ofertas
    if (isset($_POST['newGaleria'])){
        $galeria_desc=$_POST['galeria_desc'];
        $galeria_foto=$_FILES['galeria_foto']['name'];

       move_uploaded_file($_FILES['galeria_foto']['tmp_name'],"../imagenes/".$_FILES['galeria_foto']['name']);
       if($producto_foto==""){
            $producto_foto="0";
        }   

        //  Dar de Alta a la nueva oferta

        $campo="galeria_foto,galeria_desc";
        $newDatos="'$galeria_foto','$galeria_desc'";

        $query="INSERT INTO galeria ($campo) VALUES ($newDatos)";
        if(!($result = mysqli_query($link,$query))){
            $mensaje = "Falló la conexión, inténtelo más tarde";
        }else{
            $mensaje = "Registro Satisfactorio";
        }

        mysqli_close($link);
        header("Location: ../?id=galeria&m=$mensaje");
    
          
    }

       // busqueda de producto
        if (isset($_POST['ingreso'])){
          $producto=$_POST['producto'];
          $query="SELECT producto_cod,producto_desc FROM producto where producto_cod LIKE '%$producto%' OR producto_desc LIKE '%$producto%'";
          $resultado=mysqli_query($link,$query);
          $datos=mysqli_fetch_assoc($resultado);
          $producto_cod=$datos['producto_cod'];
          if ($producto_cod==""){
              $mensaje="noexist";
              mysqli_close($link);
              header("Location: ../modulos/adminweb.php?m=$mensaje");
          }else{
              $mensaje="encont";
              mysqli_close($link);
              header("Location: ../modulos/adminweb.php?m=$mensaje&pro=$producto");
          }
        }



    // eliminacion de oferta
    if (isset($_POST['Bgaleria'])){
        $galeria_cod=$_POST['galeria_codB'];

        // eliminar imagen
        $query="DELETE FROM galeria WHERE galeria_cod=$galeria_cod";
         if (!($result = mysqli_query($link,$query))){
            $mensaje="no se pudo eliminar el registro";
         }else{
            $mensaje="el registro se elimino correctamente";
            mysqli_close($link);
            header("Location: ../?id=galeria&m=$mensaje");
         } 
    }

}

?>