<?php
header("Content-Type: application/json; charset=UTF-8");
include_once __DIR__ . "/config/database.php";

// Leer datos recibidos (JSON o POST)
$input = file_get_contents("php://input");
$datos = json_decode($input, true);

$usuario = $datos["usuario"] ?? $_POST["usuario"] ?? '';
$contrasena = $datos["contrasena"] ?? $_POST["contrasena"] ?? '';

// Validar campos
if (empty($usuario) || empty($contrasena)) {
    echo json_encode(["exito" => false, "mensaje" => "Faltan usuario o contraseña"]);
    exit;
}

// Conectar a la base de datos
$conn = conectarDB();

// Buscar usuario
$query = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    echo json_encode(["exito" => false, "mensaje" => "Usuario no encontrado"]);
    exit;
}

$usuarioDB = $result->fetch_assoc();

// Verificar la contraseña (usando la columna correcta: 'contrasena')
if (password_verify($contrasena, $usuarioDB["contrasena"])) {
    echo json_encode(["exito" => true, "mensaje" => "✅ Inicio de sesión exitoso"]);
} else {
    echo json_encode(["exito" => false, "mensaje" => "Contraseña incorrecta"]);
}

$conn->close();
?>
