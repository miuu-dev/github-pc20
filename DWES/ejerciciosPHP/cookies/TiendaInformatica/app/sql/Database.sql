CREATE DATABASE tienda_informatica CHARACTER SET utf8mb4;

USE tienda_informatica;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    precio DECIMAL(8, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0
);

INSERT INTO productos (nombre, categoria, precio, stock) VALUES
('Ratón inalámbrico',        'perifericos',    19.99,  25),
('Teclado mecánico',         'perifericos',    59.90,  15),
('Auriculares con micrófono','perifericos',    34.50,  10),
('Webcam Full HD',           'perifericos',    42.00,   0),
('Pendrive 64 GB',           'almacenamiento',  9.95,  50),
('Disco duro externo 1 TB',  'almacenamiento', 54.99,   8),
('Monitor 24 pulgadas',      'equipos',       129.00,   5),
('Portátil 15,6" i5 16 GB',  'equipos',       699.00,   3);