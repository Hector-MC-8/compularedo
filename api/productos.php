<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
try {
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'GET') {
        $rows = db()->query('SELECT id, nombre, categoria, precio, stock, descripcion, icono FROM productos WHERE activo = 1 ORDER BY id DESC')->fetchAll();
        json_response($rows);
    }
    if ($method === 'POST') {
        require_admin();
        $d = body();
        $nombre = trim((string)($d['nombre'] ?? ''));
        $categoria = trim((string)($d['categoria'] ?? ''));
        $precio = filter_var($d['precio'] ?? null, FILTER_VALIDATE_FLOAT);
        $stock = trim((string)($d['stock'] ?? ''));
        $descripcion = trim((string)($d['descripcion'] ?? ''));
        $allowed = ['Laptops','Computadoras','Periféricos','Accesorios'];
        if ($nombre === '' || !in_array($categoria, $allowed, true) || $precio === false || $precio < 0 || $stock === '' || $descripcion === '') {
            json_response(['error' => 'Completa correctamente todos los datos del producto.'], 422);
        }
        $icons = ['Laptops'=>'💻','Computadoras'=>'🖥️','Periféricos'=>'🖱️','Accesorios'=>'🎧'];
        $stmt = db()->prepare('INSERT INTO productos (nombre,categoria,precio,stock,descripcion,icono) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$nombre,$categoria,$precio,$stock,$descripcion,$icons[$categoria]]);
        json_response(['message'=>'Producto creado.','id'=>(int)db()->lastInsertId()], 201);
    }
    if ($method === 'DELETE') {
        require_admin();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) json_response(['error'=>'Identificador de producto no válido.'], 422);
        $stmt = db()->prepare('DELETE FROM productos WHERE id = ?');
        $stmt->execute([$id]);
        json_response(['message'=>'Producto eliminado.']);
    }
    json_response(['error'=>'Método no permitido.'], 405);
} catch (Throwable $e) {
    error_log($e->getMessage());
    json_response(['error'=>'Error del servidor o de conexión con la base de datos. Revisa la configuración.'], 500);
}
