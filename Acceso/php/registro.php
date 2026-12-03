<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";

try{
    //Obtener conexion con la base de datos
    $conexion = Database::getConnection();

    //Obtener datos del formulario
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $contrasena = $_POST["contrasena"] ?? "";
    $provincia = trim($_POST["provincia"] ?? "");
    $canton = trim($_POST["canton"] ?? "");
    $distrito = trim($_POST["distrito"] ?? "");
    $rol = trim($_POST["rol"] ?? "");

    //Validar campos
    if (
        $nombre === "" ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
        $contrasena === "" ||
        $provincia === "" ||
        $canton === "" ||
        $distrito === "" ||
        !in_array($rol, ["Admin", "Usuario"], true)
    ) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Complete todos los campos correctamente"
        ]);
        exit;
    }

    //Verificar si el correo ya existe
    $consulta = $conexion->prepare(
        "SELECT id FROM usuarios WHERE correo = ?"
    );

    $consulta->execute([$correo]);

    if ($consulta->fetch()){
        echo json_encode([
            "success" => false,
            "mensaje" => "Este correo ya se encuentra registrado"
        ]);
        exit;
    }

    //Encriptar contraseña
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    //Insertar usuario
    $sql = "INSERT INTO usuarios
        (nombre, correo, contrasena, provincia, canton, distrito, rol)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

    $insertar = $conexion->prepare($sql);

    $insertar->execute([
        $nombre,
        $correo,
        $hash,
        $provincia,
        $canton,
        $distrito,
        $rol
    ]);

    echo json_encode([
        "success" => true,
        "mensaje" => "¡Su cuenta se ha creado correctamente!"
    ]);

} catch (PDOException $e){
    http_response_code(500);
    error_log("Error de registro: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "Ocurrió un error al registrar el usuario"
    ]);

} catch (Throwable $e){
    http_response_code(500);
    error_log("Error de registro: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "Ocurrió un error interno en el servidor"
    ]);
}
?>