USE compularedo;

-- Ver las tablas
SHOW TABLES;

-- Consultar el catálogo
SELECT * FROM productos;

-- Consultar solicitudes recibidas
SELECT * FROM solicitudes ORDER BY fecha_registro DESC;

-- Consultar administradores (no muestra contraseñas en texto, solo hash)
SELECT id, usuario, activo, creado_en FROM administradores;

-- Ejemplo: actualizar el precio de un producto
-- UPDATE productos SET precio = 1999.00 WHERE id = 1;

-- Ejemplo: cambiar el estado de una solicitud
-- UPDATE solicitudes SET estado = 'En atención' WHERE id = 1;
