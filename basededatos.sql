-- basededatos.sql
CREATE DATABASE IF NOT EXISTS fp_programacion CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE fp_programacion;

CREATE TABLE delegacion (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  direccion VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pacientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellidos VARCHAR(150) DEFAULT NULL,
  dni VARCHAR(10) UNIQUE,
  fecha_nacimiento DATE DEFAULT NULL,
  email VARCHAR(255) DEFAULT NULL,
  foto VARCHAR(255) DEFAULT NULL,
  delegacion_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (delegacion_id) REFERENCES delegacion(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO delegacion (nombre, direccion) VALUES ('Central', 'C/ Mayor 1'), ('Norte', 'Av. Norte 10');
