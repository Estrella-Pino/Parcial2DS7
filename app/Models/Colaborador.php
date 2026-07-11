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

            // Sanitización: convertir nombres a tipo título
            $nombre = ucwords(strtolower(trim($datos['nombre'])));
            $apellido = ucwords(strtolower(trim($datos['apellido'])));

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
                ':identidad' => trim($datos['identidad']),
                ':nombre' => $nombre,
                ':apellido' => $apellido,
                ':edad' => (int)$datos['edad'],
                ':sexo' => (int)$datos['sexo'],
                ':tipo_sangre' => (int)$datos['tipo_sangre'],
                ':nacionalidad' => ucwords(strtolower(trim($datos['nacionalidad']))),
                ':ruta' => (int)$datos['ruta'],
                ':correo' => trim($datos['correo']),
                ':celular' => trim($datos['celular'])
            ]);

            $idColaborador = $this->conexion->lastInsertId();

            // ==========================
            // TABLA PERFIL
            // ==========================

            // Determinar empleado_activo según fecha_fin
            $empleadoActivo = (!empty($datos['fecha_fin'])) ? 'NO' : 'SI';

            // Si hay fecha_fin, cargo_activo = 0 (histórico)
            $cargoActivo = (!empty($datos['fecha_fin'])) ? 0 : 1;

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
                cargo_activo,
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
                :empleado_activo,
                :cargo_activo,
                :motivo,
                :firma
            )";

            $stmt2 = $this->conexion->prepare($sql2);
            $stmt2->execute([
                ':colaborador_id' => $idColaborador,
                ':codigo' => trim($datos['codigo_empleado']),
                ':ocupacion' => (int)$datos['ocupacion'],
                ':tipo_empleado' => (int)$datos['tipo_empleado'],
                ':salario' => (float)$datos['salario'],
                ':planilla' => trim($datos['planilla']),
                ':fecha_inicio' => $datos['fecha_inicio'],
                ':fecha_fin' => !empty($datos['fecha_fin']) ? $datos['fecha_fin'] : null,
                ':empleado_activo' => $empleadoActivo,
                ':cargo_activo' => $cargoActivo,
                ':motivo' => !empty($datos['motivo_terminacion']) ? (int)$datos['motivo_terminacion'] : null,
                ':firma' => '' // Se implementará con OpenSSL después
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
        $sql = "SELECT 
                    c.id, 
                    c.identidad, 
                    c.nombre, 
                    c.apellido, 
                    c.correo, 
                    c.celular,
                    p.codigo_empleado, 
                    p.salario, 
                    te.Nombre AS tipo_empleado,
                    p.empleado_activo,
                    p.cargo_activo,
                    p.fecha_inicio,
                    p.fecha_fin,
                    p.firma
                FROM colaboradores c 
                LEFT JOIN perfil_colaborador p ON c.id = p.colaborador_id AND p.cargo_activo = 1
                LEFT JOIN cat_tipoempleado te ON p.tipo_empleado_id = te.id 
                ORDER BY c.id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM colaboradores WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarConPerfiles()
    {
        $sql = "SELECT 
                    c.id, 
                    c.identidad, 
                    c.nombre, 
                    c.apellido, 
                    c.correo, 
                    c.celular,
                    c.nacionalidad,
                    c.edad,
                    s.nombre as sexo,
                    ts.Nombre as tipo_sangre,
                    r.Nombre as ruta,
                    p.codigo_empleado, 
                    p.salario, 
                    p.fecha_inicio,
                    p.fecha_fin,
                    p.empleado_activo,
                    p.cargo_activo,
                    p.motivo_terminacion,
                    p.firma,
                    o.OCUPACION as ocupacion,
                    te.Nombre as tipo_empleado
                FROM colaboradores c 
                LEFT JOIN perfil_colaborador p ON c.id = p.colaborador_id AND p.cargo_activo = 1
                LEFT JOIN cat_sexo s ON s.id = c.sexo_id
                LEFT JOIN tiposangre ts ON ts.id = c.tipo_sangre_id
                LEFT JOIN cat_rutas r ON r.id = c.ruta_id
                LEFT JOIN cat_ocupaciones o ON o.C_OCUP = p.ocupacion_id
                LEFT JOIN cat_tipoempleado te ON te.id = p.tipo_empleado_id
                ORDER BY c.id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}