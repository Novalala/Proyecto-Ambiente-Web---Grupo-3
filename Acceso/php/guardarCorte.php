<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";

try{
    // Obtener conexion con la base de datos
    $conexion = Database::getConnection();

    // Obtener datos del formulario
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
    $borrado = isset($_POST["borrado"]) ? 1 : 0;

    if (
        $titulo === "" ||
        $provincia === "" ||
        $canton === "" ||
        $distrito === "" ||
        $fechaInicio === "" ||
        $horaInicio === "" ||
        $fechaFin === "" ||
        $horaFin === "" ||
        $estado === "" ||
        $razon === ""
    ) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Complete todos los campos correctamente."
        ]);
        exit;
    }

    $sql = "INSERT INTO cortes (titulo, provincia_corte, canton_corte, distrito_corte, fecha_inicio, hora_inicio, fecha_fin, hora_fin, estado, razon, borrado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $insertarCorte = $conexion->prepare($sql);
    $insertarCorte->execute([
        $titulo, 
        $provincia, 
        $canton, 
        $distrito, 
        $fechaInicio, 
        $horaInicio, 
        $fechaFin, 
        $horaFin, 
        $estado, 
        $razon, 
        $borrado
    ]);

    echo json_encode([
        "success" => true,
        "mensaje" => "Corte registrado correctamente."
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