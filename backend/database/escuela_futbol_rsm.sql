CREATE DATABASE IF NOT EXISTS escuela_futbol_rsm
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE escuela_futbol_rsm;

DROP TABLE IF EXISTS movimientos_financieros;
DROP TABLE IF EXISTS horarios;
DROP TABLE IF EXISTS jugadores;
DROP TABLE IF EXISTS administradores;
DROP TABLE IF EXISTS categorias;

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    slug VARCHAR(40) NOT NULL UNIQUE,
    edad_minima TINYINT UNSIGNED NOT NULL,
    edad_maxima TINYINT UNSIGNED NOT NULL,
    costo_mensual DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(120) NOT NULL UNIQUE,
    contrasena_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jugadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    edad TINYINT UNSIGNED NOT NULL,
    nombre_tutor VARCHAR(120) NOT NULL,
    telefono_tutor VARCHAR(30) NOT NULL,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_jugadores_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE horarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    dia VARCHAR(20) NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    campo VARCHAR(40) NOT NULL,
    CONSTRAINT fk_horarios_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE movimientos_financieros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jugador_id INT NULL,
    tipo ENUM('ingreso', 'egreso') NOT NULL,
    descripcion VARCHAR(180) NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha_movimiento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_movimientos_jugador
        FOREIGN KEY (jugador_id) REFERENCES jugadores(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);

INSERT INTO categorias (nombre, slug, edad_minima, edad_maxima, costo_mensual) VALUES
('Infantil', 'infantil', 6, 10, 80000.00),
('Juvenil', 'juvenil', 11, 15, 90000.00),
('Mayores', 'mayores', 16, 18, 100000.00);

INSERT INTO administradores (nombre, correo, contrasena_hash) VALUES
('Administrador Principal', 'admin@rsm.com', '$2y$10$Bf4qfSQxXMgXLSnHleQmb.JiBWX3Mqfw4pCn60xBfHKFAHkUOj4Se');

INSERT INTO jugadores (categoria_id, nombre, edad, nombre_tutor, telefono_tutor) VALUES
(1, 'Juan Perez', 8, 'Carlos Perez', '3001234567'),
(1, 'Luis Gomez', 10, 'Ana Gomez', '3009876543'),
(2, 'Mateo Diaz', 13, 'Rosa Diaz', '3013332211'),
(3, 'Santiago Rojas', 17, 'Pedro Rojas', '3024445566');

INSERT INTO horarios (categoria_id, dia, hora_inicio, hora_fin, campo) VALUES
(1, 'Lunes', '10:00:00', '12:00:00', 'Campo A'),
(2, 'Martes', '14:00:00', '16:00:00', 'Campo B'),
(3, 'Miercoles', '10:00:00', '12:00:00', 'Campo C'),
(1, 'Jueves', '16:00:00', '18:00:00', 'Campo A'),
(2, 'Viernes', '14:00:00', '16:00:00', 'Campo B');

INSERT INTO movimientos_financieros (jugador_id, tipo, descripcion, monto) VALUES
(1, 'ingreso', 'Matricula inicial del jugador', 80000.00),
(2, 'ingreso', 'Matricula inicial del jugador', 80000.00),
(3, 'ingreso', 'Matricula inicial del jugador', 80000.00),
(4, 'ingreso', 'Matricula inicial del jugador', 80000.00),
(NULL, 'egreso', 'Compra de balones y conos', 120000.00),
(NULL, 'egreso', 'Mantenimiento del campo', 70000.00);

