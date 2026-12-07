<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";

requiereLogin();

// guarda un comentario o resena en un corte publicado

try {
    $conexion = Database::getConnection();

    $corteId = $_POST["corte_id"] ?? "";
    $comentario = trim($_POST["comentario"] ?? "");

    if ($corteId === "" || !ctype_digit((string) $corteId) || $comentario === "") {
        echo json_encode([
            "success" => false,
            "mensaje" => "Escriba un comentario antes de enviarlo."
        ]);
        exit;
    }

    if (mb_strlen($comentario) > 500) {
        echo json_encode([
            "success" => false,
            "mensaje" => "El comentario no puede tener más de 500 caracteres."
        ]);
        exit;
    }

    $consulta = $conexion->prepare("SELECT id FROM cortes WHERE id = ? AND publicado = 1");
    $consulta->execute([$corteId]);

    if (!$consulta->fetch()) {
        echo json_encode([
            "success" => false,
            "mensaje" => "No se encontró el corte."
        ]);
        exit;
    }

    $insertar = $conexion->prepare("INSERT INTO comentarios (corte_id, usuario_id, comentario) VALUES (?, ?, ?)");
    $insertar->execute([$corteId, $_SESSION["usuario_id"], $comentario]);

    echo json_encode([
        "success" => true,
        "mensaje" => "Gracias, tu comentario se publicó."
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error al guardar comentario: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudo guardar el comentario."
    ]);
}
?>
