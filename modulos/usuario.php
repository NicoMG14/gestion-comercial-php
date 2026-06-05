<?php

$m=$_GET['m'] ?? null;
$mensaje="";
if ($m=="si"){
  $mensaje="Encontrado";
  $m="";
  echo "<script> 
         var modal='true';
        </script>";
}
if ($m=="no"){
   $mensaje="¡No posee permiso para realizar esta accion!";
   $m="";
   echo "<script> alert('".$mensaje."'); </script>";
}

$tabla_filas="";
$fila_class=" class='table-active'";
if($conexion=="si"){
    $query = "SELECT * FROM usuario";
    if ($resultado = mysqli_query($link, $query)){
        $rowcont = mysqli_num_rows($resultado);
        if($rowcont > 0){
            while ($datos=mysqli_fetch_array($resultado,MYSQLI_ASSOC)){
                $usuario_cod = $datos['usuario_cod'];
                $usuario_nom = $datos['usuario_nom'];
                $usuario_dni = $datos['usuario_dni'];
                $usuario_telef = $datos['usuario_telef'];
                $usuario_cbu = $datos['usuario_cbu'];
                $usuario_rol = $datos['usuario_rol'];
                $usuario_clave = $datos['usuario_clave'];
                if($fila_class==" class='table-active'"){
                    $fila_class="";
                }else{
                    $fila_class=" class='table-active'";
                }
                // continuar desde aquí
                $tabla_filas .= "<tr $fila_class>";
                //$tabla_filas .= "<td>$id</td>";
                $tabla_filas .= "<td>$usuario_nom</td>"; 
                $tabla_filas .= "<td>$usuario_dni</td>";
                $tabla_filas .= "<td>$usuario_telef</td>";
                $tabla_filas .= "<td>$usuario_cbu</td>";   
                $tabla_filas .= "<td>$usuario_rol</td>";  
                $parametros= "$usuario_cod,'$usuario_nom',$usuario_dni,'$usuario_clave',$usuario_telef,'$usuario_cbu','$usuario_rol'";       
                $tabla_filas .= "<td><a href=\"\" $inh data-bs-toggle=\"modal\" data-bs-target=\"#modificar\" onclick=\"editReg(".$parametros.")\"><i class=\"text-warning bi bi-pencil\"></i></a></td>";
                $tabla_filas .= "<td><a href=\"\" $inh data-bs-toggle=\"modal\" data-bs-target=\"#baja\"onclick=\"delReg(".$usuario_cod.")\" ><i class=\"text-danger bi bi-trash\"></i></a></td>";
                $tabla_filas .= "</tr>";
           }
        }
    }
}
?>

<br>
<h3 align="center">Administracion de Usuarios</h3>
<br>

<div class="">
    <button type="button" class="btn btn-success" data-bs-toggle="modal"  data-bs-target="#alta" <?php echo "$in";?> >Agregar Usuario</button>
</div>

<br>
<h4 align="center">Usuarios</h4>

<table class="table table-hover" id="registros">
  <thead>
    <tr>
      <th scope="col">Nombre</th>
      <th scope="col">DNI</th>
      <th scope="col">Telefono</th>
      <th scope="col">CBU/Alias</th>
      <th scope="col">Rol</th>
      <th scope="col">Modificar</th>
      <th scope="col">Borrar</th>
    </tr>
  </thead>
  <!-- Carga de datos -->
  <tbody>
    <?php
        echo $tabla_filas;
    ?>
  </tbody>
</table>



<!-- modal para nuevo registro -->

<div class="modal fade" id="alta" tabindex="-1" aria-labelledby="modalaltaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ingrese Datos de Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_usuario.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          
           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="usuario_nom">Nombre:</label>
              <div class="col-sm-8">
              <input type="text" class="form-control" name="usuario_nom" id="usuario_nom" placeholder="Ingrese nombre" required>
            </div>
           </div>
            <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="usuario_dni">DNI:</label>
              <div class="col-sm-8">
              <input type="number" class="form-control" name="usuario_dni" id="usuario_dni" placeholder="Ingrese DNI" required>
            </div>
           </div>
           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="usuario_clave">Clave:</label>
              <div class="col-sm-8">
              <input type="password" class="form-control" name="usuario_clave" id="usuario_clave" placeholder="Ingrese clave" required>
            </div>
           </div>
           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="usuario_telef">Telefono:</label>
              <div class="col-sm-8">
              <input type="number" class="form-control" name="usuario_telef" id="usuario_telef" placeholder="Ingrese telefono" required>
            </div>
           </div>
           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="usuario_cbu">CBU/Alias:</label>
              <div class="col-sm-8">
              <input type="text" class="form-control" name="usuario_cbu" id="usuario_cbu" placeholder="Ingrese CBU/Alias" required>
            </div>
           </div>
           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="usuario_rol">Rol:</label>
              <div class="col-sm-8">
                <select name="usuario_rol" id="usuario_rol" class="form-select" aria-label="Default select example" required >
                     <option value="">Seleccione un rol</option>
                     <option value="Administrador">Administrador</option>
                     <option value="Asistente">Asistente</option>
                </select>
              </div>
          </div>

        </div>
          <div class="modal-footer">
            <button type="submit" name="Ausuario" id="Ausuario" class="btn btn-success">Guardar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div> 

<!-- modal para edicion de registro -->

<div class="modal fade" id="modificar" tabindex="-1" aria-labelledby="modalmdificarLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edicion de Datos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_usuario.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="usuario_codE" id="usuario_codE">
        <div class="modal-body">
         
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label" for="usuario_nomE">Nombre:</label>
              <div class="col-sm-9">
              <input type="text" class="form-control" name="usuario_nomE" id="usuario_nomE" placeholder="" >
            </div>
           </div>
           
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label" for="usuario_dniE">DNI:</label>
              <div class="col-sm-9">
              <input type="number" class="form-control" name="usuario_dniE" id="usuario_dniE"laceholder=""  readonly="">
            </div>
           </div>
           <div class="row mb-3">
              <label class="col-sm-3 col-form-label" for="usuario_claveE">Clave:</label>
              <div class="col-sm-9">
              <input type="password" class="form-control" name="usuario_claveE" id="usuario_claveE" placeholder="Ingrese clave" required>
            </div>
           </div>
           
           <div class="row mb-3">
              <label class="col-sm-3 col-form-label" for="usuario_telefE">Telefono:</label>
              <div class="col-sm-9">
              <input type="number" class="form-control" name="usuario_telefE" id="usuario_telefE" placeholder="" >
            </div>
           </div>
           
           <div class="row mb-3">
              <label class="col-sm-3 col-form-label" for="usuario_cbuE">CBU/Alias:</label>
              <div class="col-sm-9">
              <input type="text" class="form-control" name="usuario_cbuE" id="usuario_cbuE" placeholder="" >
            </div>
           </div>
        
        
            <div class="row mb-3">
                  <label class="col-sm-3 col-form-label" for="usuario_rolE">Rol:</label>
                  <div class="col-sm-9">
                    <select name="usuario_rolE" id="usuario_rolE" class="form-select" aria-label="Default select example" required >
                         <option value="">Seleccione un rol</option>
                         <option value="Administrador">Administrador</option>
                         <option value="Asistente">Asistente</option>
                    </select>
                  </div>
            </div>
        </div>  
          <div class="modal-footer">
            <button type="submit" name="Musuario" id="Musuario" class="btn btn-success">Modificar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>

<!-- modal de eliminacion -->

<div class="modal fade" id="baja" tabindex="-1" aria-labelledby="modalbajaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Eliminacion de Datos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_usuario.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
           Desea eliminar el usuario? 
        </div>
          <div class="modal-footer">
            <input type="hidden" name="usuario_codB" id="usuario_codB">
            <button type="submit" name="Busuario" class="btn btn-success">Eliminar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>



<script>
    function editReg(usuario_cod,usuario_nom,usuario_dni,usuario_clave,usuario_telef,usuario_cbu,usuario_rol){
        document.getElementById('usuario_codE').value = usuario_cod;
        document.getElementById('usuario_nomE').value =usuario_nom;
        document.getElementById('usuario_dniE').value =usuario_dni;
        document.getElementById('usuario_claveE').value =usuario_clave;
        document.getElementById('usuario_telefE').value =usuario_telef;
        document.getElementById('usuario_cbuE').value =usuario_cbu;
        document.getElementById('usuario_rolE').value =usuario_rol;
        console.log("ROL:", usuario_rol);
    }

    function delReg(usuario_cod){
        document.getElementById('usuario_codB').value = usuario_cod; 
    }  

</script>
