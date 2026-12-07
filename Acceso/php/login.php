<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";

try{
    //Obtener la conexion con la base de datos
    $conexion = Database::getConnection();
    $correo = trim($_POST["correo"] ?? "");
    $contrasena = $_POST["contrasena"] ?? "";

    //Validar campos
    if ($correo === "" || $contrasena === ""){
        echo json_encode([
            "success" => false,
            "mensaje" => "Ingrese su correo y contraseña."
        ]);
        exit;
    }

    //Buscar al usuario por correo
    $sql = "SELECT * FROM usuarios WHERE correo = ?";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([$correo]);

    $usuario = $consulta->fetch();

    //Verificar usuario y contraseña
    if ($usuario && password_verify($contrasena, $usuario["contrasena"])){
        //Crear sesion
        session_regenerate_id(true);
        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["correo"] = $usuario["correo"];
        $_SESSION["rol"] = $usuario["rol"];

        echo json_encode([
            "success" => true,
            "mensaje" => "¡Bienvenido, " . $usuario["nombre"] . "!",
            "usuario" => [
                "id" => $usuario["id"],
                "nombre" => $usuario["nombre"],
                "correo" => $usuario["correo"],
                "rol" => $usuario["rol"]
            ]
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "mensaje" => "Correo electrónico o contraseña incorrectos"
        ]);
    }

} catch (PDOException $e){
    http_response_code(500);
    error_log("Error de login: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "Ocurrió un error al conectar con la base de datos"
    ]);

} catch (Throwable $e){
    http_response_code(500);
    error_log("Error de login: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "Ocurrió un error interno en el servidor"
    ]);
}
?>