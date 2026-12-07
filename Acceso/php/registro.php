<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";

require_once __DIR__ . "/funciones.php";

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
   
    // cuentas de tipo Usuario, asi nadie puede registrarse como Admin desde la pagina
    $rol = "Usuario";

    //Validar campos
    if (
        $nombre === "" ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
        $contrasena === "" ||
        $provincia === "" ||
        $canton === "" ||
        $distrito === ""
    ) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Complete todos los campos correctamente"
        ]);
        exit;
    }


    if (!ubicacionValida($conexion, $provincia, $canton, $distrito)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Seleccione una provincia, cantón y distrito válidos"
        ]);
        exit;
    }


    if (!contrasenaSegura($contrasena)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "La contraseña debe tener al menos 8 caracteres, una mayúscula y un número"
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
        (nombre, correo, contrasena, distrito_id, rol)
        VALUES (?, ?, ?, ?, ?)";

    $insertar = $conexion->prepare($sql);

    $insertar->execute([
        $nombre,
        $correo,
        $hash,
        (int) $distrito,
        $rol
    ]);


    // asi el usuario recibe avisos de su zona desde que crea la cuenta
    $usuarioId = $conexion->lastInsertId();

    $preferencias = $conexion->prepare("INSERT INTO preferencias_notificacion (usuario_id) VALUES (?)");
    $preferencias->execute([$usuarioId]);

    $zona = $conexion->prepare("INSERT INTO zonas_interes (usuario_id, provincia_id, canton_id, distrito_id) VALUES (?, ?, ?, ?)");
    $zona->execute([$usuarioId, (int) $provincia, (int) $canton, (int) $distrito]);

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