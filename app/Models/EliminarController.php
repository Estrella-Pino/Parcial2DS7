<?php

require_once __DIR__ . '/../Models/Colaborador.php';

class EliminarController
{
    public function eliminar()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            
            try {
                $db = Database::conectar();
                
                // Eliminar el perfil laboral primero
                $sql = "DELETE FROM perfil_colaborador WHERE colaborador_id = :id";
                $stmt = $db->prepare($sql);
                $stmt->execute([':id' => $id]);
                
                // Luego eliminar el colaborador
                $sql = "DELETE FROM colaboradores WHERE id = :id";
                $stmt = $db->prepare($sql);
                $stmt->execute([':id' => $id]);
                
                header("Location: ../app/Views/listado.php?mensaje=eliminado");
                exit;
                
            } catch (PDOException $e) {
                die("Error al eliminar: " . $e->getMessage());
            }
        }
        
        header("Location: ../app/Views/listado.php");
        exit;
    }
}

$controller = new EliminarController();
$controller->eliminar();