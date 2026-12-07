-- consultas para revisar la base en phpmyadmin (pestana SQL, con la base cortes_agua seleccionada)
-- no cambian nada, solo leen

USE cortes_agua;

-- 1. cantidad de registros: tiene que dar 7, 84 y 492
SELECT
    (SELECT COUNT(*) FROM provincias) AS provincias,
    (SELECT COUNT(*) FROM cantones) AS cantones,
    (SELECT COUNT(*) FROM distritos) AS distritos;

-- 2. llaves foraneas de las ubicaciones
SELECT TABLE_NAME AS tabla, COLUMN_NAME AS columna, REFERENCED_TABLE_NAME AS apunta_a
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'cortes_agua'
  AND REFERENCED_TABLE_NAME IN ('provincias', 'cantones', 'distritos')
ORDER BY TABLE_NAME;

-- 3. la cascada: cantones de san jose (20) y distritos de desamparados (13)
SELECT id, nombre FROM cantones WHERE provincia_id = 1 ORDER BY id;
SELECT id, nombre FROM distritos WHERE canton_id = 103 ORDER BY id;

-- 4. distritos o cantones sin papa (tiene que dar 0 filas)
SELECT d.id, d.nombre FROM distritos d LEFT JOIN cantones c ON c.id = d.canton_id WHERE c.id IS NULL;
SELECT c.id, c.nombre FROM cantones c LEFT JOIN provincias p ON p.id = c.provincia_id WHERE p.id IS NULL;

-- 5. usuarios con su ubicacion completa (despues de registrar uno nuevo tiene que salir aqui)
SELECT u.id, u.nombre, u.correo, u.rol,
       p.nombre AS provincia, c.nombre AS canton, d.nombre AS distrito, u.distrito_id
FROM usuarios u
INNER JOIN distritos d ON d.id = u.distrito_id
INNER JOIN cantones c ON c.id = d.canton_id
INNER JOIN provincias p ON p.id = c.provincia_id
ORDER BY u.id DESC;
