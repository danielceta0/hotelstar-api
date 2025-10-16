<?php
function conectarDB() {
    $host = "localhost";
    $usuario = "root";
    $password = "";
    $baseDatos = "hotelstar";
    $puerto = 3307;

    $conn = new mysqli($host, $usuario, $password, $baseDatos, $puerto);

    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    return $conn;
}
?>
