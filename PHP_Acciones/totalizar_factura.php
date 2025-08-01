<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style type="text/css">
		body { margin: 0 auto; }

		.formato_factura { display: ; background: white; width: 50mm; font-size: 0.68em; padding: 0px; }

		.formato_factura header span { display: block; text-align: center; }

		.formato_factura .header2 { margin-top: 5px; font-size: 0.95em; } 
		.formato_factura .header2 div { display: inline-block; text-align: left; vertical-align: top; }
		.formato_factura .header2 .h3_h2 { width: 25%; }
		.formato_factura .header2 .cont_h2 { width: 75%; }

		.titulo_factura { font-size: 1.18em; font-weight: bold; padding: 5px 0; }

		.formato_factura .header3 div { display: inline-block; width: 50%; text-align: left; font-weight: bold;}
		.formato_factura .header3 .leftin { text-align: right; }

		.formato_factura .division_factura { font-size: 1em; padding: 2px 0;  }

		.formato_factura .productos_factura div { display: inline-block; text-overflow: ellipsis; overflow: hidden; white-space: nowrap; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; } 

		.formato_factura .productos_factura .cant_fact { display: block; width: 100%; text-align: left; font-size: 0.84em; }
		.formato_factura .productos_factura .prod_fact { width: 70%; text-align: left; padding-left: 0px;}
		.formato_factura .productos_factura .precio_fact { width: 30%; text-align: right; }

		.precio_fact span { font-size: 0.84em; }

		.formato_factura .subtotal_factura div { display: inline-block; width: 50%; text-align: left; }
		.formato_factura .subtotal_factura .leftin { text-align: right; }

		.formato_factura .footer_factura div { display: inline-block; width: 50%; text-align: left; }
		.formato_factura .footer_factura .leftin { text-align: right; }
		.formato_factura .bold_fact { font-weight: bold; font-size: 1.1em;  }
	</style>
</head>
<body>
	<?php $descripcion_user = "SERVIDOR GENERAL" ?>
	<div class="formato_factura" id="formato_factura">
		<header>
			
			<span>J-40349718-4</span>
			<span>LISTO EXPRESS, C.A.</span>
			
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
</body>
</html>