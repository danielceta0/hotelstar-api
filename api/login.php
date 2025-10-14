<?php
/**
 * Servicio de Login - HotelStar API
 * Autentica usuarios del sistema hotelero
 */

// Headers JSON y CORS
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Incluir conexión
require_once 'config/database.php';

// Solo permitir POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'exito' => false,
        'mensaje' => 'Método no permitido. Use POST'
    ]);
    exit;
}

// Obtener datos JSON
$datos = json_decode(file_get_contents('php://input'), true);

if (!$datos || !isset($datos['usuario']) || !isset($datos['clave'])) {
    http_response_code(400);
    echo json_encode([
        'exito' => false,
        'mensaje' => 'Faltan usuario o contraseña'
    ]);
    exit;
}

// Limpiar y procesar datos
$nombre_usuario = limpiar($datos['usuario']);
$clave = md5($datos['clave']); // Encriptar con MD5

try {
    // Buscar usuario por nombre o correo
    $consulta = $conexion->prepare("
        SELECT id, usuario, correo, clave 
        FROM usuario 
        WHERE (usuario = ? OR correo = ?) AND clave = ?
    ");
    $consulta->execute([$nombre_usuario, $nombre_usuario, $clave]);
    $usuario_encontrado = $consulta->fetch();
    
    if ($usuario_encontrado) {
        // ¡LOGIN EXITOSO!
        echo json_encode([
            'exito' => true,
            'mensaje' => 'Autenticación satisfactoria',
            'datos' => [
                'id' => $usuario_encontrado['id'],
                'usuario' => $usuario_encontrado['usuario'],
                'correo' => $usuario_encontrado['correo']
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    } else {
        // Credenciales incorrectas
        http_response_code(401);
        echo json_encode([
            'exito' => false,
            'mensaje' => 'Error en la autenticación. Verifique usuario y contraseña'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'exito' => false,
        'mensaje' => 'Error interno del servidor'
    ]);
}
?>