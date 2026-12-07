<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";



try {
    $conexion = Database::getConnection();
    $tipo = $_GET["tipo"] ?? "provincias";

    if ($tipo === "provincias") {
        $consulta = $conexion->prepare("SELECT id, nombre FROM provincias ORDER BY id");
        $consulta->execute();
    } elseif ($tipo === "cantones") {
        $provincia = (int) ($_GET["provincia"] ?? 0);
        $consulta = $conexion->prepare("SELECT id, nombre FROM cantones WHERE provincia_id = ? ORDER BY id");
        $consulta->execute([$provincia]);
    } elseif ($tipo === "distritos") {
        $canton = (int) ($_GET["canton"] ?? 0);
        $consulta = $conexion->prepare("SELECT id, nombre FROM distritos WHERE canton_id = ? ORDER BY id");
        $consulta->execute([$canton]);
    } else {
        echo json_encode([
            "success" => false,
            "mensaje" => "Tipo de ubicación no válido."
        ]);
        exit;
    }

    $datos = $consulta->fetchAll();


    if ($tipo === "provincias" && count($datos) === 0) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "mensaje" => "La tabla provincias está vacía. Importe de nuevo DataBase.sql completo en phpMyAdmin."
        ]);
        exit;
    }


    echo json_encode([
        "success" => true,
        "datos" => $datos
    ], JSON_INVALID_UTF8_SUBSTITUTE);

} catch (PDOException $e) {
    http_response_code(500);
    error_log("Error en ubicaciones: " . $e->getMessage());


    $mensaje = $e->getCode() === "42S02"
        ? "No existen las tablas de ubicaciones. Importe de nuevo DataBase.sql en phpMyAdmin."
        : "No se pudo conectar con la base de datos. Revise que MySQL esté encendido y los datos de config.php.";

    echo json_encode([
        "success" => false,
        "mensaje" => $mensaje
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error en ubicaciones: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudieron cargar las ubicaciones."
    ]);
}
?>
