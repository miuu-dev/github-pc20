-- =====================================================================
-- Examen práctico DWES · 1ª evaluación · Script de base de datos
-- Aplicación: Gestión de Incidencias TIC del centro
-- Este script SE ENTREGA al alumnado al comienzo de la prueba.
-- =====================================================================

SET NAMES utf8mb4;
DROP DATABASE IF EXISTS incidencias_tic;
CREATE DATABASE incidencias_tic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE incidencias_tic;

-- Personas usuarias de la aplicación (profesorado y personal TIC)
CREATE TABLE usuarios (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100) NOT NULL,
    email           VARCHAR(100) NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,          -- siempre hash (password_hash)
    fecha_registro  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Incidencias registradas por cada persona usuaria
CREATE TABLE incidencias (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    titulo          VARCHAR(150) NOT NULL,
    aula            VARCHAR(20)  NOT NULL,
    prioridad       ENUM('Baja','Media','Alta') NOT NULL DEFAULT 'Media',
    estado          ENUM('Abierta','En curso','Resuelta') NOT NULL DEFAULT 'Abierta',
    descripcion     TEXT,
    usuario_id      INT NOT NULL,
    fecha_creacion  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_incidencias_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Personas usuarias de prueba
--   admin@centro.es   / admin12
--   docente@centro.es / docente12
INSERT INTO usuarios (nombre, email, password) VALUES
('Administración TIC', 'admin@centro.es',   '$2y$10$oviMR.Rfd7/S.M4baV/E0uhf8Tk8wGegbTyNnlUYo4inA0JJ.4wme'),
('Lucía Docente',      'docente@centro.es', '$2y$10$AzyrtKV5WGSWDKZLfJfHiO8otIyIF9rOQXFfJ/a7NiHfOt1Aopx9G');

INSERT INTO incidencias (titulo, aula, prioridad, estado, descripcion, usuario_id) VALUES
('Proyector no enciende',        'A-12', 'Alta',  'Abierta',  'El proyector parpadea y se apaga.', 1),
('Teclado con teclas sueltas',   'B-03', 'Baja',  'En curso', 'Puesto 7.',                         1),
('Sin conexión a la red Wi-Fi',  'A-12', 'Media', 'Abierta',  'Afecta a todo el aula.',            1),
('Altavoces con ruido',          'C-01', 'Baja',  'Resuelta', 'Se cambió el cable.',               2),
('Ordenador del profesorado lento','B-03','Media','Abierta',  'Tarda 10 minutos en arrancar.',     2);