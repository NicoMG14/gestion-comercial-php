<?php
	/* ******* Este archivo ea para Conexión a la Base de Datos ******** */
	/*  Para conectarse a la Base de Datos necesita primero conectarse   */
	/*  con el servidor, Para esto se requiere la siguiente información: */
	/* ***************************************************************** */
	$host="localhost";
	$usuario="root";
	$clave="12345678";
	$nomDB="gestionventaphp";

	/* ********************** Intenta la conexión ********************** */
	/*  La variable $conex guardará información del estado de conexión   */
	/*  y la utilizará cada módulo que requiera conectarse a la Base de  */
	/*  Datos para saber si la conexión fue exitosa o no.                */
	/* ***************************************************************** */
	if (!($link = mysqli_connect($host, $usuario, $clave, $nomDB))){	// si no se pudo conectar
		$conexion="no";													// conex="no"
	}else{																// sino
		$conexion="si";													// conex="si"
	}
	
?>


