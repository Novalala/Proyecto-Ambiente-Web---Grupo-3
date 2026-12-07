<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/funciones.php";


try {
    $conexion = Database::getConnection();

    $sql = SQL_CORTES . " WHERE c.publicado = 1 AND c.estado = 'finalizado'
            ORDER BY c.fecha_inicio DESC, c.hora_inicio DESC";
    $consulta = $conexion->prepare($sql);
    $consulta->execute();

    $cortes = [];
    foreach ($consulta->fetchAll() as $corte) {
        $cortes[] = [
            "id" => (int) $corte["id"],
            "provincia" => $corte["provincia_corte"],
            "canton" => $corte["canton_corte"],
            "distrito" => $corte["distrito_corte"],
            "provincia_id" => (int) $corte["provincia_id"],
            "canton_id" => (int) $corte["canton_id"],
            "distrito_id" => (int) $corte["distrito_id"],
            "comunidades" => $corte["comunidades"],
            "motivo" => $corte["razon"],
            "descripcion" => $corte["observaciones"] ?? "",
            "inicio" => $corte["fecha_inicio"] . "T" . substr($corte["hora_inicio"], 0, 5),
            "fin" => $corte["fecha_fin"] . "T" . substr($corte["hora_fin"], 0, 5),
            "estado" => "Finalizado"
        ];
    }

    echo json_encode([
        "success" => true,
        "cortes" => $cortes
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error al obtener historial: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudo cargar el historial de cortes."
    ]);
}
?>
