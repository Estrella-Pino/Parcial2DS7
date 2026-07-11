<?php

require_once "../Models/Colaborador.php";

$modelo = new Colaborador();
$colaboradores = $modelo->listar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Listado de Colaboradores</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <h2 class="mb-4">Listado de Colaboradores</h2>

        <a href="index.php" class="btn btn-success mb-3">
            Nuevo Colaborador
        </a>

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th>ID</th>
                    <th>Código</th>
                    <th>Identidad</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Tipo</th>
                    <th>Salario</th>
                    <th>Correo</th>
                    <th>Celular</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php foreach ($colaboradores as $fila): ?>

                    <tr>

                        <td>
                            <?= $fila['id'] ?>
                        </td>

                        <td>
                            <?= $fila['codigo_empleado'] ?>
                        </td>

                        <td>
                            <?= $fila['identidad'] ?>
                        </td>

                        <td>
                            <?= $fila['nombre'] ?>
                        </td>

                        <td>
                            <?= $fila['apellido'] ?>
                        </td>

                        <td>
                            <?= $fila['tipo_empleado'] ?>
                        </td>

                        <td>$
                            <?= number_format($fila['salario'], 2) ?>
                        </td>

                        <td>
                            <?= $fila['correo'] ?>
                        </td>

                        <td>
                            <?= $fila['celular'] ?>
                        </td>

                        <td>

                            <a href="editar.php?id=<?= $fila['id'] ?>" class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <a href="../Controllers/EliminarController.php?id=<?= $fila['id'] ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Está seguro de eliminar este colaborador?')">
                                Eliminar
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</body>

</html>