<html>
<head>
	<?php 
		ini_set('max_execution_time', 300); 
		//300 seconds = 5 minutes
	    /*require_once("conexion_regs.php");
	    $consulta = "INSERT INTO regs (utc, anio, mes,dia, hora, minuto,segundo, ip, navegador, pagina) VALUES ('".date('U')."','".date('Y')."','".date('m')."','".date('d')."','".date('H')."','".date('i')."','".date('s')."','".$_SERVER['REMOTE_ADDR']."','".$_SERVER['HTTP_USER_AGENT']."','".$_SERVER['REQUEST_URI']."')";
	    $ejecutar_consulta = $regs_cox->query($consulta);    
	    mysqli_close($regs_cox);*/
	    require_once("conexion.php");
	    $mes = date("M");
	    if ($mes == "Apr") { $mes = "ABR"; }
	    $serial = substr(md5(rand()),0,10);
	    $dia = date("d");
	    session_start();
	    $descripcion_user = $_SESSION["descripcion_user"];
	    $usuario_sistema = $_SESSION["usuario"];
	?>
	<link rel="stylesheet" href="css/font-awesome.min.css">

	<link rel="shortcut icon" href="imagen/icon/icon2.png" />
	<meta http-equiv="Content-type" content="text/html;charset=UTF-8">
	<meta charset='utf-8' />
	<script src="js/jquery.js"></script>

	<link href="css/main.css" media="all" rel="stylesheet" />
	<title>Software G</title>
	<script type="text/javascript">
		$(document).ready(function() {
			$(document).ready(function() {
				$('select').material_select();
			});			
			// Crea la función que actualizará la capa #hora-servidor
			jClock = function(jDate, jHora, jMin, jSec, jAmp) { $("#hora_local").html(jHora + ':' + jMin + ':' + jSec +" "+ jAmp+""); }

			// Obtiene los valores de la fecha, hora, minutos y segundos del servidor
			var jDate = '<?=date('d/m/Y')?>';
			var jHora = '<?=date('g')?>';
			var jMin = '<?=date('i')?>';
			var jSec = '<?=date('s')?>';
			var jAmp = '<?=date('A')?>';

			// Actualiza la capa #hora-servidor
			jClock(jDate, jHora,jMin,jSec,jAmp);

			// Crea un intervalo cada 1000ms (1s)
			var jClockInterval = setInterval(function(){
				jSec++;
				
				if (jSec >= 60) { jMin++;
					if (jMin >= 60) { jHora++;
						if (jHora > 12) { jHora = '1'; if (jAmp == "AM") {jAmp = "PM"} else {jAmp = "AM"};} else if (jHora < 10) { jHora = '0'+jHora; }
						jMin = '00';
					} else if (jMin < 10) { jMin = '0'+jMin; }
					jSec = '00';
				} else if (jSec < 10) { jSec = '0'+jSec; }

				jClock(jDate, jHora,jMin,jSec, jAmp);
			}, 1000);
		});
	</script>
</head>
<iframe src="" id="iframe_content" name="iframe_content" style="display: none;"></iframe>
<body>
	<iframe src="" id="iframe_content" name="iframe_content" style="display: none;"></iframe>
<div id="respuesta"></div>
<input type="hidden" id="serial_id" value="<?php echo $serial ?>">
<div class="i_cabzra">
	<div class="divs i_c_fecha">
		<div class="i_c_f_mes"><?php echo $mes ?></div>
		<div class="i_c_f_dia"><?php echo $dia ?></div>
	</div><div class="divs i_c_hora" id="hora_local">
		12:36:03 p.m.
	</div><div class="divs i_c_central">
		Tareas
	</div><div class="divs i_c_usuario">
		<b><?php echo $usuario_sistema ?></b>
	</div>
</div>
<div class="i_cuerpo">
	<div class="capa i_c_lateral1">
		<div class="i_c_l_menu" id="totalizar_fact">
			<i class="fa fa-shopping-cart" aria-hidden="true"></i>
			<span>TOTALIZAR</span>
		</div>
		<div class="i_c_l_menu">
			<i class="fa fa-times" aria-hidden="true"></i>
			<span>ANULAR</span>
		</div>
	</div><div class="capa i_c_venta">
		<div class="i_c_v_cliente_op">
			<div class="parte1">
				<input type="text" class="input_cliente" id="input_cliente" value="V00000000" style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();">
				<div class="btn_buscr_cl" id="buscar_client">
					<i class="fa fa-search" aria-hidden="true"></i>
				</div>
				<div class="name_cliente" id="name_cliente">CONSUMIDOR FINAL</div>
			</div><div class="parte2" id="precio_totlal2">
				<b><span>Bs.</span> 0,00</b>
			</div>
		</div>
		<div class="i_c_v_cod_barra">
			<input type="text" id="cod_producto" class="in_cod_barra" placeholder="Código de artículo" style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();">
		</div>
		<div class="articulos_todos">
			<div class="banda_a_t">
				<div class="bat b_a_t_cant">
					Cant.
				</div><div class="bat b_a_t_descp">
					Descripción
				</div><div class="bat b_a_t_precio">
					Precio
				</div>
			</div>
			<div id="articulos_agregados">
				
			</div>	
			<div id="muestra_carga">...</div>
		</div>	
	</div><div class="capa i_c_crapida">
		<div class="primera_barra_cr">

		</div>
		<div class="banda_a_t banda_crapido">			
			Productos rápidos			
		</div>
		<div class="control_prod_cu">
			<?php 

				$con_1 = "SELECT * FROM prod_caja_exh WHERE estatus = '1' ORDER BY orden ASC";
				$ex_con_1 = $conexion->query($con_1);
				$num_ex_con_1 = $ex_con_1->num_rows;

				if ($num_ex_con_1 == "0") {
					echo "No hay es nada";
				} else {
					while ($re_ex_con_1 = $ex_con_1->fetch_assoc()) {
						$id_art_exh = $re_ex_con_1["id_producto"];
						
						$con_2 = "SELECT * FROM articulos WHERE codigo_unico = '$id_art_exh'";
						$ex_con_2 = $conexion->query($con_2);
						$num_ex_con_2 = $ex_con_2->num_rows;

						if ($num_ex_con_2 > 0) {
							$re_ex_con_2 = $ex_con_2->fetch_assoc();

							$descripcion = $re_ex_con_2["descripcion"];

							echo "<div class='panel_prod_cu' id='exh-$id_art_exh'>
										<div class='cuerpo_prod_cu'>
											<img src='imagen/productos/$id_art_exh.jpg' height='100%' >
										</div>
										<div class='texto_prod_cu'>
											$descripcion
										</div>
									</div>";
						}
					}					
				}

			?>
			
		</div>
	</div>
</div>
<div id="fixed-bar">
	<div class="fixed_dv" id="fixed_dv">
		<div class="f_busq">
			<input type="text" id="busq_producto" class="in_cod_barra blue_back" placeholder="Búsqueda de artículos por cualquier parámetro">
		</div>
		<div class="f_tabla" id="panel_resultados">
			<div class="f_t_banda">
				<div class="f_t_codigo">
					Código
				</div><div class="f_t_descripcion">
					Descripción						
				</div><div class="f_t_precio">
					Precio
				</div>
			</div>
			<div class="tabla_articulos" id="tabla_articulos">
				...
			</div>				
		</div>
		<div class="f_botones">
			<div class="btn_cancel" id="btn_cancel">Cancelar</div>
			<div class="btn_accep">Seleccionar</div>
		</div>
	</div>
	<div class="fixed_dv" id="fixed_cl">
		<div class="f_busq">
			<input type="text" id="busq_clientes" class="in_cod_barra blue_back" placeholder="Búsqueda de clientes por cualquier parámetro">
		</div>
		<div class="f_tabla" id="panel_clientes">
			<div class="f_t_banda">
				<div class="f_t_codigo">
					C.I. o RIF
				</div><div class="f_t_descripcion">
					Descripción						
				</div><div class="f_t_precio">
					Crédito
				</div>
			</div>
			<div class="tabla_clientes" id="tabla_clientes">
				...
			</div>				
		</div>
		<div class="f_botones">
			<div class="btn_cancel" id="btn_cancel_cl">Cancelar</div>
			<div class="btn_accep">Seleccionar</div>
		</div>
	</div>
	<div class="cambio_cantidad" id="cambio_cantidad">
		<input type="hidden" value="" id="input_cant">
		<input type="text" class="modificar_numero" id="modificar_numero">
	</div>
	<div class="agregar_cliente" id="agregar_cliente">
		<form name="agregar_cliente_frm" id="agregar_cliente_frm" action="" method="post" enctype="multipart/form-data">
			<input type="hidden" value="<?php echo $serial ?>" name="sesion_id">
			<div class="cada_dato_cliente">
				<div class="titulo_d_cliente" >
					C.I. o R.I.F.:
				</div><input id="ci_cliente" type="text" class="input_d_cliente" name="ci_cliente" readonly="readonly" style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();" >
			</div>
			<div class="cada_dato_cliente">
				<div class="titulo_d_cliente">
					Nombre:
				</div><input id="nombre_cliente" type="text" class="input_d_cliente" name="nombre_cliente" style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();">
			</div>
			<div class="cada_dato_cliente">
				<div class="titulo_d_cliente">
					Dirección:
				</div><input type="text" class="input_d_cliente" name="direccion_client" id="direccion_client" style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();">
			</div>
			<div class="cada_dato_cliente">
				<div class="titulo_d_cliente">
					Teléfono:
				</div><input type="text" class="input_d_cliente" name="telefono_client" id="telefono_client">
			</div>	
			<div class="cada_dato_cliente">
				<div class="titulo_d_cliente">
					E-mail:
				</div><input type="text" class="input_d_cliente" name="email_client" id="email_client" style="text-transform: lowercase ;" onkeyup="javascript:this.value=this.value.toLowerCase();">
			</div>
			<div class="cada_dato_cliente">
				<div class="titulo_d_cliente">
					Crédito:
				</div><div class="credito_cliente">
					<div class="cada_check" id="activo">
						<div id="ch_activo" class="check_in"></div>
						<span class="text_check" id="tx_activo">Activo</span>
					</div><div class="cada_check" id="inactivo">
						<div id="ch_inactivo" class="check_in check_select"></div>
						<span class="tx_select" id="tx_inactivo">Inactivo</span>
					</div>
				</div>
			</div>	
			<div class="credito_extra">
				<div class="cada_dato_cliente">
					<div class="titulo_d_cliente">
						Límite crédito:
					</div><input id="limite_client" type="text" class="input_d_cliente" name="limit_cliente">
				</div>	
			</div>
			<div class="f_botones">
				<div class="btn_cancel" id="btn_cancel_add">Cancelar</div>
				<div class="btn_accep" id="btn_guardar_client">Guardar</div>
			</div>		
		</form>
	</div>
	<div class="formato_factura" id="formato_factura">
		<header>
			<span class="bold_fact">SENIAT</span>
			<span>J-40349718-4</span>
			<span>LISTO EXPRESS, C.A.</span>
			<span>AV. JOSÉ ANTONIO ANZOÁTEGUI, LOCAL GALPÓN</span>
			<span>COMERCIAL NRO. A-H, SECTOR VIENTO FRESCO</span>
			<span>ANACO, EDO. ANZOÁTEGUI</span>
			<span>TELF: 0282-4226494</span>
		</header>
		<div class="header2">
			<div class="h3_h2">Cliente: </div><div class="cont_h2" id="fact_name">CONSUMIDOR FINAL</div>
			<div class="h3_h2">Dirección: </div><div class="cont_h2" id="fact_dir">ANACO, EDO. ANZOÁTEGUI</div>
			<div class="h3_h2">C.I./R.I.F.: </div><div class="cont_h2" id="fact_ci">V-00.000.000</div>
			<div class="h3_h2">Tipo pago: </div><div class="cont_h2" id="fact_forma">DE CONTADO</div>
			<div class="h3_h2">Vendedor: </div><div class="cont_h2" id="fact_vend"><?php echo $descripcion_user ?></div>
		</div>
		<div class="titulo_factura">FACTURA</div>
		<div class="header3">
			<div>
				FACTURA
			</div><div class="leftin">
				0000587
			</div><div>
				FECHA: 16-04-2017
			</div><div class="leftin">
				HORA: 08:23 pm.
			</div>
		</div>
		<div class="division_factura">-------------------------------------------</div>
		<div class="productos_factura" id="productos_factura">
			
		</div>
		<div class="division_factura">-------------------------------------------</div>
		<div class="subtotal_factura">
			<div>
				BI G (12,00%)
			</div><div class="leftin" id="subtotal_sin_iva">
				Bs. 1.553,57
			</div><div>
				IVA G (12,00%)
			</div><div class="leftin" id="subtotal_solo_iva">
				Bs. 186,43
			</div>
		</div>
		<div class="division_factura">-------------------------------------------</div>
		<div class="footer_factura">
			<div class="bold_fact">
				TOTAL
			</div><div class="leftin bold_fact" id="total_factura">
				Bs. 1.740,00
			</div><div>
				Efectivo
			</div><div class="leftin" id="total_pagado">
				Bs. 1.740,00
			</div><div>
				MH
			</div><div class="leftin">
				Z1B8037821
			</div>
		</div>
	</div>
</div>
<div id="fixed-clave">
	<div class="agregar_cliente" id="autorizar_cliente">
		<div class="cada_dato_cliente panel_autorizado">
			<!-- <input type="text" id="concepto_aut"><br>		 -->
			<div class="titulo_d_cliente">
				Autorización
			</div><div class="titulo_d_cliente persona_autorizado">
				GABRIEL CARABALLO
			</div><input type="password" class="input_d_cliente" id="clave_autoriza">
		</div>
	</div>
</div>
</body>
</html>

<script type="text/javascript" src="js/funciones.js"></script>