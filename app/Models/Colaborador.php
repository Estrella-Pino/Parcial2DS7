<?php

require_once __DIR__ . '/../Config/Database.php';

class Colaborador
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Database::conectar();
    }

    public function guardar($datos)
    {
        try {

            $this->conexion->beginTransaction();

            // ==========================
            // TABLA COLABORADORES
            // ==========================

            $sql = "INSERT INTO colaboradores
            (
                identidad,
                nombre,
                apellido,
                edad,
                sexo_id,
                tipo_sangre_id,
                nacionalidad,
                ruta_id,
                correo,
                celular
            )
            VALUES
            (
                :identidad,
                :nombre,
                :apellido,
                :edad,
                :sexo,
                :tipo_sangre,
                :nacionalidad,
                :ruta,
                :correo,
                :celular
            )";

            $stmt = $this->conexion->prepare($sql);

            $stmt->execute([
                ':identidad' => $datos['identidad'],
                ':nombre' => $datos['nombre'],
                ':apellido' => $datos['apellido'],
                ':edad' => $datos['edad'],
                ':sexo' => $datos['sexo'],
                ':tipo_sangre' => $datos['tipo_sangre'],
                ':nacionalidad' => $datos['nacionalidad'],
                ':ruta' => $datos['ruta'],
                ':correo' => $datos['correo'],
                ':celular' => $datos['celular']
            ]);

            $idColaborador = $this->conexion->lastInsertId();

            // ==========================
            // TABLA PERFIL
            // ==========================

            $sql2 = "INSERT INTO perfil_colaborador
            (
                colaborador_id,
                codigo_empleado,
                ocupacion_id,
                tipo_empleado_id,
                salario,
                planilla,
                fecha_inicio,
                fecha_fin,
                empleado_activo,
                motivo_terminacion,
                firma
            )
            VALUES
            (
                :colaborador_id,
                :codigo,
                :ocupacion,
                :tipo_empleado,
                :salario,
                :planilla,
                :fecha_inicio,
                :fecha_fin,
                :activo,
                3
                
                :motivo,
                :firma
            )";

            $stmt2 = $this->conexion->prepare($sql2);

            $stmt2->execute([
                ':colaborador_id' => $idColaborador,
                ':codigo' => $datos['codigo_empleado'],
                ':ocupacion' => $datos['ocupacion'],
                ':tipo_empleado' => $datos['tipo_empleado'],
                ':salario' => $datos['salario'],
                ':planilla' => $datos['planilla'],
                ':fecha_inicio' => $datos['fecha_inicio'],
                ':fecha_fin' => $empty = $datos['fecha_fin'] ?: null,
                ':activo' => $datos['empleado_activo'],
                ':motivo' => $datos['motivo_terminacion'] ?: null,
                ':firma' => $datos['firma']
            ]);

            $this->conexion->commit();

            return true;

        } catch (PDOException $e) {

            $this->conexion->rollBack();

            die("Error: " . $e->getMessage());

        }
        
    }
    public function listar()
    {
        $sql = "SELECT c.id, c.identidad, c.nombre, c.apellido, c.correo, c.celular, p.codigo_empleado, p.salario, te.Nombre AS tipo_empleado FROM colaboradores c INNER JOIN perfil_colaborador p ON c.id = p.colaborador_id INNER JOIN cat_tipoempleado te ON p.tipo_empleado_id = te.id ORDER BY c.id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}