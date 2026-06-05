<?php


$tabla_filas="";
$fila_class=" class='table-active'";
if($conexion=="si"){
    $query = "SELECT * FROM rubro";
    if ($resultado = mysqli_query($link, $query)){
        $rowcont = mysqli_num_rows($resultado);
        if($rowcont > 0){
            while ($datos=mysqli_fetch_array($resultado,MYSQLI_ASSOC)){
                $rubro_cod = $datos['rubro_cod'];
                $rubro_desc = $datos['rubro_desc'];
                if($fila_class==" class='table-active'"){
                    $fila_class="";
                }else{
                    $fila_class=" class='table-active'";
                }
                // continuar desde aquí
                $tabla_filas .= "<tr $fila_class>";
                //$tabla_filas .= "<td>$id</td>";
                $tabla_filas .= "<td>$rubro_desc</td>";            
                $parametros= "$rubro_cod,'$rubro_desc'";     
                $tabla_filas .= "<td><a href=\"\" $inh data-bs-toggle=\"modal\" data-bs-target=\"#modificar\" onclick=\"editReg(".$parametros.")\"><i class=\"text-warning bi bi-pencil\"></i></a></td>";
                $tabla_filas .= "<td><a href=\"\" $inh data-bs-toggle=\"modal\" data-bs-target=\"#baja\"onclick=\"delReg(".$rubro_cod.")\"><i class=\"text-danger bi bi-trash\" ></i></a></td>";
                $tabla_filas .= "</tr>";
            }
        }
    }
}



?>


<br>
<h3 align="center">Administracion de Productos</h3>
<br>


<div class="btn-group" role="group" aria-label="Basic example">
  <button type="button" class="btn btn-outline-primary" onclick="location.href='?id=producto'">Productos</button>
  <button type="button" class="btn btn-outline-primary" onclick="location.href='?id=proveedor'">Proveedor</button>
  <button type="button" class="btn btn-outline-primary" onclick="location.href='?id=rubro'">Rubros</button>
</div>

<br/><br/>

<div class="">
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#alta" <?php echo "$in";?> >Agregar Rubro</button>
</div>

<br>
<h4 align="center">Rubros</h4>

<table class="table table-hover" id="registros">
  <thead>
    <tr>
      <th scope="col">Descripcion</th>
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
        <h5 class="modal-title">Ingrese Rubro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_rubro.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          
           <div class="row mb-3">
              <label class="col-sm-3 col-form-label" for="rubro_desc">Descripcion:</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="rubro_desc" id="rubro_desc" placeholder="Ingrese descripcion" required>
              </div>
           </div>
                
        
        </div>
          <div class="modal-footer">
            <button type="submit" name="Arubro" class="btn btn-success">Guardar</button>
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
      <form action="lib/lib_rubro.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="rubro_codE" id="rubro_codE">
        <div class="modal-body">
         
             <div class="row mb-3">
              <label class="col-sm-3 col-form-label" for="rubro_descE">Descripcion:</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="rubro_descE" id="rubro_descE" placeholder="" required>
              </div>
           </div>
       
        </div>
          <div class="modal-footer">
            <button type="submit" name="Mrubro" id="Mrubro" class="btn btn-success">Modificar</button>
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
      <form action="lib/lib_rubro.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
           Desea eliminar el rubro? 
          </div>
          <div class="modal-footer">
            <input type="hidden" name="rubro_codB" id="rubro_codB">
            <button type="submit" name="Brubro" class="btn btn-success">Eliminar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>



<script>
    function editReg(rubro_cod,rubro_desc){
        document.getElementById('rubro_codE').value = rubro_cod;
        document.getElementById('rubro_descE').value =rubro_desc;

    }

     function delReg(rubro_cod){
        document.getElementById('rubro_codB').value = rubro_cod; 
    }  

    
</script>
