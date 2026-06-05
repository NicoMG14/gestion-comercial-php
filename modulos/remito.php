<?php 

$venta_cod=$_GET['venta'];
// capturo variable producto de la busqueda de la libreria
$producto=$_GET['pro']?? null;
$total = 0;

if (isset($_POST['busca'])){
      $nota_cod=$_POST['nota_cod'];
      $venta_cod=$_POST['venta'];

      $query = "SELECT nota_cod,nota_total,nota_estado FROM notadecredito WHERE nota_cod=$nota_cod";
    if ($resultado = mysqli_query($link, $query)){
        $rowcont = mysqli_num_rows($resultado);
        if($rowcont > 0){
            while ($datos=mysqli_fetch_array($resultado,MYSQLI_ASSOC)){
                $nota_estado= $datos['nota_estado'];
                if ($nota_estado==1){
                    $nota_totalM = $datos['nota_total'];
                }else{         
                   $mensaje="¡La nota de credito ingresada esta INACTIVA!";
                   $m="";
                   echo "<script> alert('".$mensaje."'); </script>";
                }
            }
        }
    }

    }

$m=$_GET['m'];
$mensaje="";
if ($m=="non"){
   $mensaje="¡El total de la venta no puede ser un numero negativo!";
   $m="";
   echo "<script> alert('".$mensaje."'); </script>";
   }
if ($m=="ar"){
   $mensaje="¡Debe agregar productos!";
   $m="";
   echo "<script> alert('".$mensaje."'); </script>";
}
if ($m=="c"){
   $mensaje="¡Debe ingresar nombre de cliente!";
   $m="";
   echo "<script> alert('".$mensaje."'); </script>";
}
if ($m=="br"){
   $mensaje="¡Debe eliminar todos los productos!";
   $m="";
   echo "<script> alert('".$mensaje."'); </script>";
}
if ($m=="no"){
  $mensaje="Debe ingresar un codigo existente!";
  $m="";
  echo "<script> alert('".$mensaje."'); </script>";
}
if ($m=="nostock"){
  $mensaje="No hay stock del producto!";
  $m="";
  echo "<script> alert('".$mensaje."'); </script>";
}
if ($m=="nollega"){
  $mensaje="No hay suficiente stock del producto!";
  $m="";
  echo "<script> alert('".$mensaje."'); </script>";
}
if ($m=="noexist"){
  $mensaje="El producto ingresado no existe!";
  $m="";
  echo "<script> alert('".$mensaje."'); 
                    var modal='false';
                   </script>";
}
if ($m=="encont"){
  $mensaje="Encontrado";
  $m="";
  echo "<script> 
         var modal='true';
        </script>";
}
if ($m=="nomed"){
   $mensaje="¡La cantidad de los productos por UNIDAD no pueden llevar decimales!";
   $m="";
   echo "<script> alert('".$mensaje."'); </script>";
}

// muestra registros
$tabla_filas="";
$fila_class=" class='table-active'";
if($conexion=="si"){
    $query = "SELECT venta.venta_cod,detalleventa.producto_cod,producto.producto_desc,producto.producto_precio,cantidad,subtotal FROM detalleventa
        INNER JOIN producto
        ON detalleventa.producto_cod=producto.producto_cod
        INNER JOIN venta
        ON detalleventa.venta_cod=venta.venta_cod
        WHERE venta.venta_cod=$venta_cod
        ";
    if ($resultado = mysqli_query($link, $query)){
        $rowcont = mysqli_num_rows($resultado);
        if($rowcont > 0){
            while ($datos=mysqli_fetch_array($resultado,MYSQLI_ASSOC)){
                $producto_cod = $datos['producto_cod'];
                $producto_desc = $datos['producto_desc'];
                $producto_precio = $datos['producto_precio'];
                $cantidad = $datos['cantidad'];
                $subtotal = $datos['subtotal'];
                if($fila_class==" class='table-active'"){
                    $fila_class="";
                }else{
                    $fila_class=" class='table-active'";
                }
                // continuar desde aquí
                $tabla_filas .= "<tr $fila_class>";
                //$tabla_filas .= "<td>$id</td>";
                $tabla_filas .= "<td>$producto_cod</td>";
                $tabla_filas .= "<td>$producto_desc</td>"; 
                $tabla_filas .= "<td>$producto_precio</td>"; 
                $tabla_filas .= "<td>$cantidad</td>"; 
                $tabla_filas .= "<td>$subtotal</td>"; 
                $parametros="$producto_cod,$cantidad";           
                $tabla_filas .= "<td><a href=\"\" data-bs-toggle=\"modal\" data-bs-target=\"#baja\"onclick=\"delReg(".$parametros.")\"><i class=\"text-danger bi bi-trash\" ></i></a></td>";
                $tabla_filas .= "</tr>";
                $total=$total+$subtotal;
            }
        }
    }
}



?>
<br>

<div class="row mb-3">
               
      <label class="col-lg-1 col-form-label" for="venta_cod">Venta num.:</label>
      <div class="col-lg-2">
      <input type="number" class="form-control" name="venta_cod" id="venta_cod" value="<?= $venta_cod?>"placeholder="" readonly="" >
    </div>
</div>

<div class="row mb-3">
               
      <label class="col-lg-1 col-form-label" for="venta_fecha">Fecha:</label>
      <div class="col-lg-2">
      <input type="datetime" class="form-control" name="venta_fecha" id="venta_fecha" value="<?= $fecha_actual?>"placeholder="" readonly="" >
    </div>
</div>

 
<br>


<div>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#alta" >Agregar Producto</button>

</div>



<br/>


<table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">Codigo de Producto</th>
      <th scope="col">Descripcion</th>
      <th scope="col">Precio</th>
      <th scope="col">Cantidad</th>
      <th scope="col">Subtotal</th>
      <th scope="col">Borrar</th>
  </thead>
  <!-- Carga de datos -->
  <tbody>
    <?php
        echo $tabla_filas;
    ?>
  </tbody>
</table>

<br>




<div class="row mb-3">
  
    <label class="col-lg-1 form-label" for="subtotal">Total:</label>
    <div class="col-lg-2">
    <input class="form-control" id="subtotal" name="subtotal" value="<?= $total?>" type="text" placeholder="" readonly="" required>
</div>
</div>

<form action="lib/lib_venta.php" method="post" enctype="multipart/form-data" target="_blank">
        <div class="">
            <input type="hidden" name="venta_codM" id="venta_codM" value="<?= $venta_cod?>">
            <input type="hidden" name="venta_fechaM" id="venta_fechaM" value="<?= $fecha_actual?>">
            <input type="hidden" name="totalM" id="totalM" value="<?= $total?>">
            <input type="hidden" name="nota_codM" id="nota_codM">
            <input type="hidden" name="usuario_codM" id="usuario_codM" value="<?= $_SESSION['usuario_cod']; ?>">

            <div class="row mb-3">
                <label class="col-lg-1 form-label" for="descuento">Descuento:</label>
                <div class="col-lg-2">
                  <input class="form-control" type="number" name="descuento" id="descuento" step="0.01" class="form-select" value="0">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-lg-1 form-label" for="venta_cliente">Cliente:</label>
                <div class="col-lg-2">
                  <input class="form-control" type="text" name="venta_cliente" id="venta_cliente" class="form-select" value="" required>
                </div>
            </div>

            <button type="submit" name="Mventa" id="Mventa" class="btn btn-success" onclick="redirigirDespues()">Generar Venta</button>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#bajaventa">Descartar Venta</button>
        </div>
</form>

<!-- modal para nuevo registro -->
<div class="modal fade" id="alta" name="alta"  aria-labellebly="modalaltaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ingrese Producto y Cantidad</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_remito.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
           <input type="hidden" name="venta_cod" id="venta_cod" value="<?= $venta_cod?>">

              <div class="row mb-3">
              <label class="col-sm-4" for="producto_cod">Producto:</label>
              <div class="col-sm-8">
              <select name="producto_cod" id="producto_cod" class="form-select" required style="width: 100%">
                   <option value="">Seleccione producto</option>
                      <?php
                          $query = mysqli_query($link, "SELECT * FROM producto")
                            or die(mysqli_error($link));
                          while ($valores = mysqli_fetch_array($query)) {
                            echo '<option value="'.$valores['producto_cod'].'">'.$valores['producto_cod'].' '.$valores['producto_desc'].' $'.$valores['producto_precio'].' cant: '.$valores['producto_cant'].'</option>';
                          }
                      ?>
                  
              </select>
              </div>
           </div>

            <div class="row mb-3">
              <label class="col-form-label col-sm-4" for="cantidad">Cantidad:</label>  
              <div class="col-sm-8">
                <input type="number" step="0.01" value="1" class="form-control" name="cantidad" id="cantidad" placeholder="" required>  
              </div>            
              
           </div>
        
       </div>
          <div class="modal-footer">
            <button type="submit" name="Aremito" id="Aremito" class="btn btn-success" >Agregar al detalle</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>

<!-- modal de eliminacion producto-->

<div class="modal fade" id="baja" tabindex="-1" aria-labelledby="modalbajaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Eliminacion de Datos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_remito.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
           Desea eliminar este producto? 
          </div>
          <div class="modal-footer">
            <input type="hidden" name="producto_codB" id="producto_codB">
            <input type="hidden" name="cantidadB" id="cantidadB">
            <input type="hidden" name="venta_cod" id="venta_cod" value="<?= $venta_cod?>">
            <button type="submit" name="Bproducto" class="btn btn-danger">Eliminar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>

<!-- modal de eliminacion descartar venta-->

<div class="modal fade" id="bajaventa" tabindex="-1" aria-labelledby="modalbajaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Eliminacion de Datos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_remito.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
           Desea descartar la venta? 
          </div>
          <div class="modal-footer">
            <input type="hidden" name="rowcont" id="rowcont" value="<?= $rowcont?>">
            <input type="hidden" name="venta_codB" id="venta_codB" value="<?= $venta_cod?>">
            <button type="submit" name="Bventa" class="btn btn-danger">Eliminar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>




<script>


  $(document).ready(function(){
    $('#nota_cod').select2();
  });
  $(document).ready(function(){
    $('#producto_cod').select2();
  });


  if (modal=='true'){
     $(document).ready(function(){
    $("#alta").modal('show');
    });
  };
     
  function delReg(producto_cod,cantidad){
        document.getElementById('producto_codB').value = producto_cod; 
        document.getElementById('cantidadB').value = cantidad;
  } 


  function nota(){
   var nota=document.getElementById('nota_cod').value;
   document.getElementById('nota_codM').value=nota;
  }

  const input = document.querySelector('nota_cod');
  const log = document.getElementById('nota_codM');

  input.addEventListener('change', updateValue);

  function updateValue(e) {
    log.textContent = e.target.value;
  }

  function redirigirDespues() {
    setTimeout(() => {
        window.location.href = '?id=venta';
    }, 500);
    }

//boton confirmar venta
function redirigirDespues() {
    setTimeout(() => {
        window.location.href = '?id=venta';
    }, 500);
    }


</script>
