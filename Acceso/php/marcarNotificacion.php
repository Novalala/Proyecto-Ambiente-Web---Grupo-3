<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";

requiereLogin();



try {
    $conexion = Database::getConnection();
    $usuarioId = $_SESSION["usuario_id"];

    if (($_POST["todas"] ?? "") === "1") {
        $actualizar = $conexion->prepare("UPDATE notificaciones SET leida = 1 WHERE usuario_id = ?");
        $actualizar->execute([$usuarioId]);
    } else {
        $id = $_POST["id"] ?? "";

        if ($id === "" || !ctype_digit((string) $id)) {
            echo json_encode([
                "success" => false,
                "mensaje" => "Notificación no válida."
            ]);
            exit;
        }

        $actualizar = $conexion->prepare("UPDATE notificaciones SET leida = 1 WHERE id = ? AND usuario_id = ?");
        $actualizar->execute([$id, $usuarioId]);
    }

    echo json_encode([
        "success" => true,
        "mensaje" => "Notificaciones actualizadas."
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error al marcar notificacion: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudo actualizar la notificación."
    ]);
}
?>
