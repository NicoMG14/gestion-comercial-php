<?php

/* CONSULTA MYSQL */
$query = mysqli_query($link, "
    SELECT *
    FROM configuracion
    LIMIT 1
") or die(mysqli_error($link));

/* OBTENER DATOS */
$datos = mysqli_fetch_array($query);

/* VARIABLES */
$codigo    = isset($datos['codigo']) ? $datos['codigo'] : '';
$nombre    = isset($datos['nombre']) ? $datos['nombre'] : '';
$direccion = isset($datos['direccion']) ? $datos['direccion'] : '';
$telefono  = isset($datos['telefono']) ? $datos['telefono'] : '';
$cuit      = isset($datos['cuit']) ? $datos['cuit'] : '';

?>

<br>

<h3 class="text-center">
    Configuracion del sistema
</h3>

<br>

<!-- CONTENEDOR CENTRADO -->
<div class="container d-flex justify-content-center">

    <!-- CARD -->
    <div class="card shadow p-4"
         style="width: 100%; max-width: 700px; border-radius: 15px;">

        <form action="lib/lib_configuracion.php"
              method="post"
              enctype="multipart/form-data">

            <div class="modal-body">

                <input type="hidden" name="codigo" id="codigo" value="<?= $codigo ?>">

                <!-- NOMBRE -->
                <div class="row mb-3 align-items-center">

                    <label class="col-sm-4 col-form-label fw-bold" for="nombre">
                        Nombre de la Empresa:
                    </label>

                    <div class="col-sm-8">

                        <input type="text"
                               class="form-control"
                               name="nombre"
                               id="nombre"
                               value="<?= $nombre ?>"
                               required>

                    </div>

                </div>

                <!-- DIRECCION -->
                <div class="row mb-3 align-items-center">

                    <label class="col-sm-4 col-form-label fw-bold" for="direccion">
                        Dirección:
                    </label>

                    <div class="col-sm-8">

                        <input type="text"
                               class="form-control"
                               name="direccion"
                               id="direccion"
                               value="<?= $direccion ?>"
                               required>

                    </div>

                </div>

                <!-- TELEFONO -->
                <div class="row mb-3 align-items-center">

                    <label class="col-sm-4 col-form-label fw-bold" for="telefono">
                        Teléfono:
                    </label>

                    <div class="col-sm-8">

                        <input type="number"
                               class="form-control"
                               name="telefono"
                               id="telefono"
                               value="<?= $telefono ?>"
                               required>

                    </div>

                </div>

                <!-- CUIT -->
                <div class="row mb-3 align-items-center">

                    <label class="col-sm-4 col-form-label fw-bold" for="cuit">
                        DNI/CUIT:
                    </label>

                    <div class="col-sm-8">

                        <input type="text"
                               pattern="[0-9\-]+"
                               class="form-control"
                               name="cuit"
                               id="cuit"
                               value="<?= $cuit ?>"
                               required>

                    </div>

                </div>

            </div>

            <!-- BOTON -->
            <div class="modal-footer justify-content-center border-0">

                <button type="submit"
                        name="Mconf"
                        id="Mconf"
                        class="btn btn-success px-5"
                        <?php echo "$in";?>
                        >

                    <i class="bi bi-check-circle"></i>
                    Modificar

                </button>

            </div>

        </form>

    </div>

</div>