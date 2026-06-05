<?php
include ('conex.php');

// listar eventos en full calendar sistema
switch ($_GET['accion']) {
    case 'listar':
        $query="select turno_cod as id,turno_cliente as title, turno_seña, turno_reserva as start, turno_estado as color, venta_cod from turno";
        $datos = mysqli_query($link,$query);
        $resultado = mysqli_fetch_all($datos, MYSQLI_ASSOC);
        echo json_encode($resultado);
        break;
}

// listar eventos en full calendar pagina
switch ($_GET['accion']) {
    case 'listar1':
        $query="select turno_cod as id,'Reservado' as title, turno_reserva as start from turno";
        $datos = mysqli_query($link,$query);
        $resultado = mysqli_fetch_all($datos, MYSQLI_ASSOC);
        echo json_encode($resultado);
        break;
}

// alta de registros
if ($conexion=="si"){
    if (isset($_POST['Alta'])){

        $turno_cliente=$_POST['turno_cliente'];
        $turno_reserva=$_POST['turno_reserva'];
        $turno_seña=$_POST['turno_seña'];
        $turno_hora=$_POST['turno_hora'];
        $turno_estado="red";


        // unimos fecha con la hora seleccionada
        $turno_reserva="$turno_reserva $turno_hora";

        
        // buscamos si hay una fecha similar, si hay mas de una busqueda se la guarda en rowcont
        $query="SELECT * FROM turno where turno_reserva='$turno_reserva'";
        $resultado=mysqli_query($link,$query);
        $rowcont = mysqli_num_rows($resultado);

        // fecha seleccionada menor al dia de hoy
        if ($turno_reserva<$fecha_actual) {
            $mensaje="not";
            header("Location: ../?id=turno&m=$mensaje");
        //validamos que no se cargue reserva similar
        }else if($rowcont>0){
            $mensaje="noh";
            header("Location: ../?id=turno&m=$mensaje");
        }else{
            $campo="turno_cliente,turno_reserva,turno_seña,turno_estado,venta_cod";
            $newDatos="'$turno_cliente','$turno_reserva',$turno_seña,'$turno_estado',0";
            $query="INSERT INTO turno ($campo) VALUES ($newDatos)";
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde";
            }else{
                $mensaje = "Registro Satisfactorio";
            }
            mysqli_close($link);
            header("Location: ../?id=turno&m=$mensaje");
        }
    }
}


// modificacion de registros
if ($conexion=="si"){
    if (isset($_POST['Modificar'])){
        $turno_cod=$_POST['turno_codM'];
        $turno_cliente=$_POST['turno_clienteM'];
	$turno_seña=$_POST['turno_señaM'];
        $turno_estado=$_POST['turno_estadoM'];
        $venta_cod1=$_POST['venta_codM'];

        if ($venta_cod1!=NULL){
            $venta_cod=$venta_cod1;
        }else{
            $venta_cod=0;
        }
               
        // unimos fecha con la hora seleccionada
        $turno_reserva="$turno_reserva $turno_hora";

        //validar venta existente
        $valventa="impago";
        if ($turno_estado=="green"){
            $query="SELECT venta_cod FROM venta where venta_cod=$venta_cod";
            $resultado=mysqli_query($link,$query);
            $datos=mysqli_fetch_assoc($resultado);
            $valventa=$datos['venta_cod'];
        }

        //validar estado
        if ($turno_estado=="red" && $venta_cod!=NULL){
            $mensaje="noe";
            header("Location: ../?id=turno&m=$mensaje");
        }else if($valventa==NULL){
            //valida venta part2
            $mensaje="nov";
            header("Location: ../?id=turno&m=$mensaje");
        //validamos que no se cargue reserva similar
        }else{
            $newDatos="turno_cliente='$turno_cliente',turno_seña=$turno_seña,turno_estado='$turno_estado',venta_cod=$venta_cod";
            $query="UPDATE turno SET $newDatos WHERE turno_cod=$turno_cod";
            if(!($result = mysqli_query($link,$query))){
                $mensaje = "Falló la conexión, inténtelo más tarde";
            }else{
                $mensaje = "Registro Satisfactorio";
            }
            mysqli_close($link);
            header("Location: ../?id=turno&m=$mensaje");
        }
    }
}

// baja de registros
if ($conexion=="si"){
if (isset($_POST['Baja'])){
        $turno_cod=$_POST['turno_codM'];
        $query="DELETE FROM turno WHERE turno_cod=$turno_cod";
         if (!($result = mysqli_query($link,$query))){
            $mensaje="no se pudo eliminar el registro";
         }else{
            $mensaje="el registro se elimino correctamente";
            mysqli_close($link);
            header("Location: ../?id=turno&m=$mensaje");
         } 
}
}

?>