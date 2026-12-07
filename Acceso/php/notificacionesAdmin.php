<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/funciones.php";

requiereAdmin();

// pantalla de notificaciones del funcionario:
// cortes que necesitan actualizacion y avisos que se le enviaron a los usuarios

try {
    $conexion = Database::getConnection();

    // un corte necesita actualizacion si ya paso la hora de inicio y sigue "programado"
    // o si ya paso la hora estimada de restablecimiento y sigue "activo"
    $sql = SQL_CORTES . " WHERE (c.estado = 'programado' AND TIMESTAMP(c.fecha_inicio, c.hora_inicio) < NOW())
               OR (c.estado = 'activo' AND TIMESTAMP(c.fecha_fin, c.hora_fin) < NOW())
            ORDER BY c.fecha_inicio, c.hora_inicio";
    $consulta = $conexion->prepare($sql);
    $consulta->execute();
    $alertas = $consulta->fetchAll();

    // resumen de lo enviado: una fila por corte y tipo de aviso
    $sql = "SELECT n.corte_id, c.titulo, n.tipo, COUNT(*) AS usuarios,
                SUM(n.leida) AS leidas, MAX(n.fecha) AS fecha
            FROM notificaciones n
            INNER JOIN cortes c ON c.id = n.corte_id
            GROUP BY n.corte_id, c.titulo, n.tipo
            ORDER BY fecha DESC
            LIMIT 50";
    $consulta = $conexion->prepare($sql);
    $consulta->execute();
    $enviadas = $consulta->fetchAll();

    echo json_encode([
        "success" => true,
        "alertas" => $alertas,
        "enviadas" => $enviadas
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error en notificaciones admin: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudieron cargar las notificaciones."
    ]);
}
?>
