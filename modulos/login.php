<?php
/* *************** Uno de los archivos de Módulo ************************ */
/*  Aquí inicia el módulo tomando variables iniciales para su contenido   */
/*  Puedes crear todos los módulos que sean necesarios, sólo no olvides   */
/*  declararlos en el archivo de configuración ("conf.php")               */
/* ********************************************************************** */
?>
<!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      
      <!-- end header inner -->
      <!-- end header -->
      <!-- banner -->
      <section class="b">
         <div class="row justify-content-center h-100 align-items-center">
			<div class="card border-primary mb-3" align="" style="max-width: 15rem;">
			<div class="card-header">Ingrese datos de usuario</div>
			<div class="card-body">
			<form action="lib/lib_login.php" method="post" name="frmAcceso" id="frmAcceso">
			<div class="form-group">
			<label class="col-form-label mt-4" for="inputDefault"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">DNI:</font></font></label>
			<input type="text" class="form-control" placeholder="Ingrese DNI" id="usuario_dni" name="usuario_dni" required>
			</div>
			<div class="form-group">
			  <label for="exampleInputPassword1" class="form-label mt-4"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Contraseña:</font></font></label>
			  <input type="password" class="form-control" id="usuario_clave" name="usuario_clave" placeholder="Ingrese contraseña" required>
			</div>
			<br>
			<div class="text-center">
			<input type="submit" class="btn btn-success" name="btnIngresar" id="btnIngresar" value="Ingresar">
			</div>
			</form>
			</div>
			</div>
		</div>
      </section>
      <!-- end banner -->
      <!-- about -->
      
      
      <!--  footer -->
      <!-- end footer -->
      <!-- Javascript files-->
