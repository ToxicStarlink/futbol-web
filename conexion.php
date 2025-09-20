<?php
$servername = "localhost";
$username = "root";         // El usuario de MySQL
$password = "root";         // La contraseña configurada en MAMP para el usuario root
$dbname = "pixelo";         // Nombre de la base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
