<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";

try {
    $conexion = Database::getConnection();

    $id = $_POST["id"] ?? "";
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

    if(
        $id === "" ||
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

    $sql = "UPDATE cortes SET titulo = ?, provincia_corte = ?, canton_corte = ?, distrito_corte = ?, fecha_inicio = ?, hora_inicio = ?, fecha_fin = ?, hora_fin = ?, estado = ?, razon = ?, borrado = ? WHERE id = ?";
    $actualizarCorte = $conexion->prepare($sql);
    $actualizarCorte->execute([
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
        $borrado,
        $id
    ]);

    echo json_encode([
        "success" => true,
        "mensaje" => "Corte actualizado correctamente."
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al actualizar el corte: " . $e->getMessage()
    ]);
} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error inesperado: " . $e->getMessage()
    ]);
}
?>