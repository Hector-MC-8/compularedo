<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
try {
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'POST') {
        $d = body();
        $nombre = trim((string)($d['nombre'] ?? ''));
        $telefono = trim((string)($d['telefono'] ?? ''));
        $equipo = trim((string)($d['equipo'] ?? ''));
        $servicio = trim((string)($d['servicio'] ?? ''));
        $descripcion = trim((string)($d['descripcion'] ?? ''));
        if ($nombre === '' || $telefono === '' || $equipo === '' || $servicio === '' || $descripcion === '') {
            json_response(['error'=>'Completa todos los campos obligatorios.'], 422);
        }
        if (mb_strlen($nombre) > 100 || mb_strlen($telefono) > 30 || mb_strlen($descripcion) > 700) {
            json_response(['error'=>'Uno de los campos supera la longitud permitida.'], 422);
        }
        $stmt = db()->prepare('INSERT INTO solicitudes (nombre,telefono,equipo,servicio,descripcion) VALUES (?,?,?,?,?)');
        $stmt->execute([$nombre,$telefono,$equipo,$servicio,$descripcion]);
        json_response(['message'=>'Tu solicitud fue registrada correctamente. Nos comunicaremos contigo.'], 201);
    }
    if ($method === 'GET') {
        require_admin();
        $rows = db()->query('SELECT id,nombre,telefono,equipo,servicio,descripcion,DATE_FORMAT(fecha_registro, "%d/%m/%Y %H:%i") AS fecha FROM solicitudes ORDER BY id DESC')->fetchAll();
        json_response($rows);
    }
    json_response(['error'=>'Método no permitido.'], 405);
} catch (Throwable $e) {
    error_log($e->getMessage());
    json_response(['error'=>'No se pudo procesar la solicitud. Revisa la conexión con la base de datos.'], 500);
}
