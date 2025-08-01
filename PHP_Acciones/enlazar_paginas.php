<?php 

	include("../conexion.php");

	$usuario = $_POST["usuario_txt"];
	$contrasena = $_POST["password_pwd"];
	$modulo = $_POST["slc_modulo"];

	$consulta="SELECT * FROM usuarios WHERE nombre = '$usuario'";
	$ejecutar_consulta = $conexion->query($consulta);
	$num_regs = $ejecutar_consulta->num_rows; 

	if ($num_regs == "0") {		
		echo "<script type='text/javascript'>";	
			echo "window.parent.$('#mensaje_sesion').fadeIn(1000);";	
			echo "window.parent.$('#mensajero').html('<b>Usuario no encontrado</b>');";
		echo "</script>";
	} else {
		if($registro = $ejecutar_consulta->fetch_assoc()) {
			$opase = $registro["pase"];		
			$nivel_aut = $registro[""];
			if($opase == "$contrasena") {

				$usuario = $registro["nombre"];		
				$descripcion_user = $registro["descripcion"];

	  			session_start();
	  			
	  			$_SESSION['usuario'] = $usuario;
	  			$_SESSION['descripcion_user'] = $descripcion_user;

	  			echo "<script type='text/javascript'>";	
					echo "window.top.location.href = '../all_caja.php'";
				echo "</script>";	
		
				
	 	} else {
	 		echo "<script type='text/javascript'>";	
				echo "window.parent.$('#mensaje_sesion').fadeIn(1000);";	
				echo "window.parent.$('#mensajero').html('<b>Error al autenticar el usuario</b>');";
			echo "</script>";	 			
			}
		}

	}
	
?>
