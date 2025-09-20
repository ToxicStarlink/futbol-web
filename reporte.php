<?php
session_start();
include 'conexion.php'; // Asegúrate de que este archivo tenga una conexión válida con $conn

// Validar si llegó el formulario por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id_publicacion']) || !isset($_POST['motivo'])) {
        echo "Datos incompletos.";
        exit();
    }

    $id_publicacion = intval($_POST['id_publicacion']);
    $motivo = trim($_POST['motivo']);

    if ($id_publicacion <= 0 || empty($motivo)) {
        echo "ID o motivo inválido.";
        exit();
    }

    // Insertar en la base de datos
    $stmt = $conn->prepare("INSERT INTO Reportes (id_publicacion, motivo) VALUES (?, ?)");
    $stmt->bind_param("is", $id_publicacion, $motivo);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: pixelo.php"); // Redirige a la página principal tras generar el reporte
        exit();
    } else {
        echo "Error al guardar el reporte: " . $stmt->error;
        $stmt->close();
        $conn->close();
        exit();
    }
} else {
    echo "Método de solicitud no válido.";
    exit();
}
?>
