<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/sesion.php";

requiereLogin();

// devuelve los datos del usuario con sesion iniciada
// el formato es el mismo que tenia el usuario de ejemplo de sesion.js

try {
    $conexion = Database::getConnection();
    $usuarioId = $_SESSION["usuario_id"];

    $sql = "SELECT u.id, u.nombre, u.correo, u.rol,
                p.id AS provincia_id, p.nombre AS provincia,
                c.id AS canton_id, c.nombre AS canton,
                d.id AS distrito_id, d.nombre AS distrito
            FROM usuarios u
            INNER JOIN distritos d ON d.id = u.distrito_id
            INNER JOIN cantones c ON c.id = d.canton_id
            INNER JOIN provincias p ON p.id = c.provincia_id
            WHERE u.id = ?";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([$usuarioId]);
    $usuario = $consulta->fetch();

    if (!$usuario) {
        // el usuario ya no existe, entonces se cierra la sesion
        session_destroy();
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "mensaje" => "La sesión ya no es válida."
        ]);
        exit;
    }

    // preferencias de notificacion (si no tiene fila se usan los valores por defecto)
    $consulta = $conexion->prepare("SELECT * FROM preferencias_notificacion WHERE usuario_id = ?");
    $consulta->execute([$usuarioId]);
    $preferencias = $consulta->fetch();

    if (!$preferencias) {
        $preferencias = [
            "alertas_activas" => 1, "programados" => 1, "activos" => 1,
            "restablecimiento" => 1, "canal_web" => 1, "canal_correo" => 0
        ];
    }

    // zonas de interes con los nombres para mostrarlas
    $sql = "SELECT z.provincia_id, p.nombre AS provincia,
                z.canton_id, IFNULL(c.nombre, '') AS canton,
                z.distrito_id, IFNULL(d.nombre, '') AS distrito,
                z.comunidad
            FROM zonas_interes z
            INNER JOIN provincias p ON p.id = z.provincia_id
            LEFT JOIN cantones c ON c.id = z.canton_id
            LEFT JOIN distritos d ON d.id = z.distrito_id
            WHERE z.usuario_id = ?
            ORDER BY z.id";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([$usuarioId]);
    $zonas = $consulta->fetchAll();

    // cantidad de notificaciones sin leer para el numerito de la barra
    $consulta = $conexion->prepare("SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ? AND leida = 0");
    $consulta->execute([$usuarioId]);
    $noLeidas = (int) $consulta->fetchColumn();

    $usuario["no_leidas"] = $noLeidas;
    $usuario["notificaciones"] = [
        "alertasActivas" => $preferencias["alertas_activas"] == 1,
        "zonas" => $zonas,
        "tipos" => [
            "programados" => $preferencias["programados"] == 1,
            "activos" => $preferencias["activos"] == 1,
            "restablecimiento" => $preferencias["restablecimiento"] == 1
        ],
        "canales" => [
            "web" => $preferencias["canal_web"] == 1,
            "correo" => $preferencias["canal_correo"] == 1
        ]
    ];

    echo json_encode([
        "success" => true,
        "usuario" => $usuario
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error al obtener usuario: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudieron cargar los datos del usuario."
    ]);
}
?>
