<?php
if (!empty($_POST["btnmodificar"])) {
    if (!empty($_POST["id"]) && !empty($_POST["marca"]) && !empty($_POST["modelo"]) && !empty($_POST["anio"]) && !empty($_POST["precio"]) && !empty($_POST["tipo"])) {
        
        $id     = $_POST["id"];
        $marca  = $_POST["marca"];
        $modelo = $_POST["modelo"];
        $anio   = $_POST["anio"];
        $precio = $_POST["precio"];
        $tipo   = $_POST["tipo"];

        $sql = $conexion->query("UPDATE carros SET marca='$marca', modelo='$modelo', anio=$anio, precio=$precio, tipo='$tipo' WHERE id=$id");

        if ($sql == 1) {
            header("location:index.php");
        } else {
            echo '<div class="alert alert-danger mt-2">Error al modificar coche</div>';
        }

    } else {
        echo '<div class="alert alert-warning mt-2">Hay campos vacíos</div>';
    }
}
?>