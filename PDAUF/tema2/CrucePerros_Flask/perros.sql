CREATE DATABASE IF NOT EXISTS animales
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE animales;

DROP TABLE IF EXISTS perros;

CREATE TABLE perros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    raza VARCHAR(30),
    color VARCHAR(30),
    peso FLOAT,
    edad INT,
    sexo VARCHAR(10),
    hijos INT
);

-- Registros extraídos de animales.db (los campos numéricos iban en binario no legible)
INSERT INTO perros (id, raza, color, peso, edad, sexo, hijos) VALUES
(1, 'Dálmata', 'blanco y negro', NULL, NULL, 'macho', NULL),
(2, 'Rotweiller', 'negro', NULL, NULL, 'macho', NULL),
(3, 'Schnauzer', 'gris', NULL, NULL, 'macho', NULL),
(4, 'Beagle', 'marrón y blanco', NULL, NULL, 'macho', NULL),
(5, 'Cocker', 'marrón', NULL, NULL, 'macho', NULL),
(6, 'Border Collie', 'blanco y negro', NULL, NULL, 'hembra', NULL),
(7, 'Caniche', 'blanco', NULL, NULL, 'hembra', NULL),
(8, 'Pastor Alemán', 'negro y fuego', NULL, NULL, 'hembra', NULL),
(9, 'Beagle', 'tricolor', NULL, NULL, 'hembra', NULL),
(10, 'Labrado', 'dorado', NULL, NULL, 'hembra', NULL);