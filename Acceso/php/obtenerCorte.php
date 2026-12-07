<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
// CAMBIO: esta lista es del modulo administrativo (incluye borradores), por eso pide admin
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/funciones.php";

requiereAdmin();

try{
    // Obtener conexion con la base de datos
    $conexion = Database::getConnection();

    // Consultar cortes activos
    $sql = SQL_CORTES . " ORDER BY c.fecha_inicio DESC, c.id DESC";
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