<?php
include "modelo/conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD en PHP y MySQL</title>
    <!-- CSS Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <!-- Función JavaScript para confirmar antes de eliminar -->
    <script>
        function eliminar() {
            var respuesta = confirm("¿Estás seguro de que deseas eliminar este coche?");
            return respuesta;
        }
    </script>

    <h1 class="text-center p-3">CRUD COCHES</h1>
    
    <div class="container-fluid row p-4">
  
        <!-- Formulario de Registro -->
        <form class="col-4 p-3 border rounded shadow-sm" method="POST" action="">
            <h3 class="text-center text-secondary mb-3">Registrar Coche</h3>
            
            <?php
            // controladores
            include "controlador/registrar_coche.php";
            include "controlador/eliminar_coche.php";
            ?>

            <div class="mb-3">
                <label for="marca" class="form-label">Marca</label>
                <input type="text" class="form-control" id="marca" name="marca" placeholder="Ej. Chevrolet" required>
            </div>

            <div class="mb-3">
                <label for="modelo" class="form-label">Modelo</label>
                <input type="text" class="form-control" id="modelo" name="modelo" placeholder="Ej. Cavalier" required>
            </div>

            <div class="mb-3">
                <label for="anio" class="form-label">Año</label>
                <input type="number" class="form-control" id="anio" name="anio" placeholder="Ej. 2022" min="1900" max="2027" required>
            </div>

            <div class="mb-3">
                <label for="precio" class="form-label">Precio ($)</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio" placeholder="Ej. 350000.00" required>
            </div>

            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de Carrocería</label>
                <select class="form-select" id="tipo" name="tipo" required>
                    <option value="" selected disabled>Selecciona una opcion</option>
                    <option value="Sedán">Sedán</option>
                    <option value="Deportivo">Deportivo</option>
                    <option value="SUV">SUV</option>
                    <option value="Hatchback">Hatchback</option>
                    <option value="Pick-up">Pick-up</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100" name="btnregistrar" value="ok">Registrar Coche</button>
        </form>

        <!-- Tabla -->
        <div class="col-8 p-4">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Marca</th>
                        <th scope="col">Modelo</th>
                        <th scope="col">Año</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Tipo</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $conexion->query("SELECT * FROM carros");
                    while ($datos = $sql->fetch_object()) {
                    ?>
                        <tr>
                            <th scope="row"><?= $datos->id ?></th>
                            <td><?= $datos->marca ?></td>
                            <td><?= $datos->modelo ?></td>
                            <td><?= $datos->anio ?></td>
                            <td>$<?= number_format($datos->precio, 2) ?></td>
                            <td><?= $datos->tipo ?></td>
                            <td class="text-center">
                                <!-- Botón Editar -->
                                <a href="modificar_coche.php?id=<?= $datos->id ?>" class="btn btn-warning btn-sm me-1">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <!-- Botón Eliminar -->
                                <a onclick="return eliminar()" href="index.php?id=<?= $datos->id ?>" class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- JS Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>