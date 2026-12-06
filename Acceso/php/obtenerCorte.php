<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";

try{
    // Obtener conexion con la base de datos
    $conexion = Database::getConnection();

    // Consultar cortes activos
    $sql = "SELECT * FROM cortes ORDER BY fecha_inicio DESC";
    $consulta = $conexion->prepare($sql);
    $consulta->execute();
    $cortes = $consulta->fetchAll();

    echo json_encode([
        "success" => true,
        "cortes" => $cortes
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al obtener los cortes: " . $e->getMessage()
    ]);
} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error inesperado: " . $e->getMessage()
    ]);
}
?>