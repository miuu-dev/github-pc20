-- =====================================================================
-- DWES · Tarea cookies + Singleton + strict_types · Script de base de datos
-- Aplicación: Reservas de material y espacios del centro
-- =====================================================================

SET NAMES utf8mb4;
DROP DATABASE IF EXISTS reservas_centro;
CREATE DATABASE reservas_centro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE reservas_centro;

-- Personas usuarias de la aplicación (profesorado y personal de conserjería)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,          -- siempre hash (password_hash)
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Reservas de recursos realizadas por cada persona usuaria
CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recurso VARCHAR(120) NOT NULL,
    ubicacion VARCHAR(30) NOT NULL,
    tipo ENUM('Aula','Portátiles','Proyector','Sala de reuniones') NOT NULL DEFAULT 'Aula',
    estado ENUM('Pendiente','Confirmada','Cancelada') NOT NULL DEFAULT 'Pendiente',
    fecha_reserva DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    observaciones TEXT,
    usuario_id INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservas_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Personas usuarias de prueba
-- gestor@centro.es / gestor12
-- alumno@centro.es / alumno12
INSERT INTO usuarios (nombre, email, password) VALUES
('Gestión de Reservas', 'gestor@centro.es', '$2y$10$CuMyCKSlwpldrk.Mun0Q3.HNLHcNjy6xTavK5qPn1di/8osNaWtfa'),
('Mario Docente', 'alumno@centro.es', '$2y$10$fmceLbe7lBxUQlqCY3gs/.GMj01ZuH6yVITGLmc/wvrLY8rMi6Ok.');

INSERT INTO reservas (recurso, ubicacion, tipo, estado, fecha_reserva, hora_inicio, hora_fin, observaciones, usuario_id) VALUES
('Aula de informática 2', 'A-12', 'Aula', 'Confirmada', '2027-01-12', '09:00:00', '11:00:00', 'Clase de DWES con 25 puestos.', 1),
('Carro de portátiles', 'B-03', 'Portátiles', 'Pendiente', '2027-01-13', '10:00:00', '12:00:00', 'Necesito 15 portátiles cargados.', 1),
('Proyector portátil', 'C-01', 'Proyector', 'Confirmada', '2027-01-14', '12:30:00', '13:30:00', 'Incluye cable HDMI.', 1),
('Sala de reuniones', 'Planta 1', 'Sala de reuniones', 'Cancelada', '2027-01-15', '16:00:00', '17:00:00', 'Reunión de departamento aplazada.', 2),
('Aula de informática 1', 'A-11', 'Aula', 'Pendiente', '2027-01-18', '08:30:00', '10:30:00', 'Examen práctico de evaluación.', 2);