<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $d = body();
        $usuario = trim((string)($d['usuario'] ?? ''));
        $password = (string)($d['password'] ?? '');
        $stmt = db()->prepare('SELECT id, usuario, password_hash FROM administradores WHERE usuario = ? AND activo = 1 LIMIT 1');
        $stmt->execute([$usuario]);
        $admin = $stmt->fetch();
        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            json_response(['error'=>'Usuario o contraseña incorrectos.'], 401);
        }
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_usuario'] = $admin['usuario'];
        json_response(['message'=>'Sesión iniciada.']);
    }
    if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        json_response(['message'=>'Sesión cerrada.']);
    }
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        json_response(['authenticated'=>!empty($_SESSION['admin_id'])]);
    }
    json_response(['error'=>'Método no permitido.'], 405);
} catch (Throwable $e) {
    error_log($e->getMessage());
    json_response(['error'=>'No se pudo validar el acceso administrativo.'], 500);
}
