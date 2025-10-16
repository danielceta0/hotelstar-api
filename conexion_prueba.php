<?php
$conexion = new mysqli("127.0.0.1", "root", "", "hotelstar", 3307);

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
} else {
    echo "✅ Conexión exitosa a la base de datos";
}
?>

