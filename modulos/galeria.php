<?php

$indexmodelo=0;
$galeria_desc = $galeria_desc ?? '';

// capturo variable producto de la busqueda de la libreria
$producto=$_GET['pro'] ?? null;

$m=$_GET['m'] ?? null;

if($conexion=="si"){
     $query="SELECT * FROM galeria";
    if ($result=mysqli_query($link,$query)){
        $rowcont=mysqli_num_rows($result);
        if ($rowcont>0){
            while ($datos=mysqli_fetch_array($result,MYSQLI_ASSOC)){
                if ($datos['galeria_cod']>=0){
                    $arraymodelo[$indexmodelo]['galeria_cod']=$datos['galeria_cod'];
                    $arraymodelo[$indexmodelo]['galeria_desc']=$datos['galeria_desc'];
                    $arraymodelo[$indexmodelo]['galeria_foto']=$datos['galeria_foto'];
                    $indexmodelo++;
                }
            }
            mysqli_free_result($result);
        }
    }
}
?>

<br>
<h3 align="center">Administracion de Galeria</h3>
<br>

<div>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editFoto" <?php echo "$in";?> >Agregar Imagen</button>
</div>

<br>

<h4 align="center">Imagenes</h4>

 <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 my-5">
        <?php 

            for($i=0;$i<$indexmodelo;$i++){
                $galeria_cod=$arraymodelo[$i]['galeria_cod'];
                $galeria_desc=$arraymodelo[$i]['galeria_desc'];
                $galeria_foto=$arraymodelo[$i]['galeria_foto'];
                
                echo "
                <div class=\"col\">
                    <div class=\"card text-white bg-white mb-2\" style=\"width: 20rem\">
                       <img src=\"imagenes/".$galeria_foto."\" class=\"card-img-top\" alt=\"...\" style=\"height:230px\">
                      
                     <div class=\"card-body bg-white\">
                         <h5 class=\"card-title text-success\">".$galeria_desc."</h5>
                     </div>
                      <div class=\"card-footer bg-success d-flex justify-content-between text-white\">
                         <button type=\"button\" class=\"btn btn-danger\" data-bs-toggle=\"modal\" data-bs-target=\"#delGaleria\" onclick=\"delReg(".$galeria_cod.")\">Eliminar</button>
                      </div>
                    </div>
              </div>";
            }
            if ($galeria_desc==""){
                echo "No hay imagenes disponibles en este momento";
            }
        ?> 
 </div>



<!-- Formulario Modal (Edición de Oferta) -->
<div class="modal fade" id="editFoto" aria-labelledby="editFotoLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content border border-success">
      <div class="modal-header bg-success p-2">
        <h5 class="modal-title text-white"><i class="bi bi-pencil-fill me-2 text-white"></i>Agregar imagen a la galeria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_galeria.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="numoferta" id="numoferta">
        <div class="modal-body">
           
          <div class="row mb-3">
              <label class="col-sm-4 col-form-label" for="galeria_foto">Imagen:</label>
              <div class="col-sm-8">
                <input type="file" step="0.01" value="" class="form-control" name="galeria_foto" id="galeria_foto" required>  
              </div>
           </div>
                 
          <div class="row mb-3">
                <div class="form-group">
                    <label for="galeria_desc" class="form-label">Descripción:</label>
                    <textarea class="form-control form-control-sm" id="galeria_desc" name="galeria_desc" placeholder="Ingrese descripcion de la oferta" rows="3" required></textarea>
                </div>
            </div>

                    <div class="border-top border-success text-end pt-3 mt-3">
                        <button type="submit" class="btn btn-success" name="newGaleria" id="newGaleria">Guardar</button>
                        <button type="button" name="cancelar" id="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
        </div>
            </form>
        </div>
    </div>
</div>

<!-- modal de eliminacion -->

<div class="modal fade" id="delGaleria" tabindex="-1" aria-labelledby="modalbajaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Eliminacion de Datos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
      </div>
      <form action="lib/lib_galeria.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
           Desea eliminar esta imagen? 
          </div>
          <div class="modal-footer">
            <input type="hidden" name="galeria_codB" id="galeria_codB">
            <button type="submit" name="Bgaleria" class="btn btn-success">Eliminar</button>
            <button type="button" name="cancelar" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
    </div>
     
  </div>
</div>
<script>
     function delReg(galeria_cod){
        document.getElementById('galeria_codB').value = galeria_cod; 
    }
</script>
