<?php
    header("Content-Type: application/json; charset=UTF-8");
    require_once __DIR__ . "/Database.php";
    // CAMBIO: solo el admin carga un corte para editarlo
    require_once __DIR__ . "/sesion.php";
    require_once __DIR__ . "/funciones.php";

    requiereAdmin();

    try {
        $conexion = Database::getConnection();
        $id = $_GET["id"] ?? "";

        if ($id === "" || !is_numeric($id)) {
            echo json_encode([
                "success" => false,
                "mensaje" => "ID del corte no es válido."
            ]);
            exit;
        }

        $sql = SQL_CORTES . " WHERE c.id = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id]);
        $corte = $consulta->fetch();

        if(!$corte) {
            echo json_encode([
                "success" => false,
                "mensaje" => "Corte no encontrado."
            ]);
            exit;
        }

        echo json_encode([
            "success" => true,
            "corte" => $corte
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Error al obtener el corte: " . $e->getMessage()
        ]);
    } catch (Throwable $e) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Error inesperado: " . $e->getMessage()
        ]);
    }
?>