<?php
require_once __DIR__ . '/../Models/Colaborador.php';
require_once __DIR__ . '/../Models/Catalogo.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    header("Location: listado.php");
    exit;
}

$db = Database::conectar();
$sql = "SELECT * FROM colaboradores WHERE id = :id";
$stmt = $db->prepare($sql);
$stmt->execute([':id' => $id]);
$colaborador = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$colaborador) {
    header("Location: listado.php");
    exit;
}

$catalogo = new Catalogo();
$sexos = $catalogo->obtenerSexo();
$tiposSangre = $catalogo->obtenerTiposSangre();
$rutas = $catalogo->obtenerRutas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Colaborador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h3>✏️ Editar Colaborador</h3>
        </div>
        <div class="card-body">
            <form action="../Controllers/ColaboradorController.php" method="POST">
                <input type="hidden" name="id" value="<?= $colaborador['id'] ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Identidad</label>
                        <input type="text" class="form-control" name="identidad" value="<?= htmlspecialchars($colaborador['identidad']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Nombre</label>
                        <input type="text" class="form-control" name="nombre" value="<?= htmlspecialchars($colaborador['nombre']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Apellido</label>
                        <input type="text" class="form-control" name="apellido" value="<?= htmlspecialchars($colaborador['apellido']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Edad</label>
                        <input type="number" class="form-control" name="edad" value="<?= $colaborador['edad'] ?>" required>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-primary btn-lg">Actualizar</button>
                    <a href="listado.php" class="btn btn-secondary btn-lg">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>