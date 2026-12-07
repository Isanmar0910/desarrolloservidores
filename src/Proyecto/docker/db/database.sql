CREATE DATABASE IF NOT EXISTS photolab
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE photolab;

DROP TABLE IF EXISTS alquiler;
DROP TABLE IF EXISTS usuario;
DROP TABLE IF EXISTS equipo;

CREATE TABLE equipo (
    id_equipo   INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    marca       VARCHAR(50)  NOT NULL,
    categoria   ENUM('camara','objetivo','flash','estabilizador','tripode') NOT NULL,
    descripcion VARCHAR(255),
    precio_dia  DECIMAL(6,2) NOT NULL,
    disponible  BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT chk_precio CHECK (precio_dia > 0)
);

CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL
);

CREATE TABLE alquiler (
    id_alquiler      INT AUTO_INCREMENT PRIMARY KEY,
    fecha_alquiler   DATE NOT NULL,
    fecha_devolucion DATE NOT NULL,
    estado           ENUM('activo','finalizado','retrasado') NOT NULL DEFAULT 'activo',
    id_equipo        INT NOT NULL,
    id_usuario       INT NOT NULL,
    CONSTRAINT fk_alquiler_equipo  FOREIGN KEY (id_equipo)  REFERENCES equipo(id_equipo),
    CONSTRAINT fk_alquiler_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario),
    CONSTRAINT chk_fechas CHECK (fecha_devolucion >= fecha_alquiler)
);

INSERT INTO equipo (nombre, marca, categoria, descripcion, precio_dia, disponible) VALUES
('EOS R6 Mark II',          'Canon',    'camara',        'Cámara mirrorless full frame de 24 MP, ideal para foto y vídeo', 45.00, TRUE),
('Alpha 7 IV',              'Sony',     'camara',        'Cámara mirrorless full frame de 33 MP con vídeo 4K',            50.00, FALSE),
('Z6 II',                   'Nikon',    'camara',        'Cámara mirrorless full frame polivalente de 24 MP',             40.00, TRUE),
('X-T5',                    'Fujifilm', 'camara',        'Cámara APS-C de 40 MP con diseño clásico',                      42.00, FALSE),
('RF 24-70mm f/2.8L',       'Canon',    'objetivo',      'Zoom estándar luminoso para montura RF',                        30.00, TRUE),
('FE 70-200mm f/2.8 GM',    'Sony',     'objetivo',      'Teleobjetivo zoom profesional para montura E',                  38.00, FALSE),
('35mm f/1.4 DG Art',       'Sigma',    'objetivo',      'Objetivo fijo muy luminoso para retrato y reportaje',           18.00, TRUE),
('Z 50mm f/1.8 S',          'Nikon',    'objetivo',      'Objetivo fijo nítido para montura Z',                           12.00, TRUE),
('AD200 Pro',               'Godox',    'flash',         'Flash de estudio portátil de 200 Ws',                           20.00, TRUE),
('B10',                     'Profoto',  'flash',         'Flash compacto con luz de modelado LED',                        45.00, FALSE),
('055 con rótula',          'Manfrotto','tripode',       'Trípode de aluminio resistente hasta 9 kg',                     10.00, TRUE),
('RS 3',                    'DJI',      'estabilizador', 'Gimbal de 3 ejes para cámaras mirrorless',                      28.00, TRUE),
('Weebill 3',               'Zhiyun',   'estabilizador', 'Gimbal compacto de 3 ejes con pantalla táctil',                 22.00, FALSE),
('Befree Advanced',         'Manfrotto','tripode',       'Trípode de viaje ligero y plegable de aluminio',                 8.00, TRUE),
('V1',                      'Godox',    'flash',         'Flash de zapata redondo con luz de modelado LED',               15.00, TRUE);

/* Contraseña por defecto de todos los usuarios: Papu67 */
INSERT INTO usuario (nombre, email, contrasena) VALUES
('Alfredo Codes Sanchez',    'alfredoCodigos@gmail.com', '$2y$10$ffr4WF6OwLuaUuQKAIJwoelDuDftdPP1FOviw66LFbiRUe3iJJmvy'),
('Jose Carlos Doblas Mejias','peca@gmail.com',           '$2y$10$ffr4WF6OwLuaUuQKAIJwoelDuDftdPP1FOviw66LFbiRUe3iJJmvy'),
('Jorge Javier Vazquez',     'ElVazquez@gmail.com',      '$2y$10$ffr4WF6OwLuaUuQKAIJwoelDuDftdPP1FOviw66LFbiRUe3iJJmvy'),
('Javier Rojas Aguialar',    'Hueso67@gmail.com',        '$2y$10$ffr4WF6OwLuaUuQKAIJwoelDuDftdPP1FOviw66LFbiRUe3iJJmvy'),
('Isaac Sanchez Martin',     'HolaSoyYo@gmail.com',      '$2y$10$ffr4WF6OwLuaUuQKAIJwoelDuDftdPP1FOviw66LFbiRUe3iJJmvy');

INSERT INTO alquiler (fecha_alquiler, fecha_devolucion, estado, id_equipo, id_usuario) VALUES
('2026-09-28', '2026-09-30', 'finalizado',  7, 2),
('2026-10-05', '2026-10-08', 'finalizado',  1, 1),
('2026-10-05', '2026-10-08', 'finalizado',  5, 1),
('2026-10-20', '2026-10-22', 'finalizado',  9, 3),
('2026-11-10', '2026-11-14', 'finalizado',  3, 5),
('2026-11-25', '2026-11-28', 'finalizado', 12, 2),
('2026-11-28', '2026-11-30', 'finalizado', 14, 3),
('2026-12-01', '2026-12-05', 'retrasado',   6, 3),
('2026-12-04', '2026-12-09', 'activo',      2, 4),
('2026-12-05', '2026-12-10', 'activo',     10, 5),
('2026-12-06', '2026-12-08', 'activo',     13, 1),
('2026-12-07', '2026-12-12', 'activo',      4, 2);