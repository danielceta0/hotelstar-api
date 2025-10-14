<?php
header('Content-Type: application/json');

include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['error' => 'Use POST']);
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);

if (!isset($datos['usuario']) || !isset($datos['correo']) || !isset($datos['clave'])) {
    echo json_encode([
        'exito' => false,
        'mensaje' => 'Faltan datos'
    ]);
    exit;
}

// LIMPIAR DATOS
$usuario = trim($datos['usuario']);
$correo = trim($datos['correo']);
$clave = md5($datos['clave']); // Encriptar

// VERIFICAR SI YA EXISTE
$verificar = $conexion->prepare("SELECT id FROM usuario WHERE usuario = ? OR correo = ?");
$verificar->execute([$usuario, $correo]);

if ($verificar->rowCount() > 0) {
    echo json_encode([
        'exito' => false,
        'mensaje' => 'Usuario o correo ya existe'
    ]);
    exit;
}

// GUARDAR NUEVO USUARIO
$guardar = $conexion->prepare("INSERT INTO usuario (usuario, correo, clave) VALUES (?, ?, ?)");
if ($guardar->execute([$usuario, $correo, $clave])) {
    echo json_encode([
        'exito' => true,
        'mensaje' => 'Usuario registrado correctamente'
    ]);
} else {
    echo json_encode([
        'exito' => false,
        'mensaje' => 'Error al registrar'
    ]);
}
?>