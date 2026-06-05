<?php

$m=$_GET['m'] ?? null;
$nota=$_GET['nota'] ?? null;
$mensaje="";
if ($m=="not"){
   $mensaje="¡Se ha generado la nota de credito numero $nota!";
   $m="";
   echo "<script> alert('".$mensaje."'); </script>";
   }

$totaldia=0;
$tabla_filas="";
$fila_class=" class='table-active'";
if($conexion=="si"){
   
    $query = "SELECT venta_cod,venta_fecha,venta_total,venta_cliente,usuario.usuario_nom FROM venta
        INNER JOIN usuario
        ON venta.usuario_cod=usuario.usuario_cod
        WHERE LEFT(venta_fecha, 10) = '$fecha_actual'
        ORDER BY venta_cod DESC
    ";
    if ($resultado = mysqli_query($link, $query)){
        $rowcont = mysqli_num_rows($resultado);
        if($rowcont > 0){
            while ($datos=mysqli_fetch_array($resultado,MYSQLI_ASSOC)){
                $venta_cod = $datos['venta_cod'];
                $venta_fecha = $datos['venta_fecha'];
                $venta_total = $datos['venta_total'];
                $venta_cliente = $datos['venta_cliente'];
                $usuario_nom = $datos['usuario_nom'];
                if($fila_class==" class='table-active'"){
                    $fila_class="";
                }else{
                    $fila_class=" class='table-active'";
                }
                // continuar desde aquí
                $tabla_filas .= "<tr $fila_class>";
                //$tabla_filas .= "<td>$id</td>";
                $tabla_filas .= "<td>$venta_fecha</td>"; 
                $tabla_filas .= "<td>$venta_cod</td>";
                $tabla_filas .= "<td>$venta_total</td>"; 
                $tabla_filas .= "<td>$venta_cliente</td>"; 
                $tabla_filas .= "<td>$usuario_nom</td>";            
                $tabla_filas .= "<td>
                    <a href=\"#\" onclick=\"window.open('generadorpdf/pdfventa.php?venta=".$venta_cod."', '_blank'); return false;\">
                        <i class=\"text-primary bi bi-printer\"></i>
                    </a>
                </td>";
                $tabla_filas .= "</tr>";
                $totaldia=$totaldia+$venta_total;
            }
        }
    }
}



?>


<br>
<h3 align="center">Administracion de Ventas</h3>
<br>

<div>
    <form action="lib/lib_venta.php" method="post" enctype="multipart/form-data">
      <button type="submit" name="Aventa" id="Aventa" class="btn btn-success">Nueva Venta</button>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#caja">Caja diaria</button>
      <button type="button" name="Anota" id="Anota" class="btn btn-success" onclick="window.location.href='?id=detallenota'">Nota de Credito</button>
      <button type="button" name="Apresupuesto" id="Apresupuesto" class="btn btn-primary" onclick="window.location.href='?id=presupuesto'">Presupuesto</button>
    </form>
</div>

<br>

<h4 align="center">Ventas realizadas el dia: <?php echo $fecha_actual; ?></h4>

<table class="table table-hover" id="registros">
  <thead>
    <tr>
      <th scope="col">Fecha</th>
      <th scope="col">Num. de venta</th>
      <th scope="col">Total</th>
      <th scope="col">Cliente</th>
      <th scope="col">Usuario</th>
      <th scope="col">Imprimir</th>
  </thead>
  <!-- Carga de datos -->
  <tbody>
    <?php
        echo $tabla_filas;
    ?>
  </tbody>
</table>

<h5>TOTAL = <?php echo $totaldia; ?></h5> 
<!-- <h5>Usuario destacado: 
  <?php 
    if ($usuariodest==""){
      $usuariodest="Aun no se realizo ninguna venta!";
    }
    echo $usuariodest; 
  ?>
  
</h5> -->


<!-- modal de caja -->

<div class="modal fade" id="caja"  aria-labelledby="modalbajaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i>Caja diaria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="?id=venta2" method="post" enctype="multipart/form-data">
        <div class="modal-body">

           <div class="row mb-3">
              <label class="col-sm-4" for="fecha">Caja diaria:</label>
              <div class="col-sm-8">
              <select name="fecha" id="fecha" class="form-control" aria-label="Default select example"  onchange="fecha()" required style="width: 100%;">
              <option value="">Seleccione fecha</option>
              <?php
                $query = mysqli_query($link, "SELECT DISTINCT LEFT(venta_fecha, 10) AS venta_fecha FROM venta
                 ORDER BY STR_TO_DATE(LEFT(venta_fecha, 10), '%d-%m-%Y') DESC;")
                 or die(mysqli_error($link));
                while ($valores = mysqli_fetch_array($query)) {
                  echo '<option value="'.$valores['venta_fecha'].'">'.$valores['venta_fecha'].'</option>';
                }
              ?>
              </select>
              </div>
           </div>
        
          </div>
          <div class="modal-footer">
            <button type="submit" name="Tfecha" class="btn btn-success">Ver</button>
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
      <form action="lib/lib_venta.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
           Desea eliminar la venta? 
          </div>
          <div class="modal-footer">
            <input type="hidden" name="venta_codB" id="venta_codB">
            <button type="submit" name="Bventa" class="btn btn-danger">Eliminar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>

<!-- modal seleccion fecha -->

<div class="modal fade" id="ventatotal" tabindex="-1" aria-labelledby="modalbajaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Seleccione Fecha</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="" method="POST" enctype="multipart/form-data">
          <div class="modal-body">
             <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="fecha">Fecha:</label>
                  <div class="col-sm-8">
                    <select name="fecha" id="fecha" class="form-control" aria-label="Default select example" required >
                         <option value="">Seleccione Fecha:</option>
                          <?php
                            $query = mysqli_query($link, "SELECT venta_cod,venta_fecha FROM venta ORDER BY venta_fecha ASC")
                             or die(mysqli_error($link));
                            while ($valores = mysqli_fetch_array($query)) {
                              echo '<option value="'.$valores[venta_cod].'">'.$valores[venta_fecha].'</option>';
                            }
                          ?>
                    </select>
                  </div>
                 </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success" id="Bfecha" onclick="window.open('../generadorpdf/pdfventa.php')">Ver</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>


<script>
    function delReg(venta_cod){
        document.getElementById('venta_codB').value = venta_cod; 
    }    

  
   function fecha(){
     var f=document.getElementById('venta_cod').value;
     document.getElementById('fecha').value=f;
     alert (f);
     document.getElementById('fecha').value=f;
    }
     
</script>
</div>
</body>
</html>
