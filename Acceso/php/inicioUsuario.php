<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/funciones.php";

requiereLogin();



try {
    $conexion = Database::getConnection();
    $usuarioId = $_SESSION["usuario_id"];

    // zona de residencia del usuario
    $sql = "SELECT d.id AS distrito_id, d.nombre AS distrito,
                c.id AS canton_id, c.nombre AS canton, p.nombre AS provincia
            FROM usuarios u
            INNER JOIN distritos d ON d.id = u.distrito_id
            INNER JOIN cantones c ON c.id = d.canton_id
            INNER JOIN provincias p ON p.id = c.provincia_id
            WHERE u.id = ?";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([$usuarioId]);
    $zona = $consulta->fetch();

    // resumen de todo el pais (solo publicados)
    // los finalizados se cuentan solo si terminaron en los ultimos 30 dias
    $sql = "SELECT
                SUM(estado = 'programado') AS programados,
                SUM(estado = 'activo') AS activos,
                SUM(estado = 'finalizado' AND fecha_fin >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)) AS finalizados
            FROM cortes
            WHERE publicado = 1";
    $consulta = $conexion->prepare($sql);
    $consulta->execute();
    $resumen = $consulta->fetch();

    // un corte es "de mi zona" si es del canton donde vive o de alguna de sus zonas de interes
    $condicionZona = "(d.canton_id = ? OR EXISTS (
            SELECT 1 FROM zonas_interes z
            WHERE z.usuario_id = ?
              AND z.provincia_id = ca.provincia_id
              AND (z.canton_id IS NULL OR z.canton_id = d.canton_id)
              AND (z.distrito_id IS NULL OR z.distrito_id = c.distrito_id)
        ))";

    // cortes en mi zona: activos, programados y los finalizados de la ultima semana
    $sql = SQL_CORTES . " WHERE c.publicado = 1 AND " . $condicionZona . "
              AND (c.estado <> 'finalizado' OR c.fecha_fin >= DATE_SUB(CURDATE(), INTERVAL 7 DAY))
            ORDER BY FIELD(c.estado, 'activo', 'programado', 'finalizado'), c.fecha_inicio, c.hora_inicio
            LIMIT 9";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([$zona["canton_id"], $usuarioId]);
    $cortesZona = $consulta->fetchAll();

    // avisos proximos: programados que empiezan en los proximos 7 dias
    $sql = SQL_CORTES . " WHERE c.publicado = 1 AND " . $condicionZona . "
              AND c.estado = 'programado'
              AND c.fecha_inicio BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            ORDER BY c.fecha_inicio, c.hora_inicio
            LIMIT 5";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([$zona["canton_id"], $usuarioId]);
    $proximos = $consulta->fetchAll();

    echo json_encode([
        "success" => true,
        "nombre" => $_SESSION["nombre"] ?? "",
        "zona" => $zona,
        "resumen" => [
            "programados" => (int) $resumen["programados"],
            "activos" => (int) $resumen["activos"],
            "finalizados" => (int) $resumen["finalizados"]
        ],
        "cortesZona" => $cortesZona,
        "proximos" => $proximos
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error en inicio de usuario: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudo cargar la información de inicio."
    ]);
}
?>
