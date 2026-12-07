<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/funciones.php";

requiereLogin();


try {
    $conexion = Database::getConnection();
    $usuarioId = $_SESSION["usuario_id"];

    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $provincia = $_POST["provincia"] ?? "";
    $canton = $_POST["canton"] ?? "";
    $distrito = $_POST["distrito"] ?? "";
    $contrasenaActual = $_POST["contrasenaActual"] ?? "";
    $nuevaContrasena = $_POST["nuevaContrasena"] ?? "";

    if ($nombre === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Revise el nombre y el correo electrónico."
        ]);
        exit;
    }

    if (!ubicacionValida($conexion, $provincia, $canton, $distrito)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "La ubicación seleccionada no es válida."
        ]);
        exit;
    }

    $consulta = $conexion->prepare("SELECT correo, contrasena FROM usuarios WHERE id = ?");
    $consulta->execute([$usuarioId]);
    $actual = $consulta->fetch();

    $cambiaCorreo = strtolower($correo) !== strtolower($actual["correo"]);
    $cambiaContrasena = $nuevaContrasena !== "";

    // para cambiar el correo o la contrasena se pide la contrasena actual
    if ($cambiaCorreo || $cambiaContrasena) {
        if (!password_verify($contrasenaActual, $actual["contrasena"])) {
            echo json_encode([
                "success" => false,
                "mensaje" => "La contraseña actual no es correcta."
            ]);
            exit;
        }
    }

    if ($cambiaCorreo) {
        $consulta = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ? AND id <> ?");
        $consulta->execute([$correo, $usuarioId]);
        if ($consulta->fetch()) {
            echo json_encode([
                "success" => false,
                "mensaje" => "Ese correo ya está registrado en otra cuenta."
            ]);
            exit;
        }
    }

    if ($cambiaContrasena && !contrasenaSegura($nuevaContrasena)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "La nueva contraseña debe tener al menos 8 caracteres, una mayúscula y un número."
        ]);
        exit;
    }

    $sql = "UPDATE usuarios SET nombre = ?, correo = ?, distrito_id = ? WHERE id = ?";
    $actualizar = $conexion->prepare($sql);
    $actualizar->execute([$nombre, $correo, (int) $distrito, $usuarioId]);

    if ($cambiaContrasena) {
        $hash = password_hash($nuevaContrasena, PASSWORD_DEFAULT);
        $actualizar = $conexion->prepare("UPDATE usuarios SET contrasena = ? WHERE id = ?");
        $actualizar->execute([$hash, $usuarioId]);
    }

    // se actualiza tambien lo que esta guardado en la sesion
    $_SESSION["nombre"] = $nombre;
    $_SESSION["correo"] = $correo;

    echo json_encode([
        "success" => true,
        "mensaje" => "Tus datos se actualizaron correctamente."
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error al actualizar perfil: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "Ocurrió un error al guardar los cambios."
    ]);
}
?>
