<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/funciones.php";



try {
    $conexion = Database::getConnection();
    $id = $_GET["id"] ?? "";

    if ($id === "" || !ctype_digit((string) $id)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "El identificador del corte no es válido."
        ]);
        exit;
    }

    $consulta = $conexion->prepare(SQL_CORTES . " WHERE c.id = ?");
    $consulta->execute([$id]);
    $corte = $consulta->fetch();

    if (!$corte || ($corte["publicado"] != 1 && !esAdmin())) {
        echo json_encode([
            "success" => false,
            "mensaje" => "No se encontró el corte solicitado."
        ]);
        exit;
    }

    $consulta = $conexion->prepare("SELECT descripcion, fecha FROM actualizaciones_corte WHERE corte_id = ? ORDER BY fecha DESC, id DESC");
    $consulta->execute([$id]);
    $actualizaciones = $consulta->fetchAll();

    // comentarios de los usuarios
    $sql = "SELECT co.comentario, co.fecha, u.nombre
            FROM comentarios co
            INNER JOIN usuarios u ON u.id = co.usuario_id
            WHERE co.corte_id = ?
            ORDER BY co.fecha DESC, co.id DESC";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([$id]);
    $comentarios = $consulta->fetchAll();

    echo json_encode([
        "success" => true,
        "corte" => $corte,
        "actualizaciones" => $actualizaciones,
        "comentarios" => $comentarios,
        "puedeComentar" => isset($_SESSION["usuario_id"]) && $corte["publicado"] == 1
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error al obtener detalle: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudo cargar el detalle del corte."
    ]);
}
?>
