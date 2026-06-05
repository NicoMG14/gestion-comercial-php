<?php
/* ********** Constructor de la página que verá el usuario *********** */
/*  Primero carga archivo de configuración: conf.php                   */
/*  Éste contiene información de los módulo y layout del sistema       */
/* ******************************************************************* */
include('conf.php');							// Carga Archivo de Configuración

//------ Respecto al Módulo solicitado vía GET: (http://...?id=NombreDelModulo)--------
if (!empty($_GET['id'])){						// Si existe "id" solicitado por "GET"
   	$modulo = $_GET['id'];						// Toma el NombreDelModulo
}else{											// sino
   	$modulo = MODULO_DEFECTO;					// utiliza el módulo por defecto
}
if (empty($conf[$modulo])){						// Busca NombreDelModulo solicitado, si no lo encuentra
    $modulo = MODULO_DEFECTO;				// carga el módulo por defecto
}

//------ Respecto al Layout (en conf.php cada módulo tiene un layout definido)----------
if (empty($conf[$modulo]['layout'])){			// Busca layout del módulo, si no fue declarado
    $conf[$modulo]['layout'] = LAYOUT_DEFECTO;	// entonces utiliza un layout por defecto
}

/******************************************************************** */
/*       Aquí también se pueden incluir Headers y Footers comunes.    */
/******************************************************************** */

//--------- Respecto a los archivos solicitados para cargar (LAYOUT y MODULO)------------
$path_layout = LAYOUT_PATH.'/'.$conf[$modulo]['layout'];	// Crea el path del archivo Layout
$path_modulo = MODULO_PATH.'/'.$conf[$modulo]['archivo'];	// Crea el path del archivo Módulo

//----- Respecto a las variables declaradas en los módulos (Aquí hay sólo una, pueden haber más) ----
$titulo=$conf[$modulo]['titulo'];				// Guarda el "título" de la pagina

/************************* AHORA CARGAMOS LA PÁGINA *********************** */
/*  1° Carga el LAYOUT: include($path_layout)                               */
/*  2° "EN EL LAYOUT" habrá una llamada al módulo: include($path_modulo)    */
/*  3° "EN EL MÓDULO", si éste requiere conexión a la DB entonces           */
/*     llamará a dicho archivo, por ejemplo: include(conex.php)             */
/************************************************************************** */

if (file_exists($path_layout)){					// Si existe el archivo de layout
	include( $path_layout );					// lo carga (..Y SE CARGA LA PÁGINA )
}else{											// sino, si falla, intenta cargar el módulo
	if (file_exists( $path_modulo )){			// si lo encuentra
		include( $path_modulo );				// lo carga.
	}else{										// sino, avisa que no existe, muestra mensaje
		die('Error al cargar el módulo <b>'.$modulo.'</b>');
	}
}
?>