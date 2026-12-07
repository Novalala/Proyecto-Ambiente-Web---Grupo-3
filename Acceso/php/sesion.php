<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// corta la peticion si no hay nadie con sesion iniciada
function requiereLogin()
{
    if (!isset($_SESSION["usuario_id"])) {
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "mensaje" => "Debe iniciar sesión para continuar."
        ]);
        exit;
    }
}


function requiereAdmin()
{
    requiereLogin();

    if (($_SESSION["rol"] ?? "") !== "Admin") {
        http_response_code(403);
        echo json_encode([
            "success" => false,
            "mensaje" => "No tiene permisos para realizar esta acción."
        ]);
        exit;
    }
}

function esAdmin()
{
    return ($_SESSION["rol"] ?? "") === "Admin";
}
