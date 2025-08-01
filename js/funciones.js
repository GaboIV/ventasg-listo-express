
	$(document).ready(inicio_etq)
		function inicio_etq(){

		$("#cod_producto").focus();
		$("#usuario_txt").val("");

		$("#cod_producto").keypress(function(e) {
			if(e.which == 13) {
				var valor_cod = this.value;					
				this.value= "";

				if (valor_cod != "") {
					$("#muestra_carga").html("<img src='imagen/default.svg'>");
					var serial = $("#serial_id").val();
					$("#articulos_agregados").load("PHP_Acciones/accion_articulo.php?cod="+valor_cod+"&serial="+serial+"&cant=1&precio=1");
				};

				if (valor_cod == "") {
					$("#fixed-bar").fadeIn(300);
					$("#fixed_dv").fadeIn(300);
					$("#busq_producto").focus();
					$("#busq_producto").select();
				};
			}
		});

		function formular_form(valor, atributo, forma, iframe){
			form=eval("document."+forma);
			var action=form.action;
			form.target=iframe;
			form.action=atributo+"&extension="+valor;
			form.submit();
			form.target="";
			form.action=action;
		}

		$("#btn_guardar_client").click(function formular(){	
			var valor = "agregar_cliente";
			var atributo = "PHP_Acciones/crear_cliente.php?attr=1";
			var forma = "agregar_cliente_frm";
			var iframe = "iframe_content";

			formular_form(valor,atributo,forma,iframe);		
		});

		$("#boton_sesion").click(function formular(){	
			var valor = "enlazar";
			var atributo = "PHP_Acciones/enlazar_paginas.php?attr=1";
			var forma = "sesion_datos";
			var iframe = "iframe_content";
			
			formular_form(valor,atributo,forma,iframe);
		});

		$("#busq_producto").keypress(function(e) {
			if(e.which == 13) {
				var valor_cod = this.value;	

				$("#tabla_articulos").html("<img src='imagen/default.svg'>")

				if (valor_cod != "") {	
					valor_cod = $.trim(valor_cod);
	            	valor_cod = valor_cod.replace(/\s/g,"!"); 
	            	var serial = $("#serial_id").val();
	            };
				
				$("#tabla_articulos").load("PHP_Acciones/busqueda_articulo.php?criterio="+valor_cod+"&serial="+serial);
			}
		});

		$("#busq_clientes").keypress(function(e) {
			if(e.which == 13) {
				var valor_cod = this.value;	

				$("#tabla_clientes").html("<img src='imagen/default.svg'>")

				if (valor_cod != "") {	
					valor_cod = $.trim(valor_cod);
	            	valor_cod = valor_cod.replace(/\s/g,"!"); 
	            	var serial = $("#serial_id").val();
	            };
				
				$("#tabla_clientes").load("PHP_Acciones/busqueda_clientes.php?criterio="+valor_cod+"&serial="+serial);
			}
		});

		$("#input_cliente").keypress(function(e) {
			if(e.which == 13) {
				var valor_cod = this.value;

				if (valor_cod == "" || valor_cod == "V00000000") {
					$("#fixed-bar").fadeIn(300);
					$("#fixed_cl").fadeIn(300);
					$("#busq_producto").focus();
					$("#busq_producto").select();
				} else {
					$("#input_cliente").blur();
					verificar_cliente(valor_input);
				}
			}
		});

		$("#input_cliente").change(function(){
				var valor_input = this.value;
				verificar_cliente(valor_input);
		})

		$("#input_cliente").click(function(){
			$("#input_cliente").focus();
			$("#input_cliente").select();
		})

		$("#buscar_client").click(function(){
			$("#fixed-bar").fadeIn(300);
			$("#fixed_cl").fadeIn(300);
			
			$("#busq_clientes").focus();
			$("#busq_clientes").select();
		});

		$("#modificar_numero").keypress(function(e) {
			if(e.which == 13) {
				var valor_cantidad = this.value;	
				$("#muestra_carga").html("<img src='imagen/default.svg'>");
				var id_cantidad = $("#input_cant").val();
				
				var serial = $("#serial_id").val();

				$("#articulos_agregados").load("PHP_Acciones/accion_articulo.php?cod="+id_cantidad+"&serial="+serial+"&cantidad="+valor_cantidad);

				$("#fixed-bar").fadeOut(300);
				$("#fixed_dv").fadeOut(300);
				$("#cambio_cantidad").fadeOut(300);
				$("#cod_producto").focus();
				$("#cod_producto").select();				
			}
		});

		$("#btn_cancel").click(function() {
			$("#fixed-bar").fadeOut(300);
			$("#fixed_dv").fadeOut(300);
			$("#cod_producto").focus();
		});

		$("#btn_cancel_cl").click(function() {
			$("#fixed-bar").fadeOut(300);
			$("#fixed_cl").fadeOut(300);
			$("#input_cliente").val("V00000000");
			$("#name_cliente").html("CONSUMIDOR FINAL");
			$("#cod_producto").focus();
		});

		$("#cod_producto").dblclick(function() {
			$("#fixed-bar").fadeIn(300);
			$("#fixed_dv").fadeIn(300);
			$("#busq_producto").focus();
			$("#busq_producto").select();
		});	

		function verificar_cliente(cliente) {	
			$("#nombre_cliente").focus();
			$("#name_cliente").html("<img src='imagen/default.svg'>");
			valor_input = cliente;							
			var serial = $("#serial_id").val();
			$("#name_cliente").load("PHP_Acciones/carga_clientes.php?cod="+valor_input+"&serial="+serial);
		}

		$(".cada_check").click(function() {
			$(".check_in").attr('class', 'check_in');
			$(".cada_check span").attr('class', 'text_check');
			var id_ch = this.id;			

			if (id_ch == "activo") {
				$("#concepto_aut").val("expandir_reg_credito");
				$("#fixed-clave").fadeIn(300);
				$("#autorizar_cliente").fadeIn(300);
				$("#clave_autoriza").focus();
				$("#clave_autoriza").val("");
			} else {
				$("#ch_inactivo").attr('class', 'check_in check_select');
				$("#tx_inactivo").attr('class', 'tx_select');
			};
		});	

		$("#clave_autoriza").keypress(function(e) {
			if(e.which == 13) {
				var clave = this.value;

				$("#fixed-clave").fadeOut(300);
				$("#autorizar_cliente").fadeOut(300);

				if (clave == "2523") {
					$(".credito_extra").show(300);
					$("#ch_activo").attr('class', 'check_in check_select');
					$("#tx_activo").attr('class', 'tx_select');					
					$("#limite_client").focus();
					$("#limite_client").select();
				} else {
					$("#ch_inactivo").attr('class', 'check_in check_select');
					$("#tx_inactivo").attr('class', 'tx_select');
				};
			}
		});

		$("#nombre_cliente").keypress(function(e) {
			if(e.which == 13) {
				$("#direccion_client").focus();
				$("#direccion_client").select();
			}
		});	

		$("#direccion_client").keypress(function(e) {
			if(e.which == 13) {
				$("#telefono_client").focus();
				$("#telefono_client").select();
			}
		});

		$("#telefono_client").keypress(function(e) {
			if(e.which == 13) {
				$("#email_client").focus();
				$("#email_client").select();
			}
		});

		$("#email_client").keypress(function(e) {
			if(e.which == 13) {
				$("#btn_guardar_client").click();				
			}
		});

		$("#totalizar_fact").click(function() {
			$("#fixed-bar").fadeIn(300);
			$("#formato_factura").fadeIn(300);
		});

		$("#btn_cancel_add").click(function() {
			$("#agregar_cliente").fadeOut(300);
			$("#fixed-bar").fadeOut(300);
			$("#input_cliente").val("V00000000");
			$("#name_cliente").html("CONSUMIDOR FINAL");
		});

		$("#password_pwd").keypress(function(e) {
			if(e.which == 13) {
				$("#boton_sesion").click();
			}
		});

		$(".panel_prod_cu").click(function() {
			var valor_cod = this.id;	
			var codigo = valor_cod.split("-");
			var serial = $("#serial_id").val();

			$("#muestra_carga").html("<img src='imagen/default.svg'>");
			$("#articulos_agregados").load("PHP_Acciones/accion_articulo.php?cod="+codigo[1]+"&serial="+serial+"&cant=1&precio=1");
		});

	}