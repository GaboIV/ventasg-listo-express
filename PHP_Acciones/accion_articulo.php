<?php 
	include("../conexion.php");

	$precio_totalisimo = 0;
	$temp_subtotal_12 = 0;
	$cantidad_inicial = "1";
	$codigo = $_GET["cod"];

	if ($codigo[0] == "2" and $codigo[1] == "3") {
		$cantidad_inicial = $codigo[7].$codigo[8].".".$codigo[9].$codigo[10].$codigo[11];
		$codigo = $codigo[2].$codigo[3].$codigo[4].$codigo[5].$codigo[6];
	}

	$serial = $_GET["serial"];
	$fecha_actual = date("Y-m-d h:i:s");

	$con_0 = "SELECT * FROM sesion_temp WHERE serial_s = '$serial'";
	$ex_con_0 = $conexion->query($con_0);
	$num_ex_con_0 = $ex_con_0->num_rows;

	if ($num_ex_con_0 == "0") {
		$con_0_1 = "INSERT INTO sesion_temp (serial_s, descripcion, creacion, modificado, estatus) VALUES ('$serial','Factura sin procesar','$fecha_actual','$fecha_actual','1')";
		
		if ($ex_con_2 = $conexion->query($con_0_1)) {
			$id_sesion = $conexion->insert_id;
		}
	} else {
		$re_ex_con_0 = $ex_con_0->fetch_assoc();			            
		$id_sesion = $re_ex_con_0["id_sesion_temp"];
	}

	if ($id_sesion > 0) {
		$con_1 = "SELECT * FROM productos_sesion_temp WHERE id_sesion_temp = '$id_sesion'";
		$ex_con_1 = $conexion->query($con_1);
		$num_ex_con_1 = $ex_con_1->num_rows;

		if ($num_ex_con_1 == "0") {
			$con_2 = "SELECT * FROM articulos WHERE codigo_unico = '$codigo'";
			$ex_con_2 = $conexion->query($con_2);
			$num_ex_con_2 = $ex_con_2->num_rows;

			if ($num_ex_con_2 == "1") {
				$reg_con_2 = $ex_con_2->fetch_assoc();
				$precio = $reg_con_2["precio_actual"];
				$descripcion = $reg_con_2["descripcion"];

				$con_2 = "INSERT INTO productos_sesion_temp (id_sesion_temp, codigo, cantidad, precio) VALUES ('$id_sesion','$codigo','$cantidad_inicial','$precio')";
				if ($ex_con_2 = $conexion->query($con_2)) {
					
				}
			}
		} else {			
			$con_3 = "SELECT * FROM productos_sesion_temp WHERE codigo = '$codigo' AND id_sesion_temp='$id_sesion'";
			$ex_con_3 = $conexion->query($con_3);
			$num_ex_con_3 = $ex_con_3->num_rows;

			if ($num_ex_con_3 == "0") {
				$con_2 = "SELECT * FROM articulos WHERE codigo_unico = '$codigo'";
				$ex_con_2 = $conexion->query($con_2);
				$num_ex_con_2 = $ex_con_2->num_rows;

				if ($num_ex_con_2 == "1") {
					$reg_con_2 = $ex_con_2->fetch_assoc();
					$precio = $reg_con_2["precio_actual"];
					$descripcion = $reg_con_2["descripcion"];

					$con_5 = "INSERT INTO productos_sesion_temp (id_sesion_temp, codigo, cantidad, precio) VALUES ('$id_sesion','$codigo','$cantidad_inicial','$precio')";
					if ($ex_con_5 = $conexion->query($con_5)) {
						
					}
				}
			} else {
				if (isset($_GET["cantidad"])) {
					$nueva_cantidad = $_GET["cantidad"];
					$reg_con_3 = $ex_con_3->fetch_assoc();
					$id_p_s_t = $reg_con_3["id_p_s_t"];

					if ($nueva_cantidad == "0") {
						$con_7 = "DELETE FROM productos_sesion_temp WHERE id_p_s_t='$id_p_s_t'";
						if ($ex_con_7 = $conexion->query($con_7)) {  }
					} else {
						$con_7 = "UPDATE productos_sesion_temp SET cantidad='$nueva_cantidad' WHERE id_p_s_t='$id_p_s_t'";
						if ($ex_con_7 = $conexion->query($con_7)) {  }
					}				

				} else {
					$reg_con_3 = $ex_con_3->fetch_assoc();				
					$cantidad_3 = $reg_con_3["cantidad"];
					$id_p_s_t = $reg_con_3["id_p_s_t"];

					$nueva_cantidad = $cantidad_3 + $cantidad_inicial;

					$con_7 = "UPDATE productos_sesion_temp SET cantidad='$nueva_cantidad' WHERE id_p_s_t='$id_p_s_t'";

					if ($ex_con_7 = $conexion->query($con_7)) {
						
					}
				}				
			}		
		}
	}

	$con_6 = "SELECT * FROM productos_sesion_temp WHERE id_sesion_temp = '$id_sesion'";
	$ex_con_6 = $conexion->query($con_6);

	echo "<script type='text/javascript'>window.parent.$('#productos_factura').html('');</script>";

	while ($reg_con_6 = $ex_con_6->fetch_assoc()) {
		$codigo_p = $reg_con_6["codigo"];
		$precio_p = $reg_con_6["precio"];			
		$cantidad_p = $reg_con_6["cantidad"];
		$cantidad_ori = $reg_con_6["cantidad"];
		$cantidades = explode(".", $cantidad_p);

		if ($cantidades[1] > 0) {
			$cantidad_p = $cantidades[0].",".$cantidades[1];
		} else {
			$cantidad_p = $cantidades[0];
			if ($cantidad_p < 10) {
				$cantidad_p = "0".$cantidad_p;
			}
		}

		$precio_sub_total = $cantidad_ori * $precio_p;

		$subprecio = $precio_p / 1.12;
		$subprecio = number_format($subprecio, 2, ',', '.');

		$subprecio_c_12 = $precio_sub_total / 1.12; 
		$subprecio_c = number_format($subprecio_c_12, 2, ',', '.');

		$precio_p = number_format($precio_p, 2, ',', '.');

		$precio_totalisimo = $precio_totalisimo + $precio_sub_total;

		$precio_total_sin_iva = $temp_subtotal_12 + $subprecio_c_12;		

		$subtotal_iva = $precio_total_sin_iva * 0.12;
		

		$precio_sub = number_format($precio_sub_total, 2, ',', '.');

		$con_4 = "SELECT * FROM articulos WHERE codigo_unico = '$codigo_p'";
		$ex_con_4 = $conexion->query($con_4);
		$reg_con_4 = $ex_con_4->fetch_assoc();

		$descripcion_p = $reg_con_4["descripcion"];	

		echo "
			<div class='articulo_a_t'>
				<div class='aat b_a_t_cant' id='$cantidad_p!$codigo_p'>
					<div class='aatc_1' id='$codigo_p!cant'>
						<b>$cantidad_p</b>
					</div><div class='aatc_2'>
						<b>und.</b>
					</div>
				</div><div class='aat b_a_t_descp'>
					<div class='subtitulo_p'>$codigo_p</div>
					<b>$descripcion_p</b>
				</div><div class='aat b_a_t_precio'>
					<div class='subtitulo_p'>$cantidad_p x $precio_p</div>
					<b>Bs. $precio_sub</b>
				</div>
			</div>";

		echo "<script type='text/javascript'>";
		echo "window.parent.$('#productos_factura').append('<div class=\'cant_fact\'>» $cantidad_p x Bs. $subprecio</div><div class=\'prod_fact\'>$descripcion_p</div><div class=\'precio_fact\'><span>Bs.</span> $subprecio_c</div>');";
		echo "window.parent.$('#subtotal_sin_iva').html('$precio_total_sin_iva');";
		echo "window.parent.$('#subtotal_solo_iva').html('$subtotal_iva');";
		echo "window.parent.$('#total_factura').html('$precio_totalisimo');";
		echo "</script>";

	}

	$precio_totalisimo = number_format($precio_totalisimo, 2, ',', '.');
	$precio_total_sin_iva = number_format($precio_total_sin_iva, 2, ',', '.');
	$subtotal_iva = number_format($subtotal_iva, 2, ',', '.');

	$precio_totalisimo = "<span>Bs.</span> ".$precio_totalisimo;
	echo "<script type='text/javascript'>window.parent.$('#precio_totlal2').html('$precio_totalisimo');</script>";
	echo "<script type='text/javascript'>window.parent.$('#muestra_carga').html('');</script>";

	echo "<script type='text/javascript'>";
		echo "window.parent.$('#subtotal_sin_iva').html('Bs. $precio_total_sin_iva');";
		echo "window.parent.$('#subtotal_solo_iva').html('Bs. $subtotal_iva');";
		echo "window.parent.$('#total_factura').html('$precio_totalisimo');";
		echo "window.parent.$('#total_pagado').html('$precio_totalisimo');";
	echo "</script>";

?>

<script type="text/javascript">

	$(".b_a_t_cant").click(function() {		

		id_input = this.id;
		var id_producto = id_input.split("!"); 

		$("#input_cant").val(id_producto[1]);
		$("#modificar_numero").val(id_producto[0]);

		window.parent.$('#fixed-bar').fadeIn(300);
		window.parent.$('#cambio_cantidad').fadeIn(300);

		$("#modificar_numero").focus();
		$("#modificar_numero").select();
	});

</script>