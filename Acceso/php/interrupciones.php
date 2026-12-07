<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/funciones.php";



const POR_PAGINA = 6;

try {
    $conexion = Database::getConnection();

    $busqueda = trim($_GET["busqueda"] ?? "");
    $provincia = (int) ($_GET["provincia"] ?? 0);
    $canton = (int) ($_GET["canton"] ?? 0);
    $distrito = (int) ($_GET["distrito"] ?? 0);
    $estado = $_GET["estado"] ?? "";
    $desde = $_GET["desde"] ?? "";
    $hasta = $_GET["hasta"] ?? "";
    $tipo = $_GET["tipo"] ?? "";
    $pagina = max(1, (int) ($_GET["pagina"] ?? 1));

    $condiciones = ["c.publicado = 1"];
    $parametros = [];

    if ($busqueda !== "") {
        $condiciones[] = "(c.titulo LIKE ? OR c.comunidades LIKE ? OR c.razon LIKE ?
                          OR d.nombre LIKE ? OR ca.nombre LIKE ? OR p.nombre LIKE ?)";
        $texto = "%" . $busqueda . "%";
        array_push($parametros, $texto, $texto, $texto, $texto, $texto, $texto);
    }

    if ($provincia > 0) {
        $condiciones[] = "p.id = ?";
        $parametros[] = $provincia;
    }

    if ($canton > 0) {
        $condiciones[] = "ca.id = ?";
        $parametros[] = $canton;
    }

    if ($distrito > 0) {
        $condiciones[] = "d.id = ?";
        $parametros[] = $distrito;
    }

    if (in_array($estado, ESTADOS_CORTE, true)) {
        $condiciones[] = "c.estado = ?";
        $parametros[] = $estado;
    }

    // rango de fechas: se muestran los cortes que caen dentro del rango
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $desde)) {
        $condiciones[] = "c.fecha_fin >= ?";
        $parametros[] = $desde;
    }

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $hasta)) {
        $condiciones[] = "c.fecha_inicio <= ?";
        $parametros[] = $hasta;
    }

    // proximos = los que todavia no terminan, anteriores = los finalizados
    if ($tipo === "proximos") {
        $condiciones[] = "c.estado <> 'finalizado'";
    } elseif ($tipo === "anteriores") {
        $condiciones[] = "c.estado = 'finalizado'";
    }

    $where = " WHERE " . implode(" AND ", $condiciones);

    // total de resultados para la paginacion
    $consulta = $conexion->prepare("SELECT COUNT(*) FROM (" . SQL_CORTES . $where . ") resultados");
    $consulta->execute($parametros);
    $total = (int) $consulta->fetchColumn();

    $totalPaginas = max(1, (int) ceil($total / POR_PAGINA));
    $pagina = min($pagina, $totalPaginas);
    $inicio = ($pagina - 1) * POR_PAGINA;

    // primero los activos, luego los programados y al final los finalizados
    $orden = $tipo === "anteriores" ? "DESC" : "ASC";
    $sql = SQL_CORTES . $where . "
        ORDER BY FIELD(c.estado, 'activo', 'programado', 'finalizado'),
                 c.fecha_inicio " . $orden . ", c.hora_inicio " . $orden . "
        LIMIT " . (int) $inicio . ", " . POR_PAGINA;

    $consulta = $conexion->prepare($sql);
    $consulta->execute($parametros);

    echo json_encode([
        "success" => true,
        "cortes" => $consulta->fetchAll(),
        "total" => $total,
        "pagina" => $pagina,
        "totalPaginas" => $totalPaginas
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log("Error al consultar interrupciones: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudieron consultar los cortes."
    ]);
}
?>
