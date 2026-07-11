<?php

require_once __DIR__ . '/../Config/Database.php';

class Catalogo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Database::conectar();
    }

    public function obtenerSexo()
    {
        return $this->conexion->query("SELECT id, nombre FROM cat_sexo ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTiposSangre()
    {
        return $this->conexion->query("SELECT id, Nombre FROM tiposangre ORDER BY Nombre")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerRutas()
    {
        return $this->conexion->query("SELECT id, Nombre FROM cat_rutas ORDER BY Nombre")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerOcupaciones()
    {
        return $this->conexion->query("SELECT C_OCUP, OCUPACION FROM cat_ocupaciones ORDER BY OCUPACION")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTipoEmpleado()
    {
        return $this->conexion->query("SELECT id, Nombre FROM cat_tipoempleado ORDER BY Nombre")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerMotivos()
    {
        return $this->conexion->query("SELECT C_TERMINACION, MOTIVO FROM cat_motivos_terminacion ORDER BY MOTIVO")->fetchAll(PDO::FETCH_ASSOC);
    }
}