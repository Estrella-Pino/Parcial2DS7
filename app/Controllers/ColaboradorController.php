<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../Models/Colaborador.php';
require_once __DIR__ . '/../Helpers/Validar.php';
class ColaboradorController
{
    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // VALIDACIONES 

            $errores = [];

            if (!Validar::identidad($_POST['identidad'])) {
                $errores[] = "La identidad no es válida.";
            }

            if (!Validar::correo($_POST['correo'])) {
                $errores[] = "El correo no es válido.";
            }

            if (!Validar::telefono($_POST['celular'])) {
                $errores[] = "El teléfono debe tener 8 dígitos.";
            }

            if (!Validar::salario($_POST['salario'])) {
                $errores[] = "El salario debe ser mayor que cero.";
            }

            if (!Validar::edad($_POST['edad'])) {
                $errores[] = "La edad debe ser mayor o igual a 18 años.";
            }

            if (!empty($errores)) {
                echo '<div class="alert alert-danger">';
                foreach ($errores as $error) {
                    echo "<p>$error</p>";
                }
                echo '</div>';
                return;
            }
            $datos = [

                // Datos personales
                'identidad' => $_POST['identidad'],
                'nombre' => $_POST['nombre'],
                'apellido' => $_POST['apellido'],
                'edad' => $_POST['edad'],
                'sexo' => $_POST['sexo'],
                'tipo_sangre' => $_POST['tipo_sangre'],
                'nacionalidad' => $_POST['nacionalidad'],
                'ruta' => $_POST['ruta'],
                'correo' => $_POST['correo'],
                'celular' => $_POST['celular'],

                // Perfil laboral
                'codigo_empleado' => $_POST['codigo_empleado'],
                'ocupacion' => $_POST['ocupacion'],
                'tipo_empleado' => $_POST['tipo_empleado'],
                'salario' => $_POST['salario'],
                'planilla' => $_POST['planilla'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin' => $_POST['fecha_fin'],
                'empleado_activo' => $_POST['empleado_activo'],
                'motivo_terminacion' => $_POST['motivo_terminacion'],

                // Firma (por ahora vacía)
                'firma' => ''
            ];

            $colaborador = new Colaborador();

            if ($colaborador->guardar($datos)) {

                header("Location: http://localhost/ParcialPractico2/app/Views/index.php?mensaje=guardado");
                exit;

            } else {

                echo "Error al guardar.";

            }
        }
    }


}
$controller = new ColaboradorController();
$controller->guardar();