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

CREATE TABLE cortes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(30) NOT NULL,
    provincia_corte VARCHAR(30) NOT NULL,
    canton_corte VARCHAR(30) NOT NULL,
    distrito_corte VARCHAR(30) NOT NULL,
    fecha_inicio DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    fecha_fin DATE NOT NULL,
    hora_fin TIME NOT NULL,
    estado VARCHAR(30) NOT NULL,
    razon VARCHAR(255) NOT NULL,
    borrado BOOLEAN NOT NULL DEFAULT FALSE
);