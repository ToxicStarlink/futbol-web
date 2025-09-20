<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    echo "Error: No has iniciado sesión.";
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nuevo_correo = trim($_POST['correo']);
    $nueva_contrasena = trim($_POST['contrasena']);

    // Validar campos
    if (!filter_var($nuevo_correo, FILTER_VALIDATE_EMAIL)) {
        echo "Correo inválido.";
        exit();
    }

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $nueva_contrasena)) {
        echo "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.";
        exit();
    }

    // Actualizar en la base de datos
    $stmt = $conn->prepare("UPDATE Usuarios SET correo = ?, contrasena = ? WHERE id_usuario = ?");
    $stmt->bind_param("ssi", $nuevo_correo, $nueva_contrasena, $id_usuario);

    if ($stmt->execute()) {
        echo "<script>alert('Datos actualizados correctamente'); window.location.href='perfil.php';</script>";
    } else {
        echo "Error al actualizar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Acceso denegado.";
}