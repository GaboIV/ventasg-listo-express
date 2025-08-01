<?php 

    $criterio = " ";

    require_once("../conexion.php");  

    if (isset($_GET["criterio"])) {
        $criterio1 = $_GET["criterio"];
        $serial = $_GET["serial"];
              
        $txt_criterio = explode("!", $criterio1);  
              
        $criterio = $criterio." WHERE (upper(cedula) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(nombre_completo) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(correo) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(direccion) LIKE upper('%" . $txt_criterio[0] . "%'))"; 

        if (isset($txt_criterio[2])) {
            $criterio = $criterio." AND (upper(cedula) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(nombre_completo) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(correo) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(direccion) LIKE upper('%" . $txt_criterio[0] . "%'))"; 
        }

        if (isset($txt_criterio[3])) {
            $criterio = $criterio." AND (upper(cedula) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(nombre_completo) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(correo) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(direccion) LIKE upper('%" . $txt_criterio[0] . "%'))"; 
        }

        $TAMANO_PAGINA = 100;
        $indice = "1";   
        $inicio = "0"; 

        $consulta = "SELECT * FROM pers_natural ". $criterio . " ORDER BY nombre_completo ";    

        $ejecutar_consulta = $conexion->query($consulta);
        $num_regs = $ejecutar_consulta->num_rows;    
        $total_paginas = ceil($num_regs / $TAMANO_PAGINA);

        $consulta2 = "SELECT * FROM pers_natural ". $criterio . " ORDER BY nombre_completo ASC LIMIT " . $inicio . "," . $TAMANO_PAGINA;

        $ejecutar_paginacion = $conexion->query($consulta2);
        
        while ($registro2 = $ejecutar_paginacion->fetch_assoc()){ 

            $codigo_producto = $registro2["cedula"];
            $descripcion = $registro2["nombre_completo"];
            $precio = $registro2["limite"];

            $precio = number_format($precio, 2, ',', '.');

            $precio = "Bs. ".$precio;

            echo " <div class='linea_pattern' id='$codigo_producto'><div class='f_t_p f_t_codigo'>
                        $codigo_producto
                    </div><div class='f_t_p f_t_descripcion'>
                        $descripcion
                    </div><div class='f_t_p f_t_precio'>
                        $precio
                    </div></div>";
        }      
    } else {
        echo "No hay nada<br>";
    }           

?>  

<script type="text/javascript">
    $(".linea_pattern").dblclick(carga_zb1); 

    function carga_zb1(){
        codigo_exp = this.id;        

        window.parent.$("#cod_producto").focus();
        window.parent.$("#input_cliente").val(codigo_exp);
        window.parent.$('#fixed-bar').fadeOut(800);
        window.parent.$('#fixed_cl').fadeOut(800);

        window.parent.$('#name_cliente').load("PHP_Acciones/carga_clientes.php?cod="+codigo_exp);
    }
</script>