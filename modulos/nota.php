<?php

$tabla_filas="";
$fila_class=" class='table-active'";
if($conexion=="si"){
    $query = "SELECT nota_cod,nota_fecha,nota_total,nota_estado,venta_cod,usuario.usuario_nom FROM notadecredito,usuario WHERE notadecredito.usuario_cod=usuario.usuario_cod ORDER BY nota_cod ASC";
    if ($resultado = mysqli_query($link, $query)){
        $rowcont = mysqli_num_rows($resultado);
        if($rowcont > 0){
            while ($datos=mysqli_fetch_array($resultado,MYSQLI_ASSOC)){
                $nota_cod = $datos['nota_cod'];
                $nota_fecha = $datos['nota_fecha'];
                $nota_total = $datos['nota_total'];
                $nota_estado = $datos['nota_estado'];
                if ($nota_estado==1){
                  $nota_estado='Activo';
                }else{
                  $nota_estado='Inactivo';
                }
                if($fila_class==" class='table-active'"){
                    $fila_class="";
                }else{
                    $fila_class=" class='table-active'";
                }
                $venta_cod = $datos['venta_cod'];
                $usuario_nom = $datos['usuario_nom'];

                if($fila_class==" class='table-active'"){
                    $fila_class="";
                }else{
                    $fila_class=" class='table-active'";
                }
                // continuar desde aquí
                $tabla_filas .= "<tr $fila_class>";
                //$tabla_filas .= "<td>$id</td>";
                $tabla_filas .= "<td>$nota_cod</td>";
                $tabla_filas .= "<td>$nota_fecha</td>"; 
                $tabla_filas .= "<td>$nota_total</td>"; 
                $tabla_filas .= "<td>$nota_estado</td>"; 
                $tabla_filas .= "<td>$venta_cod</td>"; 
                $tabla_filas .= "<td>$usuario_nom</td>";   
                $parametros= "$nota_cod,'$nota_estado'";
                if($nota_estado=="Inactivo"){
                  $est="disabled";
                }else{
                  $est="";
                }
                $tabla_filas .= "<td><a href=\"\" data-bs-toggle=\"modal\" class=\"btn btn-outline-light ".$est."\" data-bs-target=\"#modificar\" onclick=\"editReg(".$parametros.")\"><i class=\"text-warning bi bi-pencil\"></i></a></td>";
                $tabla_filas .= "<td><a href=\"\" onclick=\"window.open('generadorpdf/pdfnota.php?nota=".$nota_cod."')\"><i class=\"text-primary bi bi-printer\"></i></a></td>";
                $tabla_filas .= "<td><a href=\"\" data-bs-toggle=\"modal\" data-bs-target=\"#baja\"onclick=\"delReg(".$nota_cod.")\"><i class=\"text-danger bi bi-trash\" ></i></a></td>";
                $tabla_filas .= "</tr>";
            }
        }
    }
}



?>

<br>
<h3 align="center">Administracion Notas de Credito</h3>
<br>


    <div>
    <form action="lib/lib_nota.php" method="post" enctype="multipart/form-data">
        <button type="submit" name="Anota" id="Anota" class="btn btn-success">Nueva Nota de Credito</button>
    </form>
    </div>
<br>

<h4 align="center">Notas de Credito Realizadas</h4>

<table class="table table-hover" id="registros">
  <thead>
    <tr>
      <th scope="col">Num. de Nota</th>
      <th scope="col">Fecha</th>
      <th scope="col">Total</th>
      <th scope="col">Estado</th>
      <th scope="col">Num. de Venta</th>
      <th scope="col">Usuario</th>
      <th scope="col">Modificar</th>
      <th scope="col">Imprimir</th>
      <th scope="col">Borrar</th>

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
        <h5 class="modal-title">Ingrese Datos para Nota de Credito</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="../libreria/lib_nota.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          
           <div class="row mb-3">
              <label class="col-sm-3 col-form-label" for="nota_fecha">Fecha:</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="nota_fecha" id="nota_fecha" value="<?= $fecha_actual?>" readonly="" >
              </div>
           </div>


           <div class="row mb-3">
              <label class="col-sm-3 col-form-label" for="nota_total">Total:</label>
              <div class="col-sm-9">
                <input type="number" class="form-control" name="nota_total" id="nota_total" step="0.01" placeholder="">
              </div>
           </div>

           <div class="row mb-3">
            <label class="col-sm-3 col-form-label" for="nota_estado">Estado:</label>
            <div class="col-sm-9">
             <select name="nota_estado" id="nota_estado" class="form-control">
               <option>Seleccion estado</option>
               <option value="1">Activo</option>
               <option value="0">Inactivo</option>
             </select>
            </div>
          </div>   

          <div class="row mb-3">
                <label class="col-sm-3 form-label" for="venta_cod">Venta:</label>
                <div class="col-sm-9">
                <select name="venta_cod" id="venta_cod" class="form-control">
                     <option>Seleccione Venta:</option>
                        <?php
                            $query = mysqli_query($link, "SELECT venta_cod FROM venta")
                              or die(mysqli_error($link));
                            while ($valores = mysqli_fetch_array($query)) {
                              echo '<option value="'.$valores[venta_cod].'">'.$valores[venta_cod].'</option>';
                            }
                        ?>
                        
                </select>
              </div>
            </div>
            
            <input type="hidden" name="usuario_cod" id="usuario_cod" value="0">
        
        </div>
          <div class="modal-footer">
            <button type="submit" name="Anota" class="btn btn-success">Guardar</button>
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
      <form action="lib/lib_nota.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="nota_codM" id="nota_codM">
        <div class="modal-body">
            
          <div class="row mb-3">
            <label class="col-sm-4 col-form-label" for="nota_estado">Estado:</label>
            <div class="col-sm-8">
             <select name="nota_estadoM" id="nota_estadoM" class="form-control">
               <option value="1">Activo</option>
               <option value="0">Inactivo</option>
             </select>
            </div>
          </div>   

        </div>
          <div class="modal-footer">
            <button type="submit" name="Enota" id="Enota" class="btn btn-success">Modificar</button>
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
      <form action="lib/lib_nota.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
           Desea eliminar la Nota de Credito? 
          </div>
          <div class="modal-footer">
            <input type="hidden" name="nota_codB" id="nota_codB">
            <button type="submit" name="Bnota" class="btn btn-danger">Eliminar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>


<script>
    function delReg(nota_cod){
        document.getElementById('nota_codB').value = nota_cod;
    }    
     function editReg(nota_cod,nota_estado){
        document.getElementById('nota_codM').value = nota_cod;
        if (nota_estado=="Activo"){
          nota_estado=1;
        }else{
          nota_estado=0;
        };
        document.getElementById('nota_estadoM').value = nota_estado;
    
    }
    
</script>
