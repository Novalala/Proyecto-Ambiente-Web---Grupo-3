<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";

requiereAdmin();

try{
    $conexion = Database::getConnection();

    $id = $_POST["id"] ?? "";

    if ($id === "") {
        echo json_encode([
            "success" => false,
            "mensaje" => "ID del corte no proporcionado."
        ]);
        exit;
    }

    $sql = "DELETE FROM cortes WHERE id = ?";
    $eliminarCorte = $conexion->prepare($sql);
    $eliminarCorte->execute([$id]);

    echo json_encode([
        "success" => true,
        "mensaje" => "Corte eliminado correctamente."
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al eliminar el corte: " . $e->getMessage()
    ]);
} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error inesperado: " . $e->getMessage()
    ]);
}
?>