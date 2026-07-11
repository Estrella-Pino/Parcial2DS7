<?php

require_once "../Models/Catalogo.php";

$catalogo = new Catalogo();

$sexos = $catalogo->obtenerSexo();
$tiposSangre = $catalogo->obtenerTiposSangre();
$rutas = $catalogo->obtenerRutas();
$ocupaciones = $catalogo->obtenerOcupaciones();
$tiposEmpleado = $catalogo->obtenerTipoEmpleado();
$motivos = $catalogo->obtenerMotivos();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro de Colaborador</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="bg-light">

    <div class="container mt-5 mb-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h3>Registro de Colaborador</h3>
            </div>

            <div class="card-body">
                <?php if (isset($_GET['error'])): ?>

                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($_GET['error']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                <?php endif; ?>

                <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'guardado'): ?>

                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        ¡Colaborador registrado correctamente!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                <?php endif; ?>

                <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'guardado'): ?>

                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>¡Éxito!</strong> El colaborador se guardó correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                <?php endif; ?>

                <div id="errores"></div>

                <form action="../Controllers/ColaboradorController.php" method="POST">

                    <h4 class="mb-3">Datos Personales</h4>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Identidad</label>
                            <input type="text" class="form-control" name="identidad" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Código Empleado</label>
                            <input type="text" class="form-control" name="codigo_empleado" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Nombre</label>
                            <input type="text" class="form-control" name="nombre" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Apellido</label>
                            <input type="text" class="form-control" name="apellido" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Edad</label>
                            <input type="number" class="form-control" name="edad" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Sexo</label>
                            <select class="form-select" name="sexo" required>

                                <option value="">Seleccione</option>

                                <?php foreach ($sexos as $sexo): ?>

                                    <option value="<?= $sexo['id'] ?>">
                                        <?= $sexo['nombre'] ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Tipo de Sangre</label>
                            <select class="form-select" name="tipo_sangre" required>

                                <option value="">Seleccione</option>

                                <?php foreach ($tiposSangre as $tipo): ?>

                                    <option value="<?= $tipo['id'] ?>">
                                        <?= $tipo['Nombre'] ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Ruta</label>
                            <select class="form-select" name="ruta" required>

                                <option value="">Seleccione</option>

                                <?php foreach ($rutas as $ruta): ?>

                                    <option value="<?= $ruta['id'] ?>">
                                        <?= $ruta['Nombre'] ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Nacionalidad</label>
                            <input type="text" class="form-control" name="nacionalidad">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Correo</label>
                            <input type="email" class="form-control" name="correo">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Celular</label>
                            <input type="text" class="form-control" name="celular">
                        </div>

                    </div>

                    <hr>

                    <h4 class="mb-3">Perfil Laboral</h4>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Ocupación</label>

                            <select class="form-select" name="ocupacion" required>

                                <option value="">Seleccione</option>

                                <?php foreach ($ocupaciones as $ocupacion): ?>

                                    <option value="<?= $ocupacion['C_OCUP'] ?>">
                                        <?= $ocupacion['OCUPACION'] ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Tipo de Empleado</label>

                            <select class="form-select" name="tipo_empleado" required>

                                <option value="">Seleccione</option>

                                <?php foreach ($tiposEmpleado as $tipo): ?>

                                    <option value="<?= $tipo['id'] ?>">
                                        <?= $tipo['Nombre'] ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Salario</label>

                            <input type="number" step="0.01" class="form-control" name="salario">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Planilla</label>

                            <input type="text" class="form-control" name="planilla">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Empleado Activo</label>

                            <select class="form-select" name="empleado_activo">

                                <option value="SI">SI</option>
                                <option value="NO">NO</option>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Fecha Inicio</label>

                            <input type="date" class="form-control" name="fecha_inicio">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Fecha Fin</label>

                            <input type="date" class="form-control" name="fecha_fin">

                        </div>

                        <div class="col-md-12 mb-3">

                            <label>Motivo Terminación</label>

                            <select class="form-select" name="motivo_terminacion">

                                <option value="">Seleccione</option>

                                <?php foreach ($motivos as $motivo): ?>

                                    <option value="<?= $motivo['C_TERMINACION'] ?>">
                                        <?= $motivo['MOTIVO'] ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                    </div>

                    <div class="text-center mt-4">

                        <button class="btn btn-success btn-lg">
                            Guardar Colaborador
                        </button>

                        <a href="listado.php" class="btn btn-primary btn-lg ms-2">
                            Ver Colaboradores
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelector("form").addEventListener("submit", function (e) {

            let errores = [];

            let identidad = document.querySelector("[name='identidad']").value.trim();
            let correo = document.querySelector("[name='correo']").value.trim();
            let celular = document.querySelector("[name='celular']").value.trim();
            let edad = document.querySelector("[name='edad']").value;
            let salario = document.querySelector("[name='salario']").value;

            if (!/^[0-9]{1,2}-[0-9]{1,4}-[0-9]{1,4}$/.test(identidad)) {
                errores.push("La identidad no es válida.");
            }

            if (correo != "" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
                errores.push("El correo no es válido.");
            }

            if (celular != "" && !/^[0-9]{8}$/.test(celular)) {
                errores.push("El teléfono debe tener 8 dígitos.");
            }

            if (parseInt(edad) < 18) {
                errores.push("La edad debe ser mayor o igual a 18 años.");
            }

            if (parseFloat(salario) <= 0) {
                errores.push("El salario debe ser mayor que cero.");
            }

            let alerta = document.getElementById("errores");

            if (errores.length > 0) {

                e.preventDefault();

                alerta.innerHTML = "";

                errores.forEach(function (error) {

                    alerta.innerHTML +=
                        '<div class="alert alert-danger">' + error + '</div>';

                });

            }

        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>