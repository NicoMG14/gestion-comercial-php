<?php
/* ************************************************************************************ */
/*                   Archivo de Configuración de la Aplicación.                         */
/* ************************************************************************************ */
define('MODULO_DEFECTO', 'login');					// módulo por defecto, suele ser 'home'
define('LAYOUT_DEFECTO', 'layout_pagina.php');				// layout por defecto, (incluye extensión.php)
define('LAYOUT_SISTEMA', 'layout_sistema.php');				// layout por defecto, (incluye extensión.php)
define('LAYOUT_DETALLE', 'layout_detalle.php');				// layout por defecto, (incluye extensión.php)
define('MODULO_PATH', realpath('./modulos/'));  	// path a la carpeta de módulos
define('LAYOUT_PATH', realpath('./layouts/'));		// path a la carpeta de layouts

/* ********************* Definición de Módulos y sus variables ************************ */
/*  Aquí se agregarán todos los módulos que sean necesarios indicando:                  */
/*  - Nombre del archivo con su extensión php (ejemplo: 'home.php')                     */
/*  - Título que se mostrará en la pestaña del navegador (ej: Bienvenido al sitio)      */
/*  - Layout en que se mostrará el módulo (si se omite utilizará LAYOUT_DEFECTO)        */
/* ************************************************************************************ */

$conf['login'] = array('archivo' => 'login.php',					// nombre del archivo a cargar
					  'titulo' => 'Inicio',	// título dato que necesia el layout
					  'layout' => LAYOUT_DEFECTO);				// Layout en que se carga este módulo

$conf['producto'] = array('archivo' => 'producto.php',					// nombre del archivo a cargar
					  'titulo' => 'Productos',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

$conf['rubro'] = array('archivo' => 'rubro.php',					// nombre del archivo a cargar
					  'titulo' => 'Rubros',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo


$conf['proveedor'] = array('archivo' => 'proveedor.php',					// nombre del archivo a cargar
					  'titulo' => 'Proveedores',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo


$conf['venta'] = array('archivo' => 'venta.php',					// nombre del archivo a cargar
					  'titulo' => 'Ventas',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

$conf['venta2'] = array('archivo' => 'venta2.php',					// nombre del archivo a cargar
					  'titulo' => 'Ventas',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

$conf['turno'] = array('archivo' => 'turno.php',					// nombre del archivo a cargar
					  'titulo' => 'Turnos',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

$conf['nota'] = array('archivo' => 'nota.php',					// nombre del archivo a cargar
					  'titulo' => 'Notas de Credito',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

// $conf['compra'] = array('archivo' => 'compra.php',					// nombre del archivo a cargar
// 					  'titulo' => 'Compras',	// título dato que necesia el layout
// 					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

$conf['compra'] = array('archivo' => 'pedido.php',					// nombre del archivo a cargar
					  'titulo' => 'Compras',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

$conf['usuario'] = array('archivo' => 'usuario.php',					// nombre del archivo a cargar
					  'titulo' => 'Usuarios',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

$conf['galeria'] = array('archivo' => 'galeria.php',					// nombre del archivo a cargar
					  'titulo' => 'Galeria',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

$conf['configuracion'] = array('archivo' => 'configuracion.php',					// nombre del archivo a cargar
					  'titulo' => 'Configuracion',	// título dato que necesia el layout
					  'layout' => LAYOUT_SISTEMA);				// Layout en que se carga este módulo

$conf['remito'] = array('archivo' => 'remito.php',					// nombre del archivo a cargar
					  'titulo' => 'Ventas',	// título dato que necesia el layout
					  'layout' => LAYOUT_DETALLE);				// Layout en que se carga este módulo

$conf['detallenota'] = array('archivo' => 'detallenota.php',					// nombre del archivo a cargar
					  'titulo' => 'Notas de Credito',	// título dato que necesia el layout
					  'layout' => LAYOUT_DETALLE);				// Layout en que se carga este módulo

$conf['presupuesto'] = array('archivo' => 'presupuesto.php',					// nombre del archivo a cargar
					  'titulo' => 'Presupuesto',	// título dato que necesia el layout
					  'layout' => LAYOUT_DETALLE);				// Layout en que se carga este módulo

/* ******* un link que llame al módulo "home", debe tener el siguiente formato ******** */
/*                          <a href="?id=home">HOME</a>                                 */
/*        (es el formato aplicado en una barra de navegación por ejemplo)               */
/* ************************************************************************************ */
					  
?>