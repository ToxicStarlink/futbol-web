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

    // Verificar si ya dio like
    $check = $conn->prepare("SELECT id_like FROM Likes WHERE id_usuario = ? AND id_publicacion = ?");
    $check->bind_param("ii", $id_usuario, $id_publicacion);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Ya existe, entonces eliminar (toggle off)
        $delete = $conn->prepare("DELETE FROM Likes WHERE id_usuario = ? AND id_publicacion = ?");
        $delete->bind_param("ii", $id_usuario, $id_publicacion);
        $delete->execute();
        echo "Like eliminado";
    } else {
        // No existe, entonces insertar
        $insert = $conn->prepare("INSERT INTO Likes (id_usuario, id_publicacion) VALUES (?, ?)");
        $insert->bind_param("ii", $id_usuario, $id_publicacion);
        $insert->execute();
        echo "Like agregado";
    }

    $check->close();
    $conn->close();
}
?>
