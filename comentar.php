<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    echo "No has iniciado sesión.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_SESSION['id_usuario'];
    $id_publicacion = intval($_POST['id_publicacion']);
    $contenido = trim($_POST['contenido']);

    if (empty($contenido)) {
        echo "Comentario vacío.";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO Comentarios (id_publicacion, id_usuario, contenido) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $id_publicacion, $id_usuario, $contenido);

    if ($stmt->execute()) {
        echo "Comentario agregado correctamente.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
