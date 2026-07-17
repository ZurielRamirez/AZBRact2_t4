<?php
include "modelo/conexion.php";

$id = $_GET["id"];
$sql = $conexion->query("SELECT * FROM carros WHERE id=$id");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Coche</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <form class="col-4 p-3 m-auto border rounded shadow-sm mt-5" method="POST" action="">
        <h3 class="text-center text-secondary mb-3">Modificar Coche</h3>
        
     
        <input type="hidden" name="id" value="<?= $_GET["id"] ?>">

        <?php
        include "controlador/modificar_coche.php";

        while ($datos = $sql->fetch_object()) {
        ?>
            <div class="mb-3">
                <label for="marca" class="form-label">Marca</label>
                <input type="text" class="form-control" id="marca" name="marca" value="<?= $datos->marca ?>" required>
            </div>

            <div class="mb-3">
                <label for="modelo" class="form-label">Modelo</label>
                <input type="text" class="form-control" id="modelo" name="modelo" value="<?= $datos->modelo ?>" required>
            </div>

            <div class="mb-3">
                <label for="anio" class="form-label">Año</label>
                <input type="number" class="form-control" id="anio" name="anio" value="<?= $datos->anio ?>" min="1900" max="2027" required>
            </div>

            <div class="mb-3">
                <label for="precio" class="form-label">Precio ($)</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="<?= $datos->precio ?>" required>
            </div>

            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de Carrocería</label>
                <select class="form-select" id="tipo" name="tipo" required>
                    <option value="Sedán" <?= ($datos->tipo == 'Sedán') ? 'selected' : '' ?>>Sedán</option>
                    <option value="Deportivo" <?= ($datos->tipo == 'Deportivo') ? 'selected' : '' ?>>Deportivo</option>
                    <option value="SUV" <?= ($datos->tipo == 'SUV') ? 'selected' : '' ?>>SUV</option>
                    <option value="Hatchback" <?= ($datos->tipo == 'Hatchback') ? 'selected' : '' ?>>Hatchback</option>
                    <option value="Pick-up" <?= ($datos->tipo == 'Pick-up') ? 'selected' : '' ?>>Pick-up</option>
                </select>
            </div>
        <?php
        }
        ?>

        <button type="submit" class="btn btn-primary w-100 mb-2" name="btnmodificar" value="ok">Guardar Cambios</button>
        <a href="index.php" class="btn btn-secondary w-100">Cancelar</a>
    </form>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>