<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../Models/Colaborador.php';
require_once __DIR__ . '/../Helpers/Validar.php';
require_once __DIR__ . '/../Helpers/Sanitizer.php';

class ColaboradorController
{
    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // ==========================
            // SANITIZACIÓN
            // ==========================
            $datos = [
                'identidad' => Sanitizer::limpiarDocumento($_POST['identidad'] ?? ''),
                'nombre' => Sanitizer::aTituloCaso($_POST['nombre'] ?? ''),
                'apellido' => Sanitizer::aTituloCaso($_POST['apellido'] ?? ''),
                'edad' => Sanitizer::limpiarEntero($_POST['edad'] ?? ''),
                'sexo' => Sanitizer::limpiarEntero($_POST['sexo'] ?? ''),
                'tipo_sangre' => Sanitizer::limpiarEntero($_POST['tipo_sangre'] ?? ''),
                'nacionalidad' => Sanitizer::aTituloCaso($_POST['nacionalidad'] ?? ''),
                'ruta' => Sanitizer::limpiarEntero($_POST['ruta'] ?? ''),
                'correo' => Sanitizer::limpiarCorreo($_POST['correo'] ?? ''),
                'celular' => Sanitizer::limpiarTelefono($_POST['celular'] ?? ''),
                'codigo_empleado' => Sanitizer::limpiarTexto($_POST['codigo_empleado'] ?? ''),
                'ocupacion' => Sanitizer::limpiarEntero($_POST['ocupacion'] ?? ''),
                'tipo_empleado' => Sanitizer::limpiarEntero($_POST['tipo_empleado'] ?? ''),
                'salario' => Sanitizer::limpiarNumero($_POST['salario'] ?? ''),
                'planilla' => Sanitizer::limpiarTexto($_POST['planilla'] ?? ''),
                'fecha_inicio' => Sanitizer::limpiarTexto($_POST['fecha_inicio'] ?? ''),
                'fecha_fin' => !empty($_POST['fecha_fin']) ? Sanitizer::limpiarTexto($_POST['fecha_fin']) : '',
                'empleado_activo' => Sanitizer::limpiarTexto($_POST['empleado_activo'] ?? 'SI'),
                'motivo_terminacion' => Sanitizer::limpiarEntero($_POST['motivo_terminacion'] ?? ''),
                'firma' => ''
            ];

            // ==========================
            // VALIDACIONES
            // ==========================
            $errores = [];

            if (!Validar::identidad($datos['identidad'])) {
                $errores[] = "La identidad no es válida. (Formato: 8-888-8888)";
            }

            if (!Validar::correo($datos['correo'])) {
                $errores[] = "El correo no es válido.";
            }

            if (!Validar::telefono($datos['celular'])) {
                $errores[] = "El teléfono debe tener 8 dígitos.";
            }

            if (!Validar::salario($datos['salario'])) {
                $errores[] = "El salario debe ser mayor que cero.";
            }

            if (!Validar::edad($datos['edad'])) {
                $errores[] = "La edad debe ser mayor o igual a 18 años.";
            }

            if (!Validar::esRequerido($datos['nombre'])) {
                $errores[] = "El nombre es requerido.";
            }

            if (!Validar::esRequerido($datos['apellido'])) {
                $errores[] = "El apellido es requerido.";
            }

            if (!Validar::esRequerido($datos['codigo_empleado'])) {
                $errores[] = "El código de empleado es requerido.";
            }

            if (!empty($datos['fecha_fin']) && empty($datos['motivo_terminacion'])) {
                $errores[] = "Si hay fecha de fin, debe seleccionar un motivo de terminación.";
            }

            if (!empty($errores)) {
                $mensaje = implode(" ", $errores);
                header("Location: ../app/Views/index.php?error=" . urlencode($mensaje));
                exit;
            }

            // ==========================
            // GUARDAR
            // ==========================
            $colaborador = new Colaborador();

            if ($colaborador->guardar($datos)) {
                header("Location: ../app/Views/index.php?mensaje=guardado");
                exit;
            } else {
                header("Location: ../app/Views/index.php?error=Error al guardar");
                exit;
            }
        }
    }
}