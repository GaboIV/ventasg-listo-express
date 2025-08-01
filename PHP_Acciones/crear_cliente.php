<?php 

	include("../conexion.php");

	$ci = $_POST["ci_cliente"];
	$nombre = $_POST["nombre_cliente"];
	$dir = $_POST["direccion_client"];
	$tlf = $_POST["telefono_client"];
	$email = $_POST["email_client"];
	$credito = $_POST["limit_cliente"];

	if ($ci[0] == "V" OR $ci[0] == "v") {
		$consulta = "SELECT * FROM pers_natural WHERE cedula='$ci'";
		$ejecutar_consulta = $conexion->query($consulta);
		$num_regs = $ejecutar_consulta->num_rows;

		if($num_regs == 0){	   

			$consulta = "INSERT INTO pers_natural (cedula, nombre_completo, telefono, correo, direccion, limite) VALUES ('$ci','$nombre','$tlf','$email','$dir','$credito')";
			$ejecutar_consulta = $conexion->query($consulta);		

			if($ejecutar_consulta){

				echo "<script type='text/javascript'>";
				echo "window.parent.$('#fact_name').html('$nombre');";
				echo "window.parent.$('#fact_dir').html('$dir');";
				echo "window.parent.$('#fact_ci').html('$ci');";
				echo "window.parent.$('#fact_forma').html('DE CONTADO');";
				echo "window.parent.$('#fact_vend').html('CAJA 1 TURNO 1');";
				echo "</script>";

				echo "<script type='text/javascript'>window.parent.$('#name_cliente').html('$nombre');";
				echo "window.parent.$('#nombre_cliente').val('');";
				echo "window.parent.$('#direccion_client').val('');";
				echo "window.parent.$('#telefono_client').val('');";
				echo "window.parent.$('#email_client').val('');";
				echo "window.parent.$('#limite_client').val('');";
				echo "window.parent.$('.credito_extra').hide();";
				echo "window.parent.$('.credito_extra').hide();";
				echo "window.parent.$('#inactivo').click();</script>";

				echo "<script type='text/javascript'>window.parent.$('#agregar_cliente').fadeOut(200);";
				echo "window.parent.$('#fixed-bar').fadeOut(250);</script>";

				
			}		
		}
	} elseif ($ci[0] == "j" OR $ci[0] == "J") {
		$consulta = "SELECT * FROM emp_juridica WHERE rif='$ci'";
		$ejecutar_consulta = $conexion->query($consulta);
		$num_regs = $ejecutar_consulta->num_rows;

		if($num_regs == 0){	   

			$consulta = "INSERT INTO emp_juridica (razon_social, rif, telefono, correo, direccion, limite) VALUES ('$nombre','$ci','$tlf','$email','$dir','$credito')";
			$ejecutar_consulta = $conexion->query($consulta);		

			if($ejecutar_consulta){

				echo "<script type='text/javascript'>";
				echo "window.parent.$('#fact_name').html('$nombre');";
				echo "window.parent.$('#fact_dir').html('$dir');";
				echo "window.parent.$('#fact_ci').html('$ci');";
				echo "window.parent.$('#fact_forma').html('DE CONTADO');";
				echo "window.parent.$('#fact_vend').html('CAJA 1 TURNO 1');";
				echo "</script>";

				echo "<script type='text/javascript'>window.parent.$('#name_cliente').html('$nombre');";
				echo "window.parent.$('#nombre_cliente').val('');";
				echo "window.parent.$('#direccion_client').val('');";
				echo "window.parent.$('#telefono_client').val('');";
				echo "window.parent.$('#email_client').val('');";
				echo "window.parent.$('#limite_client').val('');";
				echo "window.parent.$('.credito_extra').hide();";
				echo "window.parent.$('.credito_extra').hide();";
				echo "window.parent.$('#inactivo').click();</script>";

				echo "<script type='text/javascript'>window.parent.$('#agregar_cliente').fadeOut(200);";
				echo "window.parent.$('#fixed-bar').fadeOut(250);</script>";
			}
		}
	}
 ?>