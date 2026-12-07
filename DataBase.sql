-- script unico de la base de datos del proyecto cortes de agua
-- se puede importar completo en phpmyadmin, va en orden: primero las tablas
-- de ubicaciones, despues usuarios y cortes, y al final los datos de prueba
--
-- usuarios de prueba:
--   admin   -> admin@cortesagua.cr    / Admin123
--   usuario -> maria.mora@correo.com  / Usuario123

CREATE DATABASE IF NOT EXISTS cortes_agua
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE cortes_agua;

SET NAMES utf8mb4;

-- si ya existian las tablas se borran para poder importar de nuevo sin errores
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS comentarios;
DROP TABLE IF EXISTS notificaciones;
DROP TABLE IF EXISTS zonas_interes;
DROP TABLE IF EXISTS preferencias_notificacion;
DROP TABLE IF EXISTS actualizaciones_corte;
DROP TABLE IF EXISTS cortes;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS distritos;
DROP TABLE IF EXISTS cantones;
DROP TABLE IF EXISTS provincias;
SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================
-- ubicaciones de costa rica
-- los id son los codigos oficiales de la division territorial
-- administrativa (decreto 44882-MGP, la gaceta 28/01/2025)
-- provincia = P, canton = PCC, distrito = PCCDD
-- =========================================================

CREATE TABLE provincias (
    id INT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

CREATE TABLE cantones (
    id INT PRIMARY KEY,
    provincia_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    FOREIGN KEY (provincia_id) REFERENCES provincias(id)
);

CREATE TABLE distritos (
    id INT PRIMARY KEY,
    canton_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    FOREIGN KEY (canton_id) REFERENCES cantones(id)
);

-- =========================================================
-- datos de ubicaciones (7 provincias, 84 cantones, 492 distritos)
-- van justo despues de crear sus tablas, asi aunque algo de mas abajo
-- fallara al importar, los selects de ubicacion igual tienen datos
-- =========================================================
INSERT INTO provincias (id, nombre) VALUES
(1, 'San José'),
(2, 'Alajuela'),
(3, 'Cartago'),
(4, 'Heredia'),
(5, 'Guanacaste'),
(6, 'Puntarenas'),
(7, 'Limón');

INSERT INTO cantones (id, provincia_id, nombre) VALUES
(101, 1, 'San José'),
(102, 1, 'Escazú'),
(103, 1, 'Desamparados'),
(104, 1, 'Puriscal'),
(105, 1, 'Tarrazú'),
(106, 1, 'Aserrí'),
(107, 1, 'Mora'),
(108, 1, 'Goicoechea'),
(109, 1, 'Santa Ana'),
(110, 1, 'Alajuelita'),
(111, 1, 'Vázquez de Coronado'),
(112, 1, 'Acosta'),
(113, 1, 'Tibás'),
(114, 1, 'Moravia'),
(115, 1, 'Montes de Oca'),
(116, 1, 'Turrubares'),
(117, 1, 'Dota'),
(118, 1, 'Curridabat'),
(119, 1, 'Pérez Zeledón'),
(120, 1, 'León Cortés Castro'),
(201, 2, 'Alajuela'),
(202, 2, 'San Ramón'),
(203, 2, 'Grecia'),
(204, 2, 'San Mateo'),
(205, 2, 'Atenas'),
(206, 2, 'Naranjo'),
(207, 2, 'Palmares'),
(208, 2, 'Poás'),
(209, 2, 'Orotina'),
(210, 2, 'San Carlos'),
(211, 2, 'Zarcero'),
(212, 2, 'Sarchí'),
(213, 2, 'Upala'),
(214, 2, 'Los Chiles'),
(215, 2, 'Guatuso'),
(216, 2, 'Río Cuarto'),
(301, 3, 'Cartago'),
(302, 3, 'Paraíso'),
(303, 3, 'La Unión'),
(304, 3, 'Jiménez'),
(305, 3, 'Turrialba'),
(306, 3, 'Alvarado'),
(307, 3, 'Oreamuno'),
(308, 3, 'El Guarco'),
(401, 4, 'Heredia'),
(402, 4, 'Barva'),
(403, 4, 'Santo Domingo'),
(404, 4, 'Santa Bárbara'),
(405, 4, 'San Rafael'),
(406, 4, 'San Isidro'),
(407, 4, 'Belén'),
(408, 4, 'Flores'),
(409, 4, 'San Pablo'),
(410, 4, 'Sarapiquí'),
(501, 5, 'Liberia'),
(502, 5, 'Nicoya'),
(503, 5, 'Santa Cruz'),
(504, 5, 'Bagaces'),
(505, 5, 'Carrillo'),
(506, 5, 'Cañas'),
(507, 5, 'Abangares'),
(508, 5, 'Tilarán'),
(509, 5, 'Nandayure'),
(510, 5, 'La Cruz'),
(511, 5, 'Hojancha'),
(601, 6, 'Puntarenas'),
(602, 6, 'Esparza'),
(603, 6, 'Buenos Aires'),
(604, 6, 'Montes de Oro'),
(605, 6, 'Osa'),
(606, 6, 'Quepos'),
(607, 6, 'Golfito'),
(608, 6, 'Coto Brus'),
(609, 6, 'Parrita'),
(610, 6, 'Corredores'),
(611, 6, 'Garabito'),
(612, 6, 'Monteverde'),
(613, 6, 'Puerto Jiménez'),
(701, 7, 'Limón'),
(702, 7, 'Pococí'),
(703, 7, 'Siquirres'),
(704, 7, 'Talamanca'),
(705, 7, 'Matina'),
(706, 7, 'Guácimo');

-- distritos de san jose
INSERT INTO distritos (id, canton_id, nombre) VALUES
(10101, 101, 'Carmen'),
(10102, 101, 'Merced'),
(10103, 101, 'Hospital'),
(10104, 101, 'Catedral'),
(10105, 101, 'Zapote'),
(10106, 101, 'San Francisco de Dos Ríos'),
(10107, 101, 'Uruca'),
(10108, 101, 'Mata Redonda'),
(10109, 101, 'Pavas'),
(10110, 101, 'Hatillo'),
(10111, 101, 'San Sebastián'),
(10201, 102, 'Escazú'),
(10202, 102, 'San Antonio'),
(10203, 102, 'San Rafael'),
(10301, 103, 'Desamparados'),
(10302, 103, 'San Miguel'),
(10303, 103, 'San Juan de Dios'),
(10304, 103, 'San Rafael Arriba'),
(10305, 103, 'San Antonio'),
(10306, 103, 'Frailes'),
(10307, 103, 'Patarrá'),
(10308, 103, 'San Cristóbal'),
(10309, 103, 'Rosario'),
(10310, 103, 'Damas'),
(10311, 103, 'San Rafael Abajo'),
(10312, 103, 'Gravilias'),
(10313, 103, 'Los Guido'),
(10401, 104, 'Santiago'),
(10402, 104, 'Mercedes Sur'),
(10403, 104, 'Barbacoas'),
(10404, 104, 'Grifo Alto'),
(10405, 104, 'San Rafael'),
(10406, 104, 'Candelarita'),
(10407, 104, 'Desamparaditos'),
(10408, 104, 'San Antonio'),
(10409, 104, 'Chires'),
(10501, 105, 'San Marcos'),
(10502, 105, 'San Lorenzo'),
(10503, 105, 'San Carlos'),
(10601, 106, 'Aserrí'),
(10602, 106, 'Tarbaca'),
(10603, 106, 'Vuelta de Jorco'),
(10604, 106, 'San Gabriel'),
(10605, 106, 'Legua'),
(10606, 106, 'Monterrey'),
(10607, 106, 'Salitrillos'),
(10701, 107, 'Colón'),
(10702, 107, 'Guayabo'),
(10703, 107, 'Tabarcia'),
(10704, 107, 'Piedras Negras'),
(10705, 107, 'Picagres'),
(10706, 107, 'Jaris'),
(10707, 107, 'Quitirrisí'),
(10801, 108, 'Guadalupe'),
(10802, 108, 'San Francisco'),
(10803, 108, 'Calle Blancos'),
(10804, 108, 'Mata de Plátano'),
(10805, 108, 'Ipís'),
(10806, 108, 'Rancho Redondo'),
(10807, 108, 'Purral'),
(10901, 109, 'Santa Ana'),
(10902, 109, 'Salitral'),
(10903, 109, 'Pozos'),
(10904, 109, 'Uruca'),
(10905, 109, 'Piedades'),
(10906, 109, 'Brasil'),
(11001, 110, 'Alajuelita'),
(11002, 110, 'San Josecito'),
(11003, 110, 'San Antonio'),
(11004, 110, 'Concepción'),
(11005, 110, 'San Felipe'),
(11101, 111, 'San Isidro'),
(11102, 111, 'San Rafael'),
(11103, 111, 'Dulce Nombre de Jesús'),
(11104, 111, 'Patalillo'),
(11105, 111, 'Cascajal'),
(11201, 112, 'San Ignacio'),
(11202, 112, 'Guaitil'),
(11203, 112, 'Palmichal'),
(11204, 112, 'Cangrejal'),
(11205, 112, 'Sabanillas'),
(11301, 113, 'San Juan'),
(11302, 113, 'Cinco Esquinas'),
(11303, 113, 'Anselmo Llorente'),
(11304, 113, 'León XIII'),
(11305, 113, 'Colima'),
(11401, 114, 'San Vicente'),
(11402, 114, 'San Jerónimo'),
(11403, 114, 'La Trinidad'),
(11501, 115, 'San Pedro'),
(11502, 115, 'Sabanilla'),
(11503, 115, 'Mercedes'),
(11504, 115, 'San Rafael'),
(11601, 116, 'San Pablo'),
(11602, 116, 'San Pedro'),
(11603, 116, 'San Juan de Mata'),
(11604, 116, 'San Luis'),
(11605, 116, 'Carara'),
(11701, 117, 'Santa María'),
(11702, 117, 'Jardín'),
(11703, 117, 'Copey'),
(11801, 118, 'Curridabat'),
(11802, 118, 'Granadilla'),
(11803, 118, 'Sánchez'),
(11804, 118, 'Tirrases'),
(11901, 119, 'San Isidro de El General'),
(11902, 119, 'El General'),
(11903, 119, 'Daniel Flores'),
(11904, 119, 'Rivas'),
(11905, 119, 'San Pedro'),
(11906, 119, 'Platanares'),
(11907, 119, 'Pejibaye'),
(11908, 119, 'Cajón'),
(11909, 119, 'Barú'),
(11910, 119, 'Río Nuevo'),
(11911, 119, 'Páramo'),
(11912, 119, 'La Amistad'),
(12001, 120, 'San Pablo'),
(12002, 120, 'San Andrés'),
(12003, 120, 'Llano Bonito'),
(12004, 120, 'San Isidro'),
(12005, 120, 'Santa Cruz'),
(12006, 120, 'San Antonio');

-- distritos de alajuela
INSERT INTO distritos (id, canton_id, nombre) VALUES
(20101, 201, 'Alajuela'),
(20102, 201, 'San José'),
(20103, 201, 'Carrizal'),
(20104, 201, 'San Antonio'),
(20105, 201, 'Guácima'),
(20106, 201, 'San Isidro'),
(20107, 201, 'Sabanilla'),
(20108, 201, 'San Rafael'),
(20109, 201, 'Río Segundo'),
(20110, 201, 'Desamparados'),
(20111, 201, 'Turrúcares'),
(20112, 201, 'Tambor'),
(20113, 201, 'Garita'),
(20114, 201, 'Sarapiquí'),
(20201, 202, 'San Ramón'),
(20202, 202, 'Santiago'),
(20203, 202, 'San Juan'),
(20204, 202, 'Piedades Norte'),
(20205, 202, 'Piedades Sur'),
(20206, 202, 'San Rafael'),
(20207, 202, 'San Isidro'),
(20208, 202, 'Ángeles'),
(20209, 202, 'Alfaro'),
(20210, 202, 'Volio'),
(20211, 202, 'Concepción'),
(20212, 202, 'Zapotal'),
(20213, 202, 'Peñas Blancas'),
(20214, 202, 'San Lorenzo'),
(20301, 203, 'Grecia'),
(20302, 203, 'San Isidro'),
(20303, 203, 'San José'),
(20304, 203, 'San Roque'),
(20305, 203, 'Tacares'),
(20307, 203, 'Puente de Piedra'),
(20308, 203, 'Bolívar'),
(20401, 204, 'San Mateo'),
(20402, 204, 'Desmonte'),
(20403, 204, 'Jesús María'),
(20404, 204, 'Labrador'),
(20501, 205, 'Atenas'),
(20502, 205, 'Jesús'),
(20503, 205, 'Mercedes'),
(20504, 205, 'San Isidro'),
(20505, 205, 'Concepción'),
(20506, 205, 'San José'),
(20507, 205, 'Santa Eulalia'),
(20508, 205, 'Escobal'),
(20601, 206, 'Naranjo'),
(20602, 206, 'San Miguel'),
(20603, 206, 'San José'),
(20604, 206, 'Cirrí Sur'),
(20605, 206, 'San Jerónimo'),
(20606, 206, 'San Juan'),
(20607, 206, 'El Rosario'),
(20608, 206, 'Palmitos'),
(20701, 207, 'Palmares'),
(20702, 207, 'Zaragoza'),
(20703, 207, 'Buenos Aires'),
(20704, 207, 'Santiago'),
(20705, 207, 'Candelaria'),
(20706, 207, 'Esquipulas'),
(20707, 207, 'La Granja'),
(20801, 208, 'San Pedro'),
(20802, 208, 'San Juan'),
(20803, 208, 'San Rafael'),
(20804, 208, 'Carrillos'),
(20805, 208, 'Sabana Redonda'),
(20901, 209, 'Orotina'),
(20902, 209, 'El Mastate'),
(20903, 209, 'Hacienda Vieja'),
(20904, 209, 'Coyolar'),
(20905, 209, 'La Ceiba'),
(21001, 210, 'Quesada'),
(21002, 210, 'Florencia'),
(21003, 210, 'Buenavista'),
(21004, 210, 'Aguas Zarcas'),
(21005, 210, 'Venecia'),
(21006, 210, 'Pital'),
(21007, 210, 'La Fortuna'),
(21008, 210, 'La Tigra'),
(21009, 210, 'La Palmera'),
(21010, 210, 'Venado'),
(21011, 210, 'Cutris'),
(21012, 210, 'Monterrey'),
(21013, 210, 'Pocosol'),
(21101, 211, 'Zarcero'),
(21102, 211, 'Laguna'),
(21103, 211, 'Tapesco'),
(21104, 211, 'Guadalupe'),
(21105, 211, 'Palmira'),
(21106, 211, 'Zapote'),
(21107, 211, 'Brisas'),
(21201, 212, 'Sarchí Norte'),
(21202, 212, 'Sarchí Sur'),
(21203, 212, 'Toro Amarillo'),
(21204, 212, 'San Pedro'),
(21205, 212, 'Rodríguez'),
(21301, 213, 'Upala'),
(21302, 213, 'Aguas Claras'),
(21303, 213, 'San José'),
(21304, 213, 'Bijagua'),
(21305, 213, 'Delicias'),
(21306, 213, 'Dos Ríos'),
(21307, 213, 'Yolillal'),
(21308, 213, 'Canalete'),
(21401, 214, 'Los Chiles'),
(21402, 214, 'Caño Negro'),
(21403, 214, 'El Amparo'),
(21404, 214, 'San Jorge'),
(21501, 215, 'San Rafael'),
(21502, 215, 'Buenavista'),
(21503, 215, 'Cote'),
(21504, 215, 'Katira'),
(21601, 216, 'Río Cuarto'),
(21602, 216, 'Santa Rita'),
(21603, 216, 'Santa Isabel');

-- distritos de cartago
INSERT INTO distritos (id, canton_id, nombre) VALUES
(30101, 301, 'Oriental'),
(30102, 301, 'Occidental'),
(30103, 301, 'Carmen'),
(30104, 301, 'San Nicolás'),
(30105, 301, 'Agua Caliente'),
(30106, 301, 'Guadalupe'),
(30107, 301, 'Corralillo'),
(30108, 301, 'Tierra Blanca'),
(30109, 301, 'Dulce Nombre'),
(30110, 301, 'Llano Grande'),
(30111, 301, 'Quebradilla'),
(30201, 302, 'Paraíso'),
(30202, 302, 'Santiago'),
(30203, 302, 'Orosi'),
(30204, 302, 'Cachí'),
(30205, 302, 'Llanos de Santa Lucía'),
(30206, 302, 'Birrisito'),
(30301, 303, 'Tres Ríos'),
(30302, 303, 'San Diego'),
(30303, 303, 'San Juan'),
(30304, 303, 'San Rafael'),
(30305, 303, 'Concepción'),
(30306, 303, 'Dulce Nombre'),
(30307, 303, 'San Ramón'),
(30308, 303, 'Río Azul'),
(30401, 304, 'Juan Viñas'),
(30402, 304, 'Tucurrique'),
(30403, 304, 'Pejibaye'),
(30404, 304, 'La Victoria'),
(30501, 305, 'Turrialba'),
(30502, 305, 'La Suiza'),
(30503, 305, 'Peralta'),
(30504, 305, 'Santa Cruz'),
(30505, 305, 'Santa Teresita'),
(30506, 305, 'Pavones'),
(30507, 305, 'Tuis'),
(30508, 305, 'Tayutic'),
(30509, 305, 'Santa Rosa'),
(30510, 305, 'Tres Equis'),
(30511, 305, 'La Isabel'),
(30512, 305, 'Chirripó'),
(30601, 306, 'Pacayas'),
(30602, 306, 'Cervantes'),
(30603, 306, 'Capellades'),
(30701, 307, 'San Rafael'),
(30702, 307, 'Cot'),
(30703, 307, 'Potrero Cerrado'),
(30704, 307, 'Cipreses'),
(30705, 307, 'Santa Rosa'),
(30801, 308, 'El Tejar'),
(30802, 308, 'San Isidro'),
(30803, 308, 'Tobosi'),
(30804, 308, 'Patio de Agua');

-- distritos de heredia
INSERT INTO distritos (id, canton_id, nombre) VALUES
(40101, 401, 'Heredia'),
(40102, 401, 'Mercedes'),
(40103, 401, 'San Francisco'),
(40104, 401, 'Ulloa'),
(40105, 401, 'Varablanca'),
(40201, 402, 'Barva'),
(40202, 402, 'San Pedro'),
(40203, 402, 'San Pablo'),
(40204, 402, 'San Roque'),
(40205, 402, 'Santa Lucía'),
(40206, 402, 'San José de la Montaña'),
(40207, 402, 'Puente Salas'),
(40301, 403, 'Santo Domingo'),
(40302, 403, 'San Vicente'),
(40303, 403, 'San Miguel'),
(40304, 403, 'Paracito'),
(40305, 403, 'Santo Tomás'),
(40306, 403, 'Santa Rosa'),
(40307, 403, 'Tures'),
(40308, 403, 'Pará'),
(40401, 404, 'Santa Bárbara'),
(40402, 404, 'San Pedro'),
(40403, 404, 'San Juan'),
(40404, 404, 'Jesús'),
(40405, 404, 'Santo Domingo'),
(40406, 404, 'Purabá'),
(40501, 405, 'San Rafael'),
(40502, 405, 'San Josecito'),
(40503, 405, 'Santiago'),
(40504, 405, 'Ángeles'),
(40505, 405, 'Concepción'),
(40601, 406, 'San Isidro'),
(40602, 406, 'San José'),
(40603, 406, 'Concepción'),
(40604, 406, 'San Francisco'),
(40701, 407, 'San Antonio'),
(40702, 407, 'La Ribera'),
(40703, 407, 'La Asunción'),
(40801, 408, 'San Joaquín'),
(40802, 408, 'Barrantes'),
(40803, 408, 'Llorente'),
(40901, 409, 'San Pablo'),
(40902, 409, 'Rincón de Sabanilla'),
(41001, 410, 'Puerto Viejo'),
(41002, 410, 'La Virgen'),
(41003, 410, 'Las Horquetas'),
(41004, 410, 'Llanuras del Gaspar'),
(41005, 410, 'Cureña');

-- distritos de guanacaste
INSERT INTO distritos (id, canton_id, nombre) VALUES
(50101, 501, 'Liberia'),
(50102, 501, 'Cañas Dulces'),
(50103, 501, 'Mayorga'),
(50104, 501, 'Nacascolo'),
(50105, 501, 'Curubandé'),
(50201, 502, 'Nicoya'),
(50202, 502, 'La Mansión'),
(50203, 502, 'San Antonio'),
(50204, 502, 'Quebrada Honda'),
(50205, 502, 'Sámara'),
(50206, 502, 'Nosara'),
(50207, 502, 'Belén de Nosarita'),
(50301, 503, 'Santa Cruz'),
(50302, 503, 'Bolsón'),
(50303, 503, 'Veintisiete de Abril'),
(50304, 503, 'Tempate'),
(50305, 503, 'Cartagena'),
(50306, 503, 'Cuajiniquil'),
(50307, 503, 'Diriá'),
(50308, 503, 'Cabo Velas'),
(50309, 503, 'Tamarindo'),
(50401, 504, 'Bagaces'),
(50402, 504, 'La Fortuna'),
(50403, 504, 'Mogote'),
(50404, 504, 'Río Naranjo'),
(50501, 505, 'Filadelfia'),
(50502, 505, 'Palmira'),
(50503, 505, 'Sardinal'),
(50504, 505, 'Belén'),
(50601, 506, 'Cañas'),
(50602, 506, 'Palmira'),
(50603, 506, 'San Miguel'),
(50604, 506, 'Bebedero'),
(50605, 506, 'Porozal'),
(50701, 507, 'Las Juntas'),
(50702, 507, 'Sierra'),
(50703, 507, 'San Juan'),
(50704, 507, 'Colorado'),
(50801, 508, 'Tilarán'),
(50802, 508, 'Quebrada Grande'),
(50803, 508, 'Tronadora'),
(50804, 508, 'Santa Rosa'),
(50805, 508, 'Líbano'),
(50806, 508, 'Tierras Morenas'),
(50807, 508, 'Arenal'),
(50808, 508, 'Cabeceras'),
(50901, 509, 'Carmona'),
(50902, 509, 'Santa Rita'),
(50903, 509, 'Zapotal'),
(50904, 509, 'San Pablo'),
(50905, 509, 'Porvenir'),
(50906, 509, 'Bejuco'),
(51001, 510, 'La Cruz'),
(51002, 510, 'Santa Cecilia'),
(51003, 510, 'La Garita'),
(51004, 510, 'Santa Elena'),
(51101, 511, 'Hojancha'),
(51102, 511, 'Monte Romo'),
(51103, 511, 'Puerto Carrillo'),
(51104, 511, 'Huacas'),
(51105, 511, 'Matambú');

-- distritos de puntarenas
INSERT INTO distritos (id, canton_id, nombre) VALUES
(60101, 601, 'Puntarenas'),
(60102, 601, 'Pitahaya'),
(60103, 601, 'Chomes'),
(60104, 601, 'Lepanto'),
(60105, 601, 'Paquera'),
(60106, 601, 'Manzanillo'),
(60107, 601, 'Guacimal'),
(60108, 601, 'Barranca'),
(60110, 601, 'Isla del Coco'),
(60111, 601, 'Cóbano'),
(60112, 601, 'Chacarita'),
(60113, 601, 'Chira'),
(60114, 601, 'Acapulco'),
(60115, 601, 'El Roble'),
(60116, 601, 'Arancibia'),
(60201, 602, 'Espíritu Santo'),
(60202, 602, 'San Juan Grande'),
(60203, 602, 'Macacona'),
(60204, 602, 'San Rafael'),
(60205, 602, 'San Jerónimo'),
(60206, 602, 'Caldera'),
(60301, 603, 'Buenos Aires'),
(60302, 603, 'Volcán'),
(60303, 603, 'Potrero Grande'),
(60304, 603, 'Boruca'),
(60305, 603, 'Pilas'),
(60306, 603, 'Colinas'),
(60307, 603, 'Chánguena'),
(60308, 603, 'Biolley'),
(60309, 603, 'Brunka'),
(60401, 604, 'Miramar'),
(60402, 604, 'La Unión'),
(60403, 604, 'San Isidro'),
(60501, 605, 'Puerto Cortés'),
(60502, 605, 'Palmar'),
(60503, 605, 'Sierpe'),
(60504, 605, 'Bahía Ballena'),
(60505, 605, 'Piedras Blancas'),
(60506, 605, 'Bahía Drake'),
(60601, 606, 'Quepos'),
(60602, 606, 'Savegre'),
(60603, 606, 'Naranjito'),
(60701, 607, 'Golfito'),
(60703, 607, 'Guaycará'),
(60704, 607, 'Pavón'),
(60801, 608, 'San Vito'),
(60802, 608, 'Sabalito'),
(60803, 608, 'Aguabuena'),
(60804, 608, 'Limoncito'),
(60805, 608, 'Pittier'),
(60806, 608, 'Gutiérrez Braun'),
(60901, 609, 'Parrita'),
(61001, 610, 'Corredor'),
(61002, 610, 'La Cuesta'),
(61003, 610, 'Canoas'),
(61004, 610, 'Laurel'),
(61101, 611, 'Jacó'),
(61102, 611, 'Tárcoles'),
(61103, 611, 'Lagunillas'),
(61201, 612, 'Monteverde'),
(61301, 613, 'Puerto Jiménez');

-- distritos de limon
INSERT INTO distritos (id, canton_id, nombre) VALUES
(70101, 701, 'Limón'),
(70102, 701, 'Valle La Estrella'),
(70103, 701, 'Río Blanco'),
(70104, 701, 'Matama'),
(70201, 702, 'Guápiles'),
(70202, 702, 'Jiménez'),
(70203, 702, 'Rita'),
(70204, 702, 'Roxana'),
(70205, 702, 'Cariari'),
(70206, 702, 'Colorado'),
(70207, 702, 'La Colonia'),
(70301, 703, 'Siquirres'),
(70302, 703, 'Pacuarito'),
(70303, 703, 'Florida'),
(70304, 703, 'Germania'),
(70305, 703, 'El Cairo'),
(70306, 703, 'Alegría'),
(70307, 703, 'Reventazón'),
(70401, 704, 'Bratsi'),
(70402, 704, 'Sixaola'),
(70403, 704, 'Cahuita'),
(70404, 704, 'Telire'),
(70501, 705, 'Matina'),
(70502, 705, 'Batán'),
(70503, 705, 'Carrandí'),
(70601, 706, 'Guácimo'),
(70602, 706, 'Mercedes'),
(70603, 706, 'Pocora'),
(70604, 706, 'Río Jiménez'),
(70605, 706, 'Duacarí');

-- =========================================================
-- usuarios
-- =========================================================

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    -- CAMBIO: antes eran tres columnas de texto (provincia, canton, distrito).
    -- ahora se guarda solo el id del distrito y por medio de el se sabe el canton y la provincia
    distrito_id INT NOT NULL,
    rol ENUM('Admin', 'Usuario') NOT NULL DEFAULT 'Usuario',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (distrito_id) REFERENCES distritos(id)
);

-- =========================================================
-- cortes
-- =========================================================

CREATE TABLE cortes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- CAMBIO: el titulo pasa de 30 a 100 caracteres porque los titulos reales no cabian
    titulo VARCHAR(100) NOT NULL,
    -- CAMBIO: provincia_corte, canton_corte y distrito_corte (texto) se cambian por el id del distrito
    distrito_id INT NOT NULL,
    comunidades VARCHAR(255) NOT NULL DEFAULT '',
    fecha_inicio DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    fecha_fin DATE NOT NULL,
    hora_fin TIME NOT NULL,
    -- CAMBIO: estado era VARCHAR libre, ahora solo acepta los tres estados del proyecto
    estado ENUM('programado', 'activo', 'finalizado') NOT NULL DEFAULT 'programado',
    razon VARCHAR(255) NOT NULL,
    observaciones TEXT NULL,
    -- CAMBIO: la columna "borrado" se renombra a "publicado" (1 = publicado, 0 = borrador)
    publicado BOOLEAN NOT NULL DEFAULT FALSE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (distrito_id) REFERENCES distritos(id)
);

-- cambios importantes que el funcionario anota cuando edita un corte
CREATE TABLE actualizaciones_corte (
    id INT AUTO_INCREMENT PRIMARY KEY,
    corte_id INT NOT NULL,
    usuario_id INT NULL,
    descripcion VARCHAR(255) NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (corte_id) REFERENCES cortes(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- =========================================================
-- notificaciones
-- =========================================================

-- una fila por usuario con lo que quiere recibir
CREATE TABLE preferencias_notificacion (
    usuario_id INT PRIMARY KEY,
    alertas_activas BOOLEAN NOT NULL DEFAULT TRUE,
    programados BOOLEAN NOT NULL DEFAULT TRUE,
    activos BOOLEAN NOT NULL DEFAULT TRUE,
    restablecimiento BOOLEAN NOT NULL DEFAULT TRUE,
    canal_web BOOLEAN NOT NULL DEFAULT TRUE,
    canal_correo BOOLEAN NOT NULL DEFAULT FALSE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- zonas de las que el usuario quiere avisos
-- si canton_id o distrito_id van vacios significa "toda la provincia" o "todo el canton"
CREATE TABLE zonas_interes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    provincia_id INT NOT NULL,
    canton_id INT NULL,
    distrito_id INT NULL,
    comunidad VARCHAR(100) NOT NULL DEFAULT '',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (provincia_id) REFERENCES provincias(id),
    FOREIGN KEY (canton_id) REFERENCES cantones(id),
    FOREIGN KEY (distrito_id) REFERENCES distritos(id)
);

CREATE TABLE notificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    corte_id INT NOT NULL,
    tipo ENUM('programado', 'actualizacion', 'restablecimiento') NOT NULL,
    mensaje VARCHAR(255) NOT NULL,
    leida BOOLEAN NOT NULL DEFAULT FALSE,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (corte_id) REFERENCES cortes(id) ON DELETE CASCADE
);

-- =========================================================
-- comentarios de los usuarios en el detalle de un corte
-- =========================================================

CREATE TABLE comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    corte_id INT NOT NULL,
    usuario_id INT NOT NULL,
    comentario VARCHAR(500) NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (corte_id) REFERENCES cortes(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- =========================================================
-- datos de prueba
-- las fechas de los cortes se calculan desde el dia de hoy para que
-- siempre haya cortes programados, activos y finalizados al probar
-- =========================================================

INSERT INTO usuarios (id, nombre, correo, contrasena, distrito_id, rol) VALUES
(1, 'Ana Rojas Vargas', 'admin@cortesagua.cr', '$2y$10$0DOuw4RqxUyJu9Crj47bXuDrz3vtXR.wwt2AjvI22sttpqAU6tVSG', 10101, 'Admin'),
(2, 'María Mora Pérez', 'maria.mora@correo.com', '$2y$10$CdK9ZhGqwCkJ61jObexFwu83W20.jIgIOr3Kmmsxfrz4hFaCLIZk2', 10302, 'Usuario');

INSERT INTO preferencias_notificacion (usuario_id, alertas_activas, programados, activos, restablecimiento, canal_web, canal_correo) VALUES
(1, 1, 1, 1, 1, 1, 0),
(2, 1, 1, 1, 1, 1, 0);

-- la zona de residencia se guarda tambien como zona de interes
INSERT INTO zonas_interes (usuario_id, provincia_id, canton_id, distrito_id, comunidad) VALUES
(1, 1, 101, 10101, ''),
(2, 1, 103, NULL, ''),
(2, 4, 401, 40102, '');

INSERT INTO cortes (id, titulo, distrito_id, comunidades, fecha_inicio, hora_inicio, fecha_fin, hora_fin, estado, razon, observaciones, publicado) VALUES
(1, 'Reparación de tubería principal en San Miguel', 10302, 'Barrio La Capri, Calle Valverde',
    CURDATE(), '06:00', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00', 'activo',
    'Mantenimiento de tubería principal', 'Se recomienda almacenar agua para el día.', 1),
(2, 'Cambio de válvulas en San Miguel', 10302, 'Urbanización Las Gravilias',
    DATE_ADD(CURDATE(), INTERVAL 2 DAY), '08:00', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '12:00', 'programado',
    'Trabajos de mantenimiento', NULL, 1),
(3, 'Fuga reparada en San Rafael Arriba', 10304, 'Calle Fallas',
    DATE_SUB(CURDATE(), INTERVAL 5 DAY), '07:00', DATE_SUB(CURDATE(), INTERVAL 5 DAY), '09:00', 'finalizado',
    'Reparación de tubería', 'El servicio se restableció en el horario previsto.', 1),
(4, 'Limpieza de tanque en Mercedes', 40102, 'Mercedes Norte',
    DATE_ADD(CURDATE(), INTERVAL 4 DAY), '09:00', DATE_ADD(CURDATE(), INTERVAL 4 DAY), '15:00', 'programado',
    'Mantenimiento de tanque de almacenamiento', NULL, 1),
(5, 'Interconexión de tubería en Cartago centro', 30101, '',
    DATE_ADD(CURDATE(), INTERVAL 6 DAY), '22:00', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '05:00', 'programado',
    'Conexión de nueva línea de conducción', 'Pendiente de confirmar con la cuadrilla.', 0),
(6, 'Desinfección de tanque en Santa Rosa', 40306, 'Urbanización El Socorro',
    DATE_SUB(CURDATE(), INTERVAL 14 DAY), '09:00', DATE_SUB(CURDATE(), INTERVAL 14 DAY), '13:00', 'finalizado',
    'Mantenimiento de tanque', NULL, 1),
(7, 'Racionamiento nocturno en Liberia', 50101, 'Barrio Los Cerros, Condega',
    DATE_SUB(CURDATE(), INTERVAL 30 DAY), '18:00', DATE_SUB(CURDATE(), INTERVAL 29 DAY), '05:00', 'finalizado',
    'Racionamiento por baja de fuentes', 'Disminución del caudal de los pozos.', 1),
(8, 'Avería en red de distribución de Escazú', 10201, 'San Antonio',
    DATE_SUB(CURDATE(), INTERVAL 2 DAY), '10:00', DATE_SUB(CURDATE(), INTERVAL 1 DAY), '16:00', 'activo',
    'Avería en la red', NULL, 1),
(9, 'Daño en válvula de control en Alajuela', 20101, '',
    DATE_SUB(CURDATE(), INTERVAL 45 DAY), '22:00', DATE_SUB(CURDATE(), INTERVAL 44 DAY), '06:00', 'finalizado',
    'Avería en la red', NULL, 1),
(10, 'Mantenimiento de hidrantes en Alajuelita', 11001, 'Alajuelita Centro',
    DATE_ADD(CURDATE(), INTERVAL 1 DAY), '13:00', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '17:00', 'programado',
    'Mantenimiento de hidrantes', NULL, 1);

INSERT INTO actualizaciones_corte (corte_id, usuario_id, descripcion) VALUES
(1, 1, 'Se extiende la hora estimada de restablecimiento por trabajos adicionales en la tubería.');

INSERT INTO notificaciones (usuario_id, corte_id, tipo, mensaje, leida) VALUES
(2, 2, 'programado', 'Nuevo corte programado: Cambio de válvulas en San Miguel', 0),
(2, 1, 'actualizacion', 'Actualización del corte: Reparación de tubería principal en San Miguel', 0),
(2, 3, 'restablecimiento', 'Servicio restablecido: Fuga reparada en San Rafael Arriba', 1);

INSERT INTO comentarios (corte_id, usuario_id, comentario) VALUES
(3, 2, 'Gracias por avisar con tiempo, el agua volvió a la hora indicada.');

-- =========================================================
-- verificacion: phpmyadmin muestra este resultado al terminar de importar.
-- tiene que decir 7 provincias, 84 cantones y 492 distritos
-- =========================================================
SELECT
    (SELECT COUNT(*) FROM provincias) AS provincias,
    (SELECT COUNT(*) FROM cantones) AS cantones,
    (SELECT COUNT(*) FROM distritos) AS distritos,
    (SELECT COUNT(*) FROM usuarios) AS usuarios,
    (SELECT COUNT(*) FROM cortes) AS cortes;
