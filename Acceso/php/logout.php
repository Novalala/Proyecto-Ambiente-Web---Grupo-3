<?php
header("Content-Type: application/json; charset=UTF-8");
session_start();

// se borra todo lo de la sesion y la cookie
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $datos = session_get_cookie_params();
    setcookie(session_name(), "", time() - 42000, $datos["path"], $datos["domain"], $datos["secure"], $datos["httponly"]);
}

session_destroy();

echo json_encode([
    "success" => true,
    "mensaje" => "Sesión cerrada."
]);
?>
