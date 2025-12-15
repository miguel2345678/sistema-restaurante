CREATE DATABASE restofast;
USE restofast;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    usuario VARCHAR(50),
    password VARCHAR(255),
    rol ENUM('admin','caja','cocina','mesero'),
    estado TINYINT DEFAULT 1
);

-- Usuario admin inicial
INSERT INTO usuarios (nombre, usuario, password, rol)
VALUES (
    'Administrador',
    'admin',
    MD5('admin123'),
    'admin'
);
