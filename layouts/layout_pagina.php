<?php
/* ************ Este archivo Es la página sin contenido  ************* */
/*  Este archivo incluye todo lo necesario para que la página se vea   */
/*  tal como fue diseñada, incluye: Headers (*.css, *.js, estilos css, */
/*  funciones js) barras de navegación, y lo más importante. toda la   */
/*  estructura de la página y la forma en que debe mostrarse. En este  */
/*  caso utiliza la estructura básica de una página HTML5              */
/* ******************************************************************* */
include ("lib/conex.php");
date_default_timezone_set('America/Argentina/Jujuy');
$fecha_actual=date("Y-m-d");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Sección de Metadatos -->
	  <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <link rel="stylesheet" href="css/bootstrap_icons/bootstrap-icons.css">
      <script src="js/bootstrap.bundle.js"></script>
      <!-- style css -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="images/fevicon.png" type="image/gif" />
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
      <!-- Tweaks for older IEs-->
      <!-- letras de la pagina -->
      <link rel="stylesheet" href="css/font-awesome.css"> 
      <link rel="stylesheet" href="css/jquery.fancybox.min.css" media="screen">
      <!-- jquery -->
      <script src="js/jquery.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
       <!-- sidebar -->
      <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js/custom.js"></script>
      <!-- fullcalendar -->
      <script src='fullcalendar/dist/index.global.js'></script>
      <!-- icono de pagina -->
      <link rel="icon" href="images/service2.png" type="image/x-icon" />
      <link rel="shortcut icon" href="images/service2.png" type="image/x-icon" />
      
      

	<!-- Enlace a archivos externos .css y .js-->
	<!-- <link rel="stylesheet" href="aquí_el_path_a_tu_archivo_de_estilos.css"> -->
	<!-- <script src="aquí_el_path_a_tu_archivo_javascript.js"></script>  -->

	<style>   
      /*para que se pueda escribir dentro de la imagen*/
      .contenedor{
          position: relative;
          display: inline-block;
          text-align: center;
      }
      .texto{
          position: absolute;
          top: 50%;
          left: 50%;
          transform: translate(-50%, -50%);
      }
	</style>

   <script>
      // aca van los scripts
   </script>
	

	<title><?php echo $titulo; ?></title>
</head>
<body>
   
	
	<!-- Sección de carga de Módulos -->
	<section>
      <!-- icono de carga de pagina -->
      <div class="loader_bg"> 
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <br>
		<?php include( $path_modulo ); ?>

	</section>
	<!-- ./ Sección de carga de Módulos -->

         
      <div class="container">
         
      <div class="copyright">
         <div class="container">
            <div class="row">
               <div class="col-md-10 offset-md-1">
                  <p>© 2026 Todos los derechos reservados. Diseñado por <a href="https://www.linkedin.com/in/nicolas-matias-giron-66901b263/" target="_blank" class="green"> Giron Nicolas M.</a></p>
               </div>
            </div>
         </div>
      </div>
   </div>
      
      
</body>
</html>
