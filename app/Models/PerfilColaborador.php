<?php

require_once __DIR__ . '/../Config/Database.php';

class PerfilColaborador
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Database::conectar();
    }

    public function obtenerPorColaborador($colaboradorId)
    {
        $sql = "SELECT p.*, o.OCUPACION, te.Nombre as tipo_empleado_nombre
                FROM perfil_colaborador p
                LEFT JOIN cat_ocupaciones o ON o.C_OCUP = p.ocupacion_id
                LEFT JOIN cat_tipoempleado te ON te.id = p.tipo_empleado_id
                WHERE p.colaborador_id = :id
                ORDER BY p.fecha_creacion DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([':id' => $colaboradorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}