<?php
// Configuración de conexión a base de datos HotelStar
// Puerto MySQL: 3307

$servidor = "localhost";
$puerto = "3307";
$nombre_bd = "hotelstar";
$usuario_bd = "root";
$password_bd = "";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;port=$puerto;dbname=$nombre_bd;charset=utf8mb4",
        $usuario_bd,
        $password_bd,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch(PDOException $e) {
    // En producción, no mostrar errores
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexión']);
    exit;
}

// Función para limpiar datos de entrada
function limpiar($data) {
    if (is_array($data)) {
        return array_map('limpiar', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)));
}
?>