<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/Database.php";
// CAMBIO: el panel es solo para admin
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/funciones.php";

requiereAdmin();

try{
    $conexion = Database::getConnection();

    $sql = SQL_CORTES . " ORDER BY c.fecha_actualizacion DESC, c.id DESC";
    $consulta = $conexion->prepare($sql);
    $consulta->execute();
    $cortes = $consulta->fetchAll();

    $programados = 0;
    $activos = 0;
    $finalizados = 0;
    $publicados = 0;
    $borradores = 0;
    $alertas = [];
    $ahora = time();

    foreach ($cortes as $corte) {
        if ($corte["publicado"] == 1) {
            $publicados++;
        } else {
            $borradores++;
        }

        $inicioCorte = strtotime($corte["fecha_inicio"] . " " . $corte["hora_inicio"]);
        $finCorte = strtotime($corte["fecha_fin"] . " " . $corte["hora_fin"]);
        if (($corte["estado"] === "programado" && $inicioCorte < $ahora) || ($corte["estado"] === "activo" && $finCorte < $ahora)) {
            $alertas[] = $corte;
        }

        if($corte["publicado"] == 1){
            $estado = strtolower($corte["estado"]);
            if ($estado === "programado") {
                $programados++;
            } elseif ($estado === "activo") {
                $activos++;
            } elseif ($estado === "finalizado") {
                $finalizados++;
            }
        }
    }

    echo json_encode([
        "success" => true,
        "resumen" => [
            "programados" => $programados,
            "activos" => $activos,
            "finalizados" => $finalizados,
            "publicados" => $publicados,
            "borradores" => $borradores
        ],
        "alertas" => $alertas,
        "cortes" => $cortes
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al obtener los cortes: " . $e->getMessage()
    ]);
} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error inesperado: " . $e->getMessage()
    ]);
}
?>