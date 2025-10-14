-- HOTELSTAR - Base de datos
CREATE DATABASE IF NOT EXISTS hotelstar;
USE hotelstar;

CREATE TABLE IF NOT EXISTS usuario (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) UNIQUE NOT NULL,
  correo VARCHAR(100) UNIQUE NOT NULL,
  clave VARCHAR(255) NOT NULL,
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuario (usuario, correo, clave) VALUES 
('admin', 'admin@hotel.com', MD5('123456'));