<?php
/* ************ Este archivo Es la página sin contenido  ************* */
/*  Este archivo incluye todo lo necesario para que la página se vea   */
/*  tal como fue diseñada, incluye: Headers (*.css, *.js, estilos css, */
/*  funciones js) barras de navegación, y lo más importante. toda la   */
/*  estructura de la página y la forma en que debe mostrarse. En este  */
/*  caso utiliza la estructura básica de una página HTML5              */
/* ******************************************************************* */

session_start();
  if (!isset($_SESSION['usuario_nom'])) {
    $_SESSION['usuario_cod'];
    $_SESSION['usuario_rol'];
    header("Location:?id=webhome");
    session_destroy();
    exit();
  }
  
  //aca colocamos la variable in para activar o desactivar botones y inh para las tablas
  $in='';
  $inh='';
  if ($_SESSION['usuario_rol'] == 'Asistente'){
    $in = 'disabled';
    $inh = "style='pointer-events:none; opacity:0.5;'";
  }
  
include ("lib/conex.php");
date_default_timezone_set('America/Argentina/Jujuy');
$fecha_actual = date("d-m-Y");

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Sección de Metadatos -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="HTML5, CSS, Javascript">
    <link href="css/cyborg.css" rel="stylesheet" >
    <link href="css/bootstrap_icons/bootstrap-icons.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" type="text/css" href="css/select2.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="datatables/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="js/sha1.js"></script>
    <script src="js/jquery-3.5.1.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/select2.js"></script>
    <script src="js/moment.js"></script>
    
    
    <!-- fullcalendar -->
    <script src='fullcalendar/dist/index.global.js'></script>
    <script src="datatables/datatables.min.js"></script>
    <!-- icono de pagina -->
    <link rel="icon" href="images/service2.png" type="image/x-icon" />
    <link rel="shortcut icon" href="images/service2.png" type="image/x-icon" />

	<!-- Enlace a archivos externos .css y .js-->
	<!-- <link rel="stylesheet" href="aquí_el_path_a_tu_archivo_de_estilos.css"> -->
	<!-- <script src="aquí_el_path_a_tu_archivo_javascript.js"></script>  -->

	<style type="text/css">
     .select2-container--open { 
        z-index: 999999;
        top: initial;
        bottom: 0
      }
    </style>
    <script>
       $(document).ready(function(){
          $('#fecha').select2();
        });

       $(document).ready( function () {
       $('#registros').DataTable( {
            language: {
              url: 'datatables/spanish.json'
            }
       } );
       } );
       
    </script>

	<title><?php echo $titulo; ?></title>
</head>
<body>
<div class="container">
<br>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
     <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor02" aria-controls="navbarColor02" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarColor02">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" style="pointer-events:none;" href="?id=home"><?php echo $_SESSION['usuario_nom']?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?id=producto">Productos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?id=venta">Ventas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?id=compra">Pedidos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?id=usuario">Usuarios</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?id=configuracion">Configuracion</a>
        </li>
      </ul>
      <a href="lib/lib_logout.php"><button type="button" class="btn btn-outline-danger">Cerrar Sesion</button></a>
    </div>
  </div>
</nav>

	<!-- Sección de carga de Módulos -->
	<section>
		<?php include( $path_modulo ); ?>
	</section>
	<!-- ./ Sección de carga de Módulos -->
</div>
</body>
</html>
