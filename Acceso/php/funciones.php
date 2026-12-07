<?php

const SQL_CORTES = "SELECT c.*,
        p.id AS provincia_id, p.nombre AS provincia_corte,
        ca.id AS canton_id, ca.nombre AS canton_corte,
        d.nombre AS distrito_corte
    FROM cortes c
    INNER JOIN distritos d ON d.id = c.distrito_id
    INNER JOIN cantones ca ON ca.id = d.canton_id
    INNER JOIN provincias p ON p.id = ca.provincia_id";

const ESTADOS_CORTE = ["programado", "activo", "finalizado"];

// revisa que el distrito sea del canton y el canton de la provincia
function ubicacionValida(PDO $conexion, $provinciaId, $cantonId, $distritoId)
{
    $sql = "SELECT d.id FROM distritos d
            INNER JOIN cantones c ON c.id = d.canton_id
            WHERE d.id = ? AND c.id = ? AND c.provincia_id = ?";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([(int) $distritoId, (int) $cantonId, (int) $provinciaId]);
    return $consulta->fetch() !== false;
}

// reglas de la contrasena
function contrasenaSegura($contrasena)
{
    return strlen($contrasena) >= 8
        && preg_match('/[A-ZÁÉÍÓÚÑ]/u', $contrasena)
        && preg_match('/[0-9]/', $contrasena);
}


function validarDatosCorte(PDO $conexion, array $datos)
{
    foreach (["titulo", "provincia", "canton", "distrito", "fechaInicio", "horaInicio", "fechaFin", "horaFin", "estado", "razon"] as $campo) {
        if ($datos[$campo] === "") {
            return "Complete todos los campos obligatorios.";
        }
    }

    if (mb_strlen($datos["titulo"]) > 100) {
        return "El título no puede tener más de 100 caracteres.";
    }

    if (mb_strlen($datos["razon"]) > 255 || mb_strlen($datos["comunidades"]) > 255) {
        return "El motivo y las comunidades no pueden tener más de 255 caracteres.";
    }

    if (!in_array($datos["estado"], ESTADOS_CORTE, true)) {
        return "El estado seleccionado no es válido.";
    }

    if (!ubicacionValida($conexion, $datos["provincia"], $datos["canton"], $datos["distrito"])) {
        return "La ubicación seleccionada no es válida.";
    }

    $inicio = strtotime($datos["fechaInicio"] . " " . $datos["horaInicio"]);
    $fin = strtotime($datos["fechaFin"] . " " . $datos["horaFin"]);

    if ($inicio === false || $fin === false) {
        return "Las fechas u horas no tienen un formato válido.";
    }

    if ($fin <= $inicio) {
        return "La fecha de restablecimiento debe ser posterior a la fecha de inicio.";
    }

    return "";
}


function generarNotificaciones(PDO $conexion, $corteId)
{
    $consulta = $conexion->prepare(SQL_CORTES . " WHERE c.id = ?");
    $consulta->execute([$corteId]);
    $corte = $consulta->fetch();

    if (!$corte || $corte["publicado"] != 1) {
        return 0;
    }

    $tipos = [
        "programado" => ["columna" => "programados", "tipo" => "programado", "texto" => "Nuevo corte programado: "],
        "activo" => ["columna" => "activos", "tipo" => "actualizacion", "texto" => "Actualización del corte: "],
        "finalizado" => ["columna" => "restablecimiento", "tipo" => "restablecimiento", "texto" => "Servicio restablecido: "]
    ];
    $tipo = $tipos[$corte["estado"]];
    $mensaje = $tipo["texto"] . $corte["titulo"];


    $sql = "INSERT INTO notificaciones (usuario_id, corte_id, tipo, mensaje)
            SELECT DISTINCT p.usuario_id, ?, ?, ?
            FROM preferencias_notificacion p
            INNER JOIN zonas_interes z ON z.usuario_id = p.usuario_id
            WHERE p.alertas_activas = 1
              AND p.canal_web = 1
              AND p." . $tipo["columna"] . " = 1
              AND z.provincia_id = ?
              AND (z.canton_id IS NULL OR z.canton_id = ?)
              AND (z.distrito_id IS NULL OR z.distrito_id = ?)
              AND (z.comunidad = '' OR ? = '' OR ? LIKE CONCAT('%', z.comunidad, '%'))";

    $insertar = $conexion->prepare($sql);
    $insertar->execute([
        $corte["id"],
        $tipo["tipo"],
        $mensaje,
        $corte["provincia_id"],
        $corte["canton_id"],
        $corte["distrito_id"],
        $corte["comunidades"],
        $corte["comunidades"]
    ]);

    return $insertar->rowCount();
}
