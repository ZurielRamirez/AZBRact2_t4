<?php
if (!empty($_POST["btnregistrar"])) {
    if (!empty($_POST["marca"]) && !empty($_POST["modelo"]) && !empty($_POST["anio"]) && !empty($_POST["precio"]) && !empty($_POST["tipo"])) {
        
        $marca  = $_POST["marca"];
        $modelo = $_POST["modelo"];
        $anio   = $_POST["anio"];
        $precio = $_POST["precio"];
        $tipo   = $_POST["tipo"];

        $sql = $conexion->query("INSERT INTO carros(marca, modelo, anio, precio, tipo) VALUES('$marca', '$modelo', $anio, $precio, '$tipo')");

        if ($sql == 1) {
            echo '<div class="alert alert-success">Coche registrado correctamente</div>';
        } else {
            echo '<div class="alert alert-danger">Error al registrar coche</div>';
        }

    } else {
        echo '<div class="alert alert-warning">Alguno de los campos está vacío</div>';
    }
}
?>