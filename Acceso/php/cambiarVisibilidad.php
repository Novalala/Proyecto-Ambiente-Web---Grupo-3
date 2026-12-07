<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/funciones.php";

requiereAdmin();



try {
    $conexion = Database::getConnection();

    $id = $_POST["id"] ?? "";
    $publicado = $_POST["publicado"] ?? "";

    if ($id === "" || !ctype_digit((string) $id) || !in_array($publicado, ["0", "1"], true)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Datos no válidos."
        ]);
        exit;
    }

    $consulta = $conexion->prepare("SELECT publicado FROM cortes WHERE id = ?");
    $consulta->execute([$id]);
    $corte = $consulta->fetch();

    if (!$corte) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Corte no encontrado."
        ]);
        exit;
    }

    $actualizar = $conexion->prepare("UPDATE cortes SET publicado = ? WHERE id = ?");
    $actualizar->execute([(int) $publicado, $id]);

    // solo se avisa a los usuarios cuando pasa de borrador a publicado
    $avisados = 0;
    if ($corte["publicado"] == 0 && $publicado === "1") {
        $avisados = generarNotificaciones($conexion, (int) $id);
    }

    echo json_encode([
        "success" => true,
        "mensaje" => $publicado === "1"
            ? "Corte publicado. Se notificó a " . $avisados . " usuario(s)."
            : "Corte ocultado. Ya no aparece en las consultas públicas.",
        "notificados" => $avisados
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error al cambiar visibilidad: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudo cambiar la visibilidad del corte."
    ]);
}
?>
