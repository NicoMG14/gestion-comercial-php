<?php
$m = $_GET["m"] ?? null;
$mensaje="";
$p=$_GET['p'] ?? null;

if ($m=="nomed"){
   $mensaje="¡La cantidad de los productos por UNIDAD no pueden llevar decimales!";
   echo "<script> alert('".$mensaje."'); </script>";
   $mensaje="";
}

$tabla_filas="";
$fila_class=" class='table-active'";
if($conexion=="si"){
    $query = "SELECT fecha_mod,producto_cod,producto_desc,producto_precio,producto_cant,producto_cantmin,producto.proveedor_cod,proveedor.proveedor_nom,producto.rubro_cod,rubro.rubro_desc FROM producto
INNER JOIN proveedor
ON producto.proveedor_cod = proveedor.proveedor_cod
INNER JOIN rubro
ON producto.rubro_cod = rubro.rubro_cod
ORDER BY producto_cod ASC
    ";
    if ($resultado = mysqli_query($link, $query)){
        $rowcont = mysqli_num_rows($resultado);
        if($rowcont > 0){
            while ($datos=mysqli_fetch_array($resultado,MYSQLI_ASSOC)){
                $fecha_mod = $datos['fecha_mod'];
                $producto_cod = $datos['producto_cod'];
                $producto_desc = $datos['producto_desc'];
                $producto_precio = $datos['producto_precio'];
                $producto_cant = $datos['producto_cant'];
                $producto_cantmin = $datos['producto_cantmin'];
                $proveedor_nom = $datos['proveedor_nom'];
                $rubro_desc = $datos['rubro_desc'];
                $proveedor_cod = $datos['proveedor_cod'];
                $rubro_cod = $datos['rubro_cod'];
                if($fila_class==" class='table-active'"){
                    $fila_class="";
                }else{
                    $fila_class=" class='table-active'";
                }
                // continuar desde aquí
                $tabla_filas .= "<tr $fila_class>";
                //$tabla_filas .= "<td>$id</td>";
                $tabla_filas .= "<td>$fecha_mod</td>";
                $tabla_filas .= "<td>$producto_cod</td>";
                $tabla_filas .= "<td>$producto_desc</td>";
                $tabla_filas .= "<td>$producto_precio</td>";
                $tabla_filas .= "<td>$producto_cant</td>";
                $tabla_filas .= "<td>$producto_cantmin</td>";
                $tabla_filas .= "<td>$proveedor_nom</td>";
                $tabla_filas .= "<td>$rubro_desc</td>";     
                // parametros para modificar, la variable inh se encuentra en layout para dar permisos
                $parametros= "$producto_cod,'$producto_desc',$producto_precio,$producto_cant,$producto_cantmin,$proveedor_cod,$rubro_cod";
                $tabla_filas .= "<td><a href=\"#\" $inh data-bs-toggle=\"modal\" data-bs-target=\"#modificar\" onclick='editReg(".
                                    json_encode($producto_cod).",".
                                    json_encode($producto_desc).",".
                                    json_encode($producto_precio).",".
                                    json_encode($producto_cant).",".
                                    json_encode($producto_cantmin).",".
                                    json_encode($proveedor_cod).",".
                                    json_encode($rubro_cod).")'><i class=\"text-warning bi bi-pencil\"></i></a></td>";
                $tabla_filas .= "<td><a href=\"\" $inh data-bs-toggle=\"modal\" data-bs-target=\"#baja\" onclick=\"delReg(".$producto_cod.")\"><i class=\"text-danger bi bi-trash\" ></i></a></td>";
                $tabla_filas .= "</tr>";
            }
        }
    }
}

?>

<br>
<h3 align="center">Administracion de Productos</h3>
<br>

<!--la variable in esta en layout sistema para que se integre en todos los modulos del sistema-->
<div class="btn-group" role="group" aria-label="Basic example">
  <button type="button" class="btn btn-outline-primary" onclick="location.href='?id=producto'">Productos</button>
  <button type="button" class="btn btn-outline-primary" onclick="location.href='?id=proveedor'">Proveedor</button>
  <button type="button" class="btn btn-outline-primary" onclick="location.href='?id=rubro'">Rubros</button>
</div>
<br>
</br>

<div>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#alta" <?php echo "$in";?> >Agregar Producto</button>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#control">Control de Inventario</button>
</div>

<br>
<h4 align="center">Productos</h4>

<div class="table-responsive">
    <table  id="registros" class="table table-hover">
        <thead>
        <tr class="table-type">
            <th scope="col">Fecha de Modificacion</th>
            <th scope="col">Codigo</th>
            <th scope="col">Descripcion</th>
            <th scope="col">Precio</th>
            <th scope="col">Cantidad</th>
            <th scope="col">Cantidad Minima</th>
            <th scope="col">Proveedor</th>
            <th scope="col">Rubro</th>
            <th scope="col">Modificar</th>
            <th scope="col">Borrar</th>
        </tr>
        </thead>
        <tbody>
            <?php
                echo $tabla_filas;
            ?>
        </tbody>
    </table>
</div>


<!-- modal de control de inventario -->

<div class="modal fade" id="control" aria-labelledby="modalbajaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i>Control de Inventario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="generadorpdf/pdfinventario.php" method="post" enctype="multipart/form-data" target="_blank">
        <div class="modal-body">

           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="cant">Cantidad:</label>
              <div class="col-sm-8">
                <select name="cant" id="cant" class="form-select" aria-label="Default select example" required style="width: 100%;">
                     <option value="">Seleccione cantidad de productos</option>
                     <option value="10">10</option>
                     <option value="30">30</option>
                     <option value="50">50</option>
                </select>
              </div>
           </div>
        
          </div>
          <div class="modal-footer">
            <button type="submit" name="rubro" class="btn btn-success" onclick="redirigirDespues()">Ver</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>

<!-- modal para nuevo registro -->

<div class="modal fade" id="alta" tabindex="-1" aria-labelledby="modalaltaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ingrese datos de Producto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_producto.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          
           <div class="row mb-3">           
            <label class="col-sm-4 col-form-label" for="fecha_mod">Fecha:</label>
              <div class="col-sm-8">
                <input type="datetime" class="form-control" name="fecha_mod" id="fecha_mod" value="<?= $fecha_actual?>"placeholder="" readonly="" >
              </div>
           </div>
    
           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="producto_desc">Descripcion:</label>
              <div class="col-sm-8">
                <input type="text" class="form-control" name="producto_desc" id="producto_desc" placeholder="Ingrese descripcion" required >
              </div>
           </div>
           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="producto_precio">Precio:</label>
              <div class="col-sm-8">
                <input type="number" class="form-control" name="producto_precio" id="producto_precio" step="0.01" placeholder="Ingrese precio" required>
              </div>
           </div>
           
          <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="producto_cant">Cantidad:</label>
              <div class="col-sm-8">
                <input type="number" step="0.01" class="form-control" name="producto_cant" id="producto_cant" placeholder="Ingrese cantidad" required>
              </div>
           </div>
          <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="producto_cantmin">Cantidad Minima:</label>
              <div class="col-sm-8">
                <input type="number" step="0.01" class="form-control" name="producto_cantmin" id="producto_cantmin" placeholder="Ingrese cantidad minima" required>
              </div>
           </div>

           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="proveedor_cod">Proveedor:</label>
              <div class="col-sm-8">
                <select name="proveedor_cod" id="proveedor_cod" class="form-select" aria-label="Default select example" required >
                     <option value="">Seleccione proveedor</option>
                      <?php
                        $query = mysqli_query($link, "SELECT proveedor_cod,proveedor_nom FROM proveedor")
                         or die(mysqli_error($link));
                        while ($valores = mysqli_fetch_array($query)) {
                          echo '<option value="'.$valores['proveedor_cod'].'">'.$valores['proveedor_nom'].'</option>';
                        }
                      ?>
                </select>
              </div>
           </div>
             <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="rubro_cod">Rubro:</label>
              <div class="col-sm-8">
                <select name="rubro_cod" id="rubro_cod" class="form-select" aria-label="Default select example" required>
                     <option value="">Seleccione rubro</option>
                      <?php
                        $query = mysqli_query($link, "SELECT rubro_cod,rubro_desc FROM rubro")
                          or die(mysqli_error($link));
                        while ($valores = mysqli_fetch_array($query)) {
                          echo '<option value="'.$valores['rubro_cod'].'">'.$valores['rubro_desc'].'</option>';
                        }
                      ?>
                </select>
              </div>
           </div>
        
          </div>
          <div class="modal-footer">
            <button type="submit" name="Aproducto" class="btn btn-success">Guardar</button>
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
      <form action="lib/lib_producto.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="producto_codE" id="producto_codE">

        <div class="modal-body">
            <div class="row mb-3">
                  <label class="col-sm-4 col-form-label" for="fecha_modE">Fecha:</label>
                 <div class="col-sm-8">
                  <input type="datetime" class="form-control" name="fecha_modE" id="fecha_modE" value="<?= $fecha_actual?>"placeholder="" readonly="" >
                 </div>
            </div>

           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="producto_descE">Descripcion:</label>
             <div class="col-sm-8">
              <input type="text" class="form-control" name="producto_descE" id="producto_descE" placeholder="" required>
            </div>
           </div>
           <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="producto_precioE">Precio:</label>
             <div class="col-sm-8">
              <input type="number" class="form-control" name="producto_precioE" id="producto_precioE" step="0.01" placeholder="" required>
           </div>
         </div>
          <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="producto_cantE">Cantidad:</label>
             <div class="col-sm-8">
              <input type="number" step="0.01" class="form-control" name="producto_cantE" id="producto_cantE" placeholder="" required>
            </div>
           </div>
          <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="producto_cantminE">Cantidad Minima:</label>
             <div class="col-sm-8">
              <input type="number" step="0.01" class="form-control" name="producto_cantminE" id="producto_cantminE" placeholder="" required>
            </div>
           </div>
  
            <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="proveedor_codE">Proveedor:</label>
              <div class="col-sm-8">
                <select name="proveedor_codE" id="proveedor_codE" class="form-select" aria-label="Default select example" required >
                     <option value="">Seleccione proveedor</option>
                      <?php
                        $query = mysqli_query($link, "SELECT proveedor_cod,proveedor_nom FROM proveedor")
                         or die(mysqli_error($link));
                        while ($valores = mysqli_fetch_array($query)) {
                          echo '<option value="'.$valores['proveedor_cod'].'">'.$valores['proveedor_nom'].'</option>';
                        }
                      ?>
                </select>
              </div>
           </div>
           
             <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="rubro_codE">Rubro:</label>
              <div class="col-sm-8">
              <select name="rubro_codE" id="rubro_codE" class="form-select" aria-label="Default select example" required>
                   <option value="">Seleccione rubro</option>
                    <?php
                      $query = mysqli_query($link, "SELECT rubro_cod,rubro_desc FROM rubro")
                        or die(mysqli_error($link));
                      while ($valores = mysqli_fetch_array($query)) {
                        echo '<option value="'.$valores['rubro_cod'].'">'.$valores['rubro_desc'].'</option>';
                      }
                    ?>
              </select>
            </div>
           </div>
        </div>
          <div class="modal-footer">
            <button type="submit" name="Mproducto" id="Mproducto" class="btn btn-success">Modificar</button>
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
      <form action="lib/lib_producto.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
           Desea eliminar este producto? 
          </div>
          <div class="modal-footer">
            <input type="hidden" name="producto_codB" id="producto_codB">
            <button type="submit" name="Bproducto" class="btn btn-success">Eliminar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>

<script>
    function delReg(producto_cod){
        document.getElementById('producto_codB').value = producto_cod; 
    }    

    function editReg(producto_cod,producto_desc,producto_precio,producto_cant,producto_cantmin,proveedor_cod,rubro_cod){
        $('#producto_codE').val(producto_cod);
        $('#producto_descE').val(producto_desc);
        $('#producto_precioE').val(producto_precio);
        $('#producto_cantE').val(producto_cant);
        $('#producto_cantminE').val(producto_cantmin);
        $('#proveedor_codE').val(proveedor_cod);
        $('#rubro_codE').val(rubro_cod);
    }
    
    function redirigirDespues() {
    setTimeout(() => {
        window.location.href = '?id=producto';
    }, 500);
    }

</script>

