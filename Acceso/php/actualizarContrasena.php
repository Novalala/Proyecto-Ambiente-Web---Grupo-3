<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";

try{
    //Obtener conexion con la base de datos
    $conexion = Database::getConnection();

    //Obtener datos del formulario
    $correo = trim($_POST["correo"] ?? "");
    $nuevaContrasena = $_POST["nuevaContrasena"] ?? "";
    $confirmarContrasena = $_POST["confirmarContrasena"] ?? "";

    //Validar campos
    if (
        $correo === "" ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
        $nuevaContrasena === "" ||
        $confirmarContrasena === ""
    ) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Complete todos los campos correctamente."
        ]);
        exit;
    }

    //Validar longitud de contrasena
    if (strlen($nuevaContrasena) < 8){
        echo json_encode([
            "success" => false,
            "mensaje" => "La contraseña debe tener al menos 8 caracteres"
        ]);
        exit;
    }

    //Verificar que las contrasenas coincidan
    if ($nuevaContrasena !== $confirmarContrasena){
        echo json_encode([
            "success" => false,
            "mensaje" => "Las contraseñas no coinciden"
        ]);
        exit;
    }

    //Buscar el correo en la base de datos
    $sql = "SELECT id FROM usuarios WHERE correo = ?";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([$correo]);
    $usuario = $consulta->fetch();

    //Verificar si el correo existe
    if (!$usuario){
        echo json_encode([
            "success" => false,
            "mensaje" => "No existe una cuenta registrada con ese correo"
        ]);
        exit;
    }

    //Encriptar nueva contrasena
    $hash = password_hash($nuevaContrasena, PASSWORD_DEFAULT);

    //Actualizar contrasena
    $sql = "UPDATE usuarios SET contrasena = ? WHERE id = ?";
    $actualizar = $conexion->prepare($sql);
    $actualizar->execute([
        $hash,
        $usuario["id"]
    ]);

    //Confirmar actualizacion
    echo json_encode([
        "success" => true,
        "mensaje" => "¡Su contraseña se ha actualizado correctamente! Ahora puede iniciar sesión"
    ]);

} catch (PDOException $e){
    http_response_code(500);
    error_log("Error al actualizar contraseña: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "Ocurrió un error al actualizar la contraseña"
    ]);

} catch (Throwable $e){
    http_response_code(500);
    error_log("Error interno: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "Ocurrió un error interno en el servidor"
    ]);
}
?>