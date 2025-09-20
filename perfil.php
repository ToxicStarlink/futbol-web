<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    echo "<script>alert('Debes iniciar sesión primero'); window.location.href = 'inicio.html';</script>";
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT usuario, nombre, apellido, telefono, correo, fotografia FROM Usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$stmt->bind_result($usuario, $nombre, $apellido, $telefono, $correo, $fotografia);
$stmt->fetch();
$stmt->close();

// Obtener publicaciones del usuario
$publicaciones = [];
$sql_pub = $conn->prepare("SELECT descripcion, archivo_multimedia FROM Publicaciones WHERE id_usuario = ? ORDER BY fecha_publicacion DESC");
$sql_pub->bind_param("i", $id_usuario);
$sql_pub->execute();
$result = $sql_pub->get_result();
while ($row = $result->fetch_assoc()) {
    $publicaciones[] = $row;
}
$sql_pub->close();

// Contar seguidores
$stmt_seguidores = $conn->prepare("SELECT COUNT(*) FROM Seguidores WHERE seguido_id = ?");
$stmt_seguidores->bind_param("i", $id_usuario);
$stmt_seguidores->execute();
$stmt_seguidores->bind_result($seguidores);
$stmt_seguidores->fetch();
$stmt_seguidores->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil</title>
    <link rel="stylesheet" href="perfil.css">
</head>
<body>
    <header class="barra-superior">
        <a href="pixelo.php" class="logo-pixelo">
            <img src="pixelo.png" alt="Logo de Pixelo">
        </a>
        <div class="opciones-barra">
            <a href="perfil.php" class="opcion-perfil">
                <img src="uploads/<?php echo htmlspecialchars($fotografia); ?>" class="foto-perfil-barra" alt="Perfil">
            </a>
            <a href="editar_usuario.php" class="opcion-editar">Editar</a>
            <a href="chat.html" class="opcion-chat">💬</a>
            <a href="busqueda.html" class="opcion-lupa">🔍</a>
        </div>
    </header>

    <div class="contenedor">
        <div class="cuadro-blanco">
            <div class="foto-perfil">
                <img src="uploads/<?php echo htmlspecialchars($fotografia); ?>" alt="Foto de perfil">
            </div>
            <div class="info-usuario-centrada">
                <p><strong>Usuario:</strong> <?php echo htmlspecialchars($usuario); ?></p>
                <p><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre . ' ' . $apellido); ?></p>
                <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($telefono); ?></p>
                <p><strong>Correo:</strong> <?php echo htmlspecialchars($correo); ?></p>
                <p><strong>Seguidores:</strong> <?php echo $seguidores; ?></p>
            </div>
        </div>
    </div>

    <div class="cuadro-publicaciones-usuario">
        <h3 style="text-align:center;padding-top:15px;">Mis Publicaciones</h3>
        <div style="padding: 15px;">
            <?php if (count($publicaciones) === 0): ?>
                <p style="text-align: center;">No tienes publicaciones aún.</p>
            <?php else: ?>
                <?php foreach ($publicaciones as $pub): ?>
                    <div class="publicacion" style="margin-bottom: 20px; border-top: 1px solid #ccc; padding-top: 10px;">
                        <?php if (!empty($pub['descripcion'])): ?>
                            <p><strong>Texto:</strong> <?php echo htmlspecialchars($pub['descripcion']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($pub['archivo_multimedia'])): ?>
                            <img src="<?php echo htmlspecialchars($pub['archivo_multimedia']); ?>" alt="Imagen" style="max-width: 100%; border-radius: 10px;">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>