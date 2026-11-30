CREATE DATABASE IF NOT EXISTS droidlab CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE droidlab;

CREATE TABLE modelo (
    idModelo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fabricante VARCHAR(100) NOT NULL
);

CREATE TABLE robot (
    idRobot INT AUTO_INCREMENT PRIMARY KEY,
    idModelo INT NOT NULL,
    codigo VARCHAR(30) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    estado ENUM('O', 'A', 'R') NOT NULL DEFAULT 'O',
    FOREIGN KEY (idModelo) REFERENCES modelo(idModelo)
);

INSERT INTO modelo (idModelo, nombre, fabricante) VALUES
    (1, 'Astromecánico', 'Industrial Automaton'),
    (2, 'Reciclador', 'Buy n Large'),
    (3, 'Cibernético', 'Cyberdyne Systems'),
    (4, 'Unidad de doblado', 'MomCorp'),
    (5, 'Asistente', 'Buy n Large'),
    (6, 'Protocolo', 'Cybot Galactica'),
    (7, 'Explorador', 'NASA'),
    (8, 'Humanoide', 'US Robotics'),
    (9, 'Seguridad', 'Omni Consumer Products'),
    (10, 'Mantenimiento', 'DroidLab'),
    (11, 'Médico', 'DroidLab'),
    (12, 'Rescate', 'DroidLab');

INSERT INTO robot (idModelo, codigo, nombre, estado) VALUES
    (1, 'DR001', 'R2-D2', 'O'),
    (2, 'DR002', 'WALL-E', 'A'),
    (3, 'DR003', 'T-800', 'R'),
    (4, 'DR004', 'Bender', 'O'),
    (5, 'DR005', 'EVE', 'O'),
    (6, 'DR006', 'C-3PO', 'O'),
    (1, 'DR007', 'BB-8', 'R'),
    (1, 'DR008', 'R5-D4', 'A'),
    (10, 'DR009', 'M-O', 'O'),
    (5, 'DR010', 'AUTO', 'A'),
    (8, 'DR011', 'Sonny', 'O'),
    (8, 'DR012', 'NS-5', 'R'),
    (9, 'DR013', 'ED-209', 'A'),
    (9, 'DR014', 'RoboCop', 'O'),
    (3, 'DR015', 'T-1000', 'A'),
    (3, 'DR016', 'T-X', 'R'),
    (4, 'DR017', 'Flexo', 'O'),
    (7, 'DR018', 'Curiosity', 'O'),
    (7, 'DR019', 'Perseverance', 'R'),
    (7, 'DR020', 'Opportunity', 'A'),
    (7, 'DR021', 'Spirit', 'A'),
    (9, 'DR022', 'K-2SO', 'O'),
    (9, 'DR023', 'IG-88', 'R'),
    (6, 'DR024', 'L3-37', 'A'),
    (5, 'DR025', 'D-O', 'O'),
    (10, 'DR026', 'Gonk', 'R'),
    (11, 'DR027', 'Baymax', 'O'),
    (11, 'DR028', '2-1B', 'A'),
    (1, 'DR029', 'Chopper', 'O'),
    (9, 'DR030', 'B-1', 'R');
