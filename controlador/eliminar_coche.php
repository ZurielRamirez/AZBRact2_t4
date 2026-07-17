<?php
if (!empty($_GET["id"])) {
    $id = $_GET["id"];
    
    $sql = $conexion->query("DELETE FROM carros WHERE id=$id");
    
    if ($sql == 1) {
        echo '<div class="alert alert-success">Coche eliminado correctamente</div>';
    } else {
        echo '<div class="alert alert-danger">Error al eliminar coche</div>';
    }
}
?>