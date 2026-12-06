<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";

try{
    $conexion = Database::getConnection();

    $sql = "SELECT * FROM cortes ORDER BY fecha_inicio DESC";
    $consulta = $conexion->prepare($sql);
    $consulta->execute();
    $cortes = $consulta->fetchAll();

    $programados = 0;
    $activos = 0;
    $finalizados = 0;

    foreach ($cortes as $corte) {
        if($corte["borrado"] == 0){
            $estado = strtolower($corte["estado"]);
            if ($estado === "programado") {
                $programados++;
            } elseif ($estado === "activo") {
                $activos++;
            } elseif ($estado === "finalizado") {
                $finalizados++;
            }
        }
    }

    echo json_encode([
        "success" => true,
        "resumen" => [
            "programados" => $programados,
            "activos" => $activos,
            "finalizados" => $finalizados
        ],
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