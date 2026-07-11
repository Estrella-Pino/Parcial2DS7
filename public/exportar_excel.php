<?php
require_once __DIR__ . '/../app/Models/Colaborador.php';

$modelo = new Colaborador();
$colaboradores = $modelo->listar();

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="reporte_colaboradores_' . date('Y-m-d') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF";
?>

<table border="1">
    <thead>
        <tr style="background-color:#0d6efd; color:#ffffff; font-weight:bold;">
            <th>ID</th>
            <th>Código</th>
            <th>Identidad</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Tipo</th>
            <th>Salario</th>
            <th>Correo</th>
            <th>Celular</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($colaboradores as $fila): ?>
            <tr>
                <td><?= $fila['id'] ?></td>
                <td><?= $fila['codigo_empleado'] ?></td>
                <td><?= $fila['identidad'] ?></td>
                <td><?= $fila['nombre'] ?></td>
                <td><?= $fila['apellido'] ?></td>
                <td><?= $fila['tipo_empleado'] ?></td>
                <td><?= number_format($fila['salario'], 2) ?></td>
                <td><?= $fila['correo'] ?></td>
                <td><?= $fila['celular'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>