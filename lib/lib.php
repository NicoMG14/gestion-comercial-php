<?php
/* ****** Este archivo es una Librería de Operaciones sobre la Base de Datos ******** */
/*  Primero cargamos el archivo de conexión a la base de datos: "conex.php"           */
/*  de allí vendrá: $conex="si" si la conexión fue exitosa o $conex="no" si falló     */
/*                                                                                    */
/*  Si todo fue bien y $conex="si" Haremos Operaciones con la Base de Datos           */
/*                                                                                    */
/*  INSERT: Recibe datos de un formaulario cuyo name del submit será (name="newreg")  */
/*  UPDATE: Recibe datos de un formaulario cuyo name del submit será (name="editreg") */
/*  DELETE: Recibe datos de un formaulario cuyo name del submit será (name="delreg")  */
/*  Estos datos vienen ocultos via post, por eso se utiliza la variable global $_POST */
/*  que es un array asociativo y trae todos los datos enviados por el formulario      */
/* ********************************************************************************** */
include ("conex.php");							// carga archivo de conexión
if ($conex == "si"){							// si tiene éxito, busca operación a realizar...

	/* ****************************************************************************** */
	/*           Script hacer un INSERT (ALTA en la base de datos)                    */
	/* ****************************************************************************** */
	if (isset($_POST['newreg'])){				// <======= Si en $_POST existe 'newreg'
		$dclave = $_POST['datoclave'];			// Recuperamos datos para hacer un INSERT
		$dtexto = $_POST['datotexto'];
		$dnumero = $_POST['datonumero'];
		//----- Guardamos la consulta sql en una variable y luego la ejecutamos --------
		$sqlAltaReg = "INSERT INTO tabla (campoid,campo2,campo3) VALUES ('$dclave','$dtexto',$dnumero)";
		if (!($sqlAltaRegexe = mysqli_query($link,$sqlAltaReg))){	// si falla, la clave ya existe
			$msg = "La clave del Registro ya existe";       // guarda mensaje de error
		}else{												// sino
			$msg = "Registro Satisfactorio";				// guarda mensaje satisfactorio
		}
		mysqli_close($link);									// cierra la conexión con la DB
		//------ Redireccionamos al modulo_de_retorno llevando por $_GET el mensaje -------
		header("Location: ../?id=modulo_de_retorno&m=$msg");
	}

	/* ****************************************************************************** */
	/*           Script hacer un UPDATE (MODIFICACIÓN en la base de datos)            */
	/* ****************************************************************************** */
	if (isset($_POST['editreg'])){				// <======= Si en $_POST existe 'editreg'
		$dclave = $_POST['datoclave'];			// Recuperamos datos para hacer un UPDATE
		$dtexto = $_POST['datotexto'];
		$dnumero = $_POST['datonumero'];
		//----- Guardamos la consulta sql en una variable y luego la ejecutamos --------
		$CamposEdit="campo2=\"$dtexto\",campo3=$newdato2";	// campos y sus nuevos datos
		$sqlModReg="UPDATE tabla SET $CamposEdit WHERE campoid='$dclave'";
		if (!($sqlModRegexe = mysqli_query($link,$sqlModReg))){	// Si falla, perdió la conexión
			$msg = "No se pudo actualizar el registro, inténtelo más tarde";  	// guarda mensaje de error
		}else{												// sino
			$msg = "Los Datos se Actualizaron con éxito";	// guarda mensaje satisfactorio
		}
		mysqli_close($link);									// cierra la conexión con la DB
		//-------- Redirecciona al modulo_de_retorno llevando por $_GET el mensaje --------
		header("Location: ../?id=modulo_de_retorno&m=$msg");
	}

	/* ****************************************************************************** */
	/*                Script hacer un DELETE (BAJA en la base de datos)               */
	/* ****************************************************************************** */
	if (isset($_POST['delreg'])){				// <======= Si en $_POST existe 'delreg'
		$dclave = $_POST['datoclave'];			// Recuperamos dato_clave para hacer un DELETE
		//----- Guardamos la consulta sql en una variable y luego la ejecutamos --------
		$sqlDelReg = "DELETE FROM tabla WHERE campoid ='$dclave'";
		$sqlDelRegexe = mysqli_query($link,$sqlDelReg);		// Borra el registro
		$msg = "Datos Actualizados";          				// mensaje de ok
		mysqli_close($link);									// cierra la conexión con la DB
		//-------- Redirecciona al modulo_de_retorno llevando por $_GET el mensaje -----
		header("Location: ../?id=modulo_de_retorno&m=$msg");
	}
}else{
	$msg = "Se perdió la conexión con la Base de Datos, Inténtelo más tarde"; // mensaje de Error
	//-------- Redirecciona al modulo_de_retorno llevando por $_GET el mensaje -----
	header("Location: ../?id=modulo_de_retorno&m=$msg");
}
?>