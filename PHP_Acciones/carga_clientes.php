<?php 

	include("../conexion.php");

	if ($_GET["cod"] != "") {
		$valor = $_GET["cod"];

		if ($valor[0] == "V" or $valor[0] == "v") {
			$con_0 = "SELECT * FROM pers_natural WHERE cedula = '$valor'";
			$ex_con_0 = $conexion->query($con_0);
			$num_ex_con_0 = $ex_con_0->num_rows;

			if ($num_ex_con_0 > 0) {
				$reg_con_0 = $ex_con_0->fetch_assoc();
				$nombre = $reg_con_0["nombre_completo"];
				$dir = $reg_con_0["direccion"];
				$ci = $reg_con_0["cedula"];
				
				echo "$nombre";
				echo "<script type='text/javascript'>window.parent.$('#control_cliente').val('1');</script>";

				echo "<script type='text/javascript'>";
				echo "window.parent.$('#fact_name').html('$nombre');";
				echo "window.parent.$('#fact_dir').html('$dir');";
				echo "window.parent.$('#fact_ci').html('$ci');";							
				echo "</script>";

			} else {
				echo "$valor";
				if ($valor != "V00000000") {			
					echo "<script type='text/javascript'>window.parent.$('#nombre_cliente').focus();</script>";				

					echo "<script type='text/javascript'>window.parent.$('#fixed-bar').fadeIn(300);</script>";
					echo "<script type='text/javascript'>window.parent.$('#agregar_cliente').fadeIn(300);</script>";

					echo "<script type='text/javascript'>window.parent.$('#ci_cliente').val('$valor');</script>";
				}				
			}
		} elseif ($valor[0] == "J" OR $valor[0] == "j") {
			$con_0 = "SELECT * FROM emp_juridica WHERE rif = '$valor'";
			$ex_con_0 = $conexion->query($con_0);
			$num_ex_con_0 = $ex_con_0->num_rows;

			if ($num_ex_con_0 > 0) {
				$reg_con_0 = $ex_con_0->fetch_assoc();
				$nombre = $reg_con_0["razon_social"];
				$dir = $reg_con_0["direccion"];
				$ci = $reg_con_0["rif"];
				
				echo "$nombre";
				echo "<script type='text/javascript'>window.parent.$('#control_cliente').val('1');</script>";

				echo "<script type='text/javascript'>";
				echo "window.parent.$('#fact_name').html('$nombre');";
				echo "window.parent.$('#fact_dir').html('$dir');";
				echo "window.parent.$('#fact_ci').html('$ci');";
				echo "window.parent.$('#fact_forma').html('DE CONTADO');";
				echo "window.parent.$('#fact_vend').html('CAJA 1 TURNO 1');";
				echo "</script>";
			} else {
				echo "<script type='text/javascript'>window.parent.$('#fixed-bar').fadeIn(300);</script>";
				echo "<script type='text/javascript'>window.parent.$('#agregar_cliente').fadeIn(300);</script>";

				echo "<script type='text/javascript'>window.parent.$('#ci_cliente').val('$valor');</script>";
				echo "<script type='text/javascript'>window.parent.$('#nombre_cliente').focus();</script>";				
			}
		}
	} else {
		echo "<script type='text/javascript'>window.parent.$('#fixed-bar').fadeIn(300);</script>";
		echo "<script type='text/javascript'>window.parent.$('#agregar_cliente').fadeIn(300);</script>";
		
		echo "<script type='text/javascript'>window.parent.$('#ci_cliente').val('$valor');</script>";
		echo "<script type='text/javascript'>window.parent.$('#ci_cliente').focus();</script>";
	}

 ?>