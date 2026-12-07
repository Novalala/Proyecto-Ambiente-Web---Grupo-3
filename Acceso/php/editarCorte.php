<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/funciones.php";

requiereAdmin();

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
    // CAMBIO: la columna borrado se renombro a publicado (1 = publicado, 0 = borrador)
    $publicado = ($_POST["publicado"] ?? "0") === "1" ? 1 : 0;
    // CAMBIO: campos nuevos del formulario
    $comunidades = trim($_POST["comunidades"] ?? "");
    $observaciones = trim($_POST["observaciones"] ?? "");
    $actualizacion = trim($_POST["actualizacion"] ?? "");

    // CAMBIO: se revisa que el id sea un numero y que el corte exista antes de editar
    if ($id === "" || !ctype_digit((string) $id)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "ID del corte no válido."
        ]);
        exit;
    }

    $consulta = $conexion->prepare("SELECT * FROM cortes WHERE id = ?");
    $consulta->execute([$id]);
    $anterior = $consulta->fetch();

    if (!$anterior) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Corte no encontrado."
        ]);
        exit;
    }

    // CAMBIO: la validacion de campos, ubicacion, estado y fechas se hace en validarDatosCorte()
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

    if ($error === "" && mb_strlen($actualizacion) > 255) {
        $error = "La actualización no puede tener más de 255 caracteres.";
    }

    if ($error !== "") {
        echo json_encode([
            "success" => false,
            "mensaje" => $error
        ]);
        exit;
    }

    // CAMBIO: se guarda el id del distrito en lugar de los tres textos, mas comunidades, observaciones y publicado
    $sql = "UPDATE cortes SET titulo = ?, distrito_id = ?, comunidades = ?, fecha_inicio = ?, hora_inicio = ?, fecha_fin = ?, hora_fin = ?, estado = ?, razon = ?, observaciones = ?, publicado = ? WHERE id = ?";
    $actualizarCorte = $conexion->prepare($sql);
    $actualizarCorte->execute([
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
        $publicado,
        $id
    ]);

    // CAMBIO: si el funcionario escribio una actualizacion se guarda en el historial del corte
    if ($actualizacion !== "") {
        $guardarActualizacion = $conexion->prepare("INSERT INTO actualizaciones_corte (corte_id, usuario_id, descripcion) VALUES (?, ?, ?)");
        $guardarActualizacion->execute([$id, $_SESSION["usuario_id"], $actualizacion]);
    }

    // CAMBIO: se notifica a los usuarios cuando el corte publicado tiene un cambio importante
    // (se acaba de publicar, cambio de estado, cambiaron las fechas u horas, o hay una actualizacion escrita)
    $huboCambio = $anterior["publicado"] == 0
        || $anterior["estado"] !== $estado
        || $anterior["fecha_inicio"] !== $fechaInicio
        || substr($anterior["hora_inicio"], 0, 5) !== substr($horaInicio, 0, 5)
        || $anterior["fecha_fin"] !== $fechaFin
        || substr($anterior["hora_fin"], 0, 5) !== substr($horaFin, 0, 5)
        || $actualizacion !== "";

    $avisados = 0;
    if ($publicado === 1 && $huboCambio) {
        $avisados = generarNotificaciones($conexion, (int) $id);
    }

    echo json_encode([
        "success" => true,
        "mensaje" => "Corte actualizado correctamente." . ($avisados > 0 ? " Se notificó a " . $avisados . " usuario(s)." : "")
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