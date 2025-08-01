<?php 

    $criterio = " ";

    require_once("../conexion.php");  

    if (isset($_GET["criterio"])) {
        $criterio1 = $_GET["criterio"];
              
        $txt_criterio = explode("!", $criterio1);  
              
        $criterio = $criterio." WHERE (upper(articulos.descripcion) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(articulos.codigo_unico) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(articulos.id_articulo) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(articulos.presentacion) LIKE upper('%" . $txt_criterio[0] . "%') OR upper(ma1.descripcion_marca) LIKE upper('%" . $txt_criterio[0] . "%'))"; 

        if (isset($txt_criterio[1])) {
            $criterio = $criterio." AND (upper(articulos.descripcion) LIKE upper('%" . $txt_criterio[1] . "%') OR upper(articulos.codigo_unico) LIKE upper('%" . $txt_criterio[1] . "%') OR upper(articulos.id_articulo) LIKE upper('%" . $txt_criterio[1] . "%') OR upper(articulos.presentacion) LIKE upper('%" . $txt_criterio[1] . "%') OR upper(ma1.descripcion_marca) LIKE upper('%" . $txt_criterio[1] . "%'))"; 
        }

        if (isset($txt_criterio[2])) {
            $criterio = $criterio." AND (upper(articulos.descripcion) LIKE upper('%" . $txt_criterio[2] . "%') OR upper(articulos.codigo_unico) LIKE upper('%" . $txt_criterio[2] . "%') OR upper(articulos.id_articulo) LIKE upper('%" . $txt_criterio[2] . "%') OR upper(articulos.presentacion) LIKE upper('%" . $txt_criterio[2] . "%') OR upper(ma1.descripcion_marca) LIKE upper('%" . $txt_criterio[2] . "%'))"; 
        }

        if (isset($txt_criterio[3])) {
            $criterio = $criterio." AND (upper(articulos.descripcion) LIKE upper('%" . $txt_criterio[3] . "%') OR upper(articulos.codigo_unico) LIKE upper('%" . $txt_criterio[3] . "%') OR upper(articulos.id_articulo) LIKE upper('%" . $txt_criterio[3] . "%') OR upper(articulos.presentacion) LIKE upper('%" . $txt_criterio[3] . "%') OR upper(ma1.descripcion_marca) LIKE upper('%" . $txt_criterio[3] . "%'))"; 
        }

        $TAMANO_PAGINA = 100;
        $indice = "1";   
        $inicio = "0"; 

        $consulta = "SELECT articulos.id_articulo, articulos.id_marca, articulos.descripcion, articulos.presentacion, articulos.codigo_unico, ma1.descripcion_marca FROM articulos LEFT JOIN marca AS ma1 ON articulos.id_marca=ma1.id_marca ". $criterio . " ORDER BY articulos.id_articulo";    

        $ejecutar_consulta = $conexion->query($consulta);
        $num_regs = $ejecutar_consulta->num_rows;    
        $total_paginas = ceil($num_regs / $TAMANO_PAGINA);

        $consulta2 = "SELECT articulos.id_articulo, articulos.id_marca, articulos.descripcion, articulos.codigo_unico, articulos.id_unidad, articulos.presentacion, articulos.precio_actual, ma1.descripcion_marca FROM articulos LEFT JOIN marca AS ma1 ON articulos.id_marca=ma1.id_marca ". $criterio . " ORDER BY articulos.id_articulo ASC LIMIT " . $inicio . "," . $TAMANO_PAGINA;

        $ejecutar_paginacion = $conexion->query($consulta2);
        
        while ($registro2 = $ejecutar_paginacion->fetch_assoc()){ 

            $codigo_producto = $registro2["codigo_unico"];
            $descripcion = $registro2["descripcion"];
            $precio = $registro2["precio_actual"];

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

        var serial = $("#serial_id").val();

        alert(serial);

        window.parent.$("#cod_producto").focus();
        window.parent.$('#fixed-bar').fadeOut(800);
        window.parent.$('#fixed_dv').fadeOut(800);

        window.parent.$('#articulos_agregados').load("PHP_Acciones/accion_articulo.php?cod="+codigo_exp+"&serial="+serial+"&cant=1&precio=1");
    }
</script>