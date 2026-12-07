<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";

requiereLogin();

// lista de notificaciones del usuario con el corte y la zona afectada

try {
    $conexion = Database::getConnection();

    $sql = "SELECT n.id, n.corte_id, n.tipo, n.mensaje, n.leida, n.fecha,
                c.titulo, c.comunidades,
                d.nombre AS distrito, ca.nombre AS canton, p.nombre AS provincia
            FROM notificaciones n
            INNER JOIN cortes c ON c.id = n.corte_id
            INNER JOIN distritos d ON d.id = c.distrito_id
            INNER JOIN cantones ca ON ca.id = d.canton_id
            INNER JOIN provincias p ON p.id = ca.provincia_id
            WHERE n.usuario_id = ?
            ORDER BY n.fecha DESC, n.id DESC
            LIMIT 100";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([$_SESSION["usuario_id"]]);

    echo json_encode([
        "success" => true,
        "notificaciones" => $consulta->fetchAll()
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error al obtener notificaciones: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudieron cargar las notificaciones."
    ]);
}
?>
