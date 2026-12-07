<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/funciones.php";

requiereAdmin();

try{
    // Obtener conexion con la base de datos
    $conexion = Database::getConnection();


    $titulo = trim($_POST["titulo"] ?? "");
    $provincia = trim($_POST["provincia"] ?? "");
    $canton = trim($_POST["canton"] ?? "");
    $distrito = trim($_POST["distrito"] ?? "");
    $fechaInicio = $_POST["fechaInicio"] ?? "";
    $horaInicio = $_POST["horaInicio"] ?? "";
    $fechaFin = $_POST["fechaFin"] ?? "";
    $horaFin = $_POST["horaFin"] ?? "";
    $estado = trim($_POST["estado"] ?? "");
    $razon = trim($_POST["razon"] ?? "");

    $publicado = ($_POST["publicado"] ?? "0") === "1" ? 1 : 0;

    $comunidades = trim($_POST["comunidades"] ?? "");
    $observaciones = trim($_POST["observaciones"] ?? "");


    $error = validarDatosCorte($conexion, [
        "titulo" => $titulo,
        "provincia" => $provincia,
        "canton" => $canton,
        "distrito" => $distrito,
        "fechaInicio" => $fechaInicio,
        "horaInicio" => $horaInicio,
        "fechaFin" => $fechaFin,
        "horaFin" => $horaFin,
        "estado" => $estado,
        "razon" => $razon,
        "comunidades" => $comunidades
    ]);

    if ($error !== "") {
        echo json_encode([
            "success" => false,
            "mensaje" => $error
        ]);
        exit;
    }


    $sql = "INSERT INTO cortes (titulo, distrito_id, comunidades, fecha_inicio, hora_inicio, fecha_fin, hora_fin, estado, razon, observaciones, publicado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $insertarCorte = $conexion->prepare($sql);
    $insertarCorte->execute([
        $titulo, 
        (int) $distrito, 
        $comunidades, 
        $fechaInicio, 
        $horaInicio, 
        $fechaFin, 
        $horaFin, 
        $estado, 
        $razon, 
        $observaciones === "" ? null : $observaciones,
        $publicado
    ]);


    $avisados = 0;
    if ($publicado === 1) {
        $avisados = generarNotificaciones($conexion, (int) $conexion->lastInsertId());
    }

    echo json_encode([
        "success" => true,
        "mensaje" => $publicado === 1
            ? "Corte publicado correctamente. Se notificó a " . $avisados . " usuario(s)."
            : "Corte guardado como borrador."
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al registrar el corte: " . $e->getMessage()
    ]);
} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error inesperado: " . $e->getMessage()
    ]);
}

?>