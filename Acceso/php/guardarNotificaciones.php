<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";

requiereLogin();



try {
    $conexion = Database::getConnection();
    $usuarioId = $_SESSION["usuario_id"];

    // los switches llegan como "1" o "0"
    $alertas = ($_POST["alertasActivas"] ?? "0") === "1" ? 1 : 0;
    $programados = ($_POST["programados"] ?? "0") === "1" ? 1 : 0;
    $activos = ($_POST["activos"] ?? "0") === "1" ? 1 : 0;
    $restablecimiento = ($_POST["restablecimiento"] ?? "0") === "1" ? 1 : 0;
    $web = ($_POST["web"] ?? "0") === "1" ? 1 : 0;
    $correo = ($_POST["correo"] ?? "0") === "1" ? 1 : 0;
    $zonas = json_decode($_POST["zonas"] ?? "[]", true);

    if (!is_array($zonas)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Las zonas enviadas no son válidas."
        ]);
        exit;
    }

    if ($alertas === 1 && count($zonas) === 0) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Agregue al menos una zona de interés."
        ]);
        exit;
    }

    // se revisa cada zona antes de guardar nada
    $zonasLimpias = [];
    foreach ($zonas as $zona) {
        $provinciaId = (int) ($zona["provincia_id"] ?? 0);
        $cantonId = !empty($zona["canton_id"]) ? (int) $zona["canton_id"] : null;
        $distritoId = !empty($zona["distrito_id"]) ? (int) $zona["distrito_id"] : null;
        $comunidad = trim($zona["comunidad"] ?? "");

        $consulta = $conexion->prepare("SELECT id FROM provincias WHERE id = ?");
        $consulta->execute([$provinciaId]);
        $zonaValida = $consulta->fetch() !== false;

        if ($zonaValida && $cantonId !== null) {
            $consulta = $conexion->prepare("SELECT id FROM cantones WHERE id = ? AND provincia_id = ?");
            $consulta->execute([$cantonId, $provinciaId]);
            $zonaValida = $consulta->fetch() !== false;
        }

        if ($zonaValida && $distritoId !== null) {
            $consulta = $conexion->prepare("SELECT id FROM distritos WHERE id = ? AND canton_id = ?");
            $consulta->execute([$distritoId, (int) $cantonId]);
            $zonaValida = $consulta->fetch() !== false;
        }

        // no se puede poner distrito o comunidad sin canton
        if ($cantonId === null && ($distritoId !== null || $comunidad !== "")) {
            $zonaValida = false;
        }

        if (!$zonaValida || mb_strlen($comunidad) > 100) {
            echo json_encode([
                "success" => false,
                "mensaje" => "Una de las zonas de interés no es válida."
            ]);
            exit;
        }

        $zonasLimpias[] = [$provinciaId, $cantonId, $distritoId, $comunidad];
    }

    $conexion->beginTransaction();

    $sql = "INSERT INTO preferencias_notificacion
                (usuario_id, alertas_activas, programados, activos, restablecimiento, canal_web, canal_correo)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                alertas_activas = VALUES(alertas_activas),
                programados = VALUES(programados),
                activos = VALUES(activos),
                restablecimiento = VALUES(restablecimiento),
                canal_web = VALUES(canal_web),
                canal_correo = VALUES(canal_correo)";
    $guardar = $conexion->prepare($sql);
    $guardar->execute([$usuarioId, $alertas, $programados, $activos, $restablecimiento, $web, $correo]);

    $borrar = $conexion->prepare("DELETE FROM zonas_interes WHERE usuario_id = ?");
    $borrar->execute([$usuarioId]);

    $insertar = $conexion->prepare("INSERT INTO zonas_interes (usuario_id, provincia_id, canton_id, distrito_id, comunidad) VALUES (?, ?, ?, ?, ?)");
    foreach ($zonasLimpias as $zona) {
        $insertar->execute([$usuarioId, $zona[0], $zona[1], $zona[2], $zona[3]]);
    }

    $conexion->commit();

    echo json_encode([
        "success" => true,
        "mensaje" => "Tus preferencias de notificación se guardaron correctamente."
    ]);

} catch (Throwable $e) {
    if (isset($conexion) && $conexion->inTransaction()) {
        $conexion->rollBack();
    }
    http_response_code(500);
    error_log("Error al guardar preferencias: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudieron guardar las preferencias."
    ]);
}
?>
