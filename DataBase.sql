CREATE DATABASE cortes_agua
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE cortes_agua;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    provincia VARCHAR(50) NOT NULL,
    canton VARCHAR(100) NOT NULL,
    distrito VARCHAR(100) NOT NULL,
    rol ENUM('Admin', 'Usuario') NOT NULL DEFAULT 'Usuario',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);