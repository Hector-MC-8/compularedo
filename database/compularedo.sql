-- Base de datos de COMPULAREDO para MySQL Workbench
CREATE DATABASE IF NOT EXISTS compularedo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE compularedo;

CREATE TABLE IF NOT EXISTS administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    categoria ENUM('Laptops','Computadoras','Periféricos','Accesorios') NOT NULL,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock VARCHAR(80) NOT NULL DEFAULT 'Consultar disponibilidad',
    descripcion VARCHAR(255) NOT NULL,
    icono VARCHAR(20) DEFAULT '📦',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS solicitudes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    equipo VARCHAR(80) NOT NULL,
    servicio VARCHAR(120) NOT NULL,
    descripcion VARCHAR(700) NOT NULL,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Pendiente','En atención','Atendida','Cancelada') NOT NULL DEFAULT 'Pendiente'
) ENGINE=InnoDB;

-- Usuario inicial: admin. Cambiar la contraseña después de instalar.
INSERT INTO administradores (usuario, password_hash)
VALUES ('admin', '$2y$12$1xI1QbXBovajS3Cu9R9u7OP8lNu4pMvOCUCdmLCL2HLliBArJfghy')
ON DUPLICATE KEY UPDATE usuario = VALUES(usuario);

INSERT INTO productos (nombre,categoria,precio,stock,descripcion,icono)
SELECT * FROM (SELECT 'Laptop para estudio y trabajo' nombre,'Laptops' categoria,1899.00 precio,'Consultar disponibilidad' stock,'Equipo portátil para actividades académicas y de oficina.' descripcion,'💻' icono UNION ALL
SELECT 'Computadora de escritorio','Computadoras',2299.00,'Consultar disponibilidad','Solución de escritorio para uso personal y profesional.','🖥️' UNION ALL
SELECT 'Mouse inalámbrico','Periféricos',49.00,'Consultar disponibilidad','Accesorio práctico para trabajar con mayor comodidad.','🖱️' UNION ALL
SELECT 'Teclado USB','Periféricos',59.00,'Consultar disponibilidad','Teclado para computadoras de escritorio y laptops.','⌨️' UNION ALL
SELECT 'Audífonos','Accesorios',79.00,'Consultar disponibilidad','Accesorio de audio para clases, reuniones y entretenimiento.','🎧' UNION ALL
SELECT 'Memoria USB','Accesorios',35.00,'Consultar disponibilidad','Almacenamiento portátil para tus archivos.','💾') AS semillas
WHERE NOT EXISTS (SELECT 1 FROM productos LIMIT 1);
/* La importación repetida no duplica productos de ejemplo.
INSERT INTO productos (nombre,categoria,precio,stock,descripcion,icono) VALUES
('Laptop para estudio y trabajo','Laptops',1899.00,'Consultar disponibilidad','Equipo portátil para actividades académicas y de oficina.','💻'),
('Computadora de escritorio','Computadoras',2299.00,'Consultar disponibilidad','Solución de escritorio para uso personal y profesional.','🖥️'),
('Mouse inalámbrico','Periféricos',49.00,'Consultar disponibilidad','Accesorio práctico para trabajar con mayor comodidad.','🖱️'),
('Teclado USB','Periféricos',59.00,'Consultar disponibilidad','Teclado para computadoras de escritorio y laptops.','⌨️'),
('Audífonos','Accesorios',79.00,'Consultar disponibilidad','Accesorio de audio para clases, reuniones y entretenimiento.','🎧'),
('Memoria USB','Accesorios',35.00,'Consultar disponibilidad','Almacenamiento portátil para tus archivos.','💾');

*/
