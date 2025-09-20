<?php
session_start();
include 'conexion.php';

// Verifica si el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    echo "No has iniciado sesión";
    exit();
}

// Verifica si llegó el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_SESSION['id_usuario'];
    $descripcion = trim($_POST['texto-publicacion']);
    $archivoNombre = $_FILES['imagen-publicacion']['name'];
    $archivoTmp = $_FILES['imagen-publicacion']['tmp_name'];

    $rutaArchivo = null;

    // Procesar imagen si se subió
    if (!empty($archivoNombre)) {
        $carpetaDestino = "uploads/";
        $nombreFinal = time() . "_" . basename($archivoNombre);
        $rutaArchivo = $carpetaDestino . $nombreFinal;

        if (!move_uploaded_file($archivoTmp, $rutaArchivo)) {
            echo "Error al subir la imagen";
            exit();
        }
    }

    // Insertar en la tabla Publicaciones
    $stmt = $conn->prepare("INSERT INTO Publicaciones (id_usuario, descripcion, archivo_multimedia) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_usuario, $descripcion, $rutaArchivo);

    if ($stmt->execute()) {
        header("Location: pixelo.html"); // o .php si luego cargas publicaciones desde base de datos
        exit();
    } else {
        echo "Error al guardar la publicación: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixelo</title>
    <link rel="stylesheet" href="pixelo.css">
</head>
<body>
    <!-- Barra superior -->
    <header class="barra-superior">
        <!-- Logo de Pixelo (lado izquierdo) -->
        <a href="pixelo.html" class="logo-pixelo">
            <img src="pixelo.png" alt="Logo de Pixelo">
        </a>

        <!-- Opciones de la barra (lado derecho) -->
        <div class="opciones-barra">
        <a href="perfil.html" class="opcion-perfil" style="color: white; font-size: 18px; font-weight: bold;">
            <?php
            session_start();
            if (isset($_SESSION['usuario'])) {
                echo htmlspecialchars($_SESSION['usuario']);
            } else {
                echo "Perfil";
            }
            ?>
        </a>
            <a href="chat.html" class="opcion-chat" title="Chat">💬</a>
            <a href="busqueda.html" class="opcion-lupa" title="Buscar">🔍</a>
        </div>
    </header>

    <!-- Contenedor principal -->
    <div class="contenedor">
        <div class="cuadro-publicaciones">
            <div class="formulario-publicacion">
                <textarea id="texto-publicacion" placeholder="¿Qué estás pensando?"></textarea>
                
                <!-- Acciones: emoji de cámara + botón publicar -->
                <div class="acciones-publicacion-formulario">
                    <!-- Emoji cámara 📷 (puedes cambiar el emoji aquí manualmente) -->
                    <label for="imagen-publicacion" class="emoji-camara" title="Subir imagen">📷</label>
                    <input type="file" id="imagen-publicacion" accept="image/*" style="display: none;">
                    
                    <!-- Botón publicar alineado a la derecha -->
                    <button id="btn-publicar">Publicar</button>
                </div>
            </div>

            <!-- Lista de publicaciones -->
            <div id="lista-publicaciones" class="lista-publicaciones">
                <!-- Las publicaciones se agregarán aquí dinámicamente -->
            </div>
        </div>
    </div>

    <script src="pixelo.js"></script> <!-- Asegúrate de que la ruta sea correcta -->
</body>
</html>
