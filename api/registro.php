<?php
header("Content-Type: application/json; charset=UTF-8");
include_once __DIR__ . "/config/database.php";

// Leer los datos del cuerpo (JSON o POST)
$input = file_get_contents("php://input");
$datos = json_decode($input, true);

$usuario = $datos["usuario"] ?? $_POST["usuario"] ?? '';
$contrasena = $datos["contrasena"] ?? $_POST["contrasena"] ?? '';

// Validar campos
if (empty($usuario) || empty($contrasena)) {
    echo json_encode(["exito" => false, "mensaje" => "Faltan datos en el formulario"]);
    exit;
}

// Conectar a la base de datos
$conn = conectarDB();

// Verificar si el usuario ya existe
$checkQuery = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
$checkResult = $conn->query($checkQuery);

if ($checkResult->num_rows > 0) {
    echo json_encode(["exito" => false, "mensaje" => "⚠️ El usuario ya está registrado"]);
    exit;
}

// Encriptar contraseña antes de guardar
$hash = password_hash($contrasena, PASSWORD_DEFAULT);

// Insertar nuevo usuario
$query = "INSERT INTO usuarios (usuario, contrasena) VALUES ('$usuario', '$hash')";

if ($conn->query($query) === TRUE) {
    echo json_encode(["exito" => true, "mensaje" => "✅ Registro exitoso"]);
} else {
    echo json_encode(["exito" => false, "mensaje" => "Error al registrar el usuario: " . $conn->error]);
}

$conn->close();
?>
