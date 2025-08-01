<html>
<head>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/materialize.min.css">
	<link rel="shortcut icon" href="imagen/icon/icon2.png" />
	<meta http-equiv="Content-type" content="text/html;charset=UTF-8">
	<meta charset='utf-8' />
	<script src="js/jquery.js"></script>
	<script src="js/materialize.min.js"></script>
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
	<div class="inicio_sesion z-depth-4">	
	<img src="imagen/icon/icon2.png" width=40px>
	<div class="inicio_titulo">Software G <br> Inicio de sesión</div>
		<form style="text-align: center;" name="sesion_datos" id="sesion_datos" action="" method="post" enctype="multipart/form-data" autocomplete="off">
			<div class="row central_sesion" >
				<div class="input-field col s12">
					<select name="slc_modulo">						
						<option value="1">Administrativo</option>
						<option value="2">Apertura de Caja</option>
						<option value="3">Apertura de Comandas</option>
					</select>
					<label>Selección de módulo a iniciar</label>
				</div>
				<div class="input-field col s12" >
					<input id="usuario_txt" name="usuario_txt" type="text" class="validate" autocomplete="off">
					<label for="usuario_txt">Usuario</label>
				</div>
				<div class="input-field col s12">
					<input id="password_pwd" name="password_pwd" type="password" class="validate" autocomplete="off">
					<label for="password_pwd">Contraseña</label>
				</div>
			</div>			
		</form>
		<div class="foot_sesion">
			<button class="btn waves-effect waves-light blue darken-1" type="submit" name="action" id="boton_sesion">Entrar &nbsp;
				<i class="fa fa-angle-right" aria-hidden="true"></i>
			</button>
		</div>		
	</div>	
	<div class="mensaje_sesion z-depth-4" id="mensaje_sesion">
		<ul class="collection">
			<li class="collection-item avatar">
				<img src="imagen/icon/logo-1024.jpg" alt="" class="circle">
				<span class="title">Error al iniciar sesión:</span>
				<p id="mensajero">
					<b>Usuario no encontrado en base de datos.</b>				
				</p>
				<a href="#!" class="secondary-content"><i class="fa fa-window-close" aria-hidden="true"></i></a>
			</li>    
	    </ul>
    </div>
</body>
</html>

<script type="text/javascript" src="js/funciones.js"></script>