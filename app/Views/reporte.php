<?php
require_once __DIR__ . '/../Models/Colaborador.php';

$modelo = new Colaborador();
$colaboradores = $modelo->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Colaboradores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">📊 Reporte de Colaboradores</h3>
        </div>
        <div class="card-body">

            <div class="mb-3">
                <a href="index.php" class="btn btn-primary">➕ Nuevo Colaborador</a>
                <a href="listado.php" class="btn btn-info">📋 Listado</a>
            </div>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Identidad</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Tipo Empleado</th>
                        <th>Salario</th>
                        <th>Correo</th>
                        <th>Celular</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($colaboradores)): ?>
                        <tr>
                            <td colspan="9" class="text-center">No hay colaboradores registrados</td>
                        </tr>
                    <?php endif; ?>
                    
                    <?php foreach ($colaboradores as $fila): ?>
                        <tr>
                            <td><?= $fila['id'] ?></td>
                            <td><?= htmlspecialchars($fila['codigo_empleado']) ?></td>
                            <td><?= htmlspecialchars($fila['identidad']) ?></td>
                            <td><?= htmlspecialchars($fila['nombre']) ?></td>
                            <td><?= htmlspecialchars($fila['apellido']) ?></td>
                            <td><?= htmlspecialchars($fila['tipo_empleado']) ?></td>
                            <td>$<?= number_format($fila['salario'], 2) ?></td>
                            <td><?= htmlspecialchars($fila['correo']) ?></td>
                            <td><?= htmlspecialchars($fila['celular']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>