<?php

header("Content-Type: text/html; charset=UTF-8");
require_once __DIR__ . "/config.php";

$revisiones = [];

function agregar(&$revisiones, $ok, $texto, $ayuda = "")
{
    $revisiones[] = ["ok" => $ok, "texto" => $texto, "ayuda" => $ayuda];
}

// 1. version de php (Database.php usa propiedades con tipo, necesita 7.4 o mas)
agregar($revisiones, version_compare(PHP_VERSION, "7.4.0", ">="),
    "Versión de PHP: " . PHP_VERSION,
    "Se necesita PHP 7.4 o más nuevo. Actualice XAMPP.");

// 2. extensiones
agregar($revisiones, extension_loaded("pdo_mysql"), "Extensión pdo_mysql",
    "Active extension=pdo_mysql en php.ini y reinicie Apache.");
agregar($revisiones, extension_loaded("mbstring"), "Extensión mbstring",
    "Active extension=mbstring en php.ini y reinicie Apache.");

// 3. conexion
$conexion = null;
try {
    $conexion = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    agregar($revisiones, true, "Conexión a la base de datos '" . DB_NAME . "'");
} catch (Throwable $e) {
    agregar($revisiones, false, "Conexión a la base de datos '" . DB_NAME . "'",
        "MySQL apagado, la base no existe o el usuario/contraseña de config.php no coinciden. Detalle: " . $e->getMessage());
}

if ($conexion) {
    // 4. tablas y cantidad de registros
    $esperado = ["provincias" => 7, "cantones" => 84, "distritos" => 492];
    $tablas = ["provincias", "cantones", "distritos", "usuarios", "cortes", "preferencias_notificacion",
               "zonas_interes", "notificaciones", "comentarios", "actualizaciones_corte"];

    foreach ($tablas as $tabla) {
        try {
            $total = (int) $conexion->query("SELECT COUNT(*) FROM `" . $tabla . "`")->fetchColumn();
            if (isset($esperado[$tabla])) {
                agregar($revisiones, $total === $esperado[$tabla], "Tabla $tabla: $total registros (deberían ser " . $esperado[$tabla] . ")",
                    "La tabla está incompleta. Importe de nuevo DataBase.sql completo.");
            } else {
                agregar($revisiones, true, "Tabla $tabla: $total registros");
            }
        } catch (Throwable $e) {
            agregar($revisiones, false, "Tabla $tabla", "No existe. La base es de una versión vieja: importe de nuevo DataBase.sql.");
        }
    }

    // 5. usuarios tiene que tener distrito_id (la version vieja tenia provincia, canton y distrito en texto)
    try {
        $columna = $conexion->query("SHOW COLUMNS FROM usuarios LIKE 'distrito_id'")->fetch();
        agregar($revisiones, $columna !== false, "Columna usuarios.distrito_id",
            "La tabla usuarios es la versión vieja. Importe de nuevo DataBase.sql.");
    } catch (Throwable $e) {
        // ya se reporto arriba que falta la tabla
    }

    // 6. llaves foraneas de las ubicaciones
    try {
        $sql = "SELECT TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = ? AND REFERENCED_TABLE_NAME IN ('provincias', 'cantones', 'distritos')
                ORDER BY TABLE_NAME, COLUMN_NAME";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([DB_NAME]);
        $llaves = [];
        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $llaves[] = $fila["TABLE_NAME"] . "." . $fila["COLUMN_NAME"] . " → " . $fila["REFERENCED_TABLE_NAME"];
        }
        $necesarias = ["cantones.provincia_id → provincias", "distritos.canton_id → cantones",
                       "usuarios.distrito_id → distritos", "cortes.distrito_id → distritos"];
        $faltan = array_diff($necesarias, $llaves);
        agregar($revisiones, count($faltan) === 0, "Llaves foráneas: " . implode(", ", $llaves),
            "Faltan: " . implode(", ", $faltan) . ". Importe de nuevo DataBase.sql.");
    } catch (Throwable $e) {
        agregar($revisiones, false, "Llaves foráneas", $e->getMessage());
    }

    // 7. una prueba real: cantones de San Jose y distritos de Desamparados
    try {
        $cantones = (int) $conexion->query("SELECT COUNT(*) FROM cantones WHERE provincia_id = 1")->fetchColumn();
        $distritos = (int) $conexion->query("SELECT COUNT(*) FROM distritos WHERE canton_id = 103")->fetchColumn();
        agregar($revisiones, $cantones === 20 && $distritos === 13,
            "Cascada de prueba: San José tiene $cantones cantones (20) y Desamparados $distritos distritos (13)",
            "Los datos de ubicaciones no están completos. Importe de nuevo DataBase.sql.");
    } catch (Throwable $e) {
        // ya se reporto arriba
    }
}

// se hace con un foreach normal para que esta pagina funcione hasta con php viejo
$todoBien = true;
foreach ($revisiones as $r) {
    if (!$r["ok"]) {
        $todoBien = false;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico - Cortes de Agua</title>
    <style>
        body { font-family: Arial, sans-serif; background: #F5FAFE; color: #00498B; max-width: 860px; margin: 30px auto; padding: 0 15px; }
        li { background: #fff; margin-bottom: 8px; padding: 12px 14px; border-radius: 8px; list-style: none; border-left: 5px solid #198754; }
        li.mal { border-left-color: #C0392B; }
        small { display: block; color: #C0392B; margin-top: 4px; }
        .resumen { padding: 14px; border-radius: 8px; font-weight: bold; color: #fff; background: <?= $todoBien ? "#198754" : "#C0392B" ?>; }
        ul { padding: 0; }
    </style>
</head>
<body>
    <h1>Diagnóstico del proyecto</h1>
    <p class="resumen"><?= $todoBien ? "Todo está bien. Los selects de provincia, cantón y distrito deberían cargar." : "Hay problemas. Revise los puntos en rojo." ?></p>
    <ul>
        <?php foreach ($revisiones as $r): ?>
            <li class="<?= $r["ok"] ? "" : "mal" ?>">
                <?= $r["ok"] ? "✔" : "✘" ?> <?= htmlspecialchars($r["texto"]) ?>
                <?php if (!$r["ok"] && $r["ayuda"] !== ""): ?><small><?= htmlspecialchars($r["ayuda"]) ?></small><?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
