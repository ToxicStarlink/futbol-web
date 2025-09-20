<?php
session_start();
include 'conexion.php';

$sql = "SELECT 
            p.descripcion,
            p.archivo_multimedia,
            p.fecha_publicacion,
            u.usuario AS nombre_usuario,
            u.foto_perfil
        FROM Publicaciones p
        INNER JOIN Usuarios u ON p.id_usuario = u.id_usuario
        ORDER BY p.fecha_publicacion DESC";

$resultado = $conn->query($sql);

while ($row = $resultado->fetch_assoc()) {
    echo '<div class="publicacion">';
    echo '  <div class="encabezado-publicacion">';
    echo '      <img src="uploads/' . htmlspecialchars($row['foto_perfil']) . '" class="foto-perfil-publicacion">';
    echo '      <span class="nombre-usuario">' . htmlspecialchars($row['nombre_usuario']) . '</span>';
    echo '  </div>';
    echo '  <div class="contenido-publicacion">';
    if (!empty($row['descripcion'])) {
        echo '      <p>' . htmlspecialchars($row['descripcion']) . '</p>';
    }
    if (!empty($row['archivo_multimedia'])) {
        echo '      <img src="' . htmlspecialchars($row['archivo_multimedia']) . '">';
    }
    echo '  </div>';
    echo '  <div class="acciones-publicacion">';
    echo '      <button class="btn-like">❤️ 0</button>';
    echo '      <button class="btn-comentarios">💬</button>';
    echo '      <button class="btn-reportar" onclick="window.location.href=\'reporte.html\'">Reportar</button>';
    echo '  </div>';
    echo '</div>';
     // Sección de comentarios
    echo '<div class="seccion-comentarios" style="display:none;">';

    // Mostrar comentarios existentes
    $id_pub = $row['id_publicacion'];
    $comentarios_sql = "SELECT c.contenido, u.usuario FROM Comentarios c 
                        INNER JOIN Usuarios u ON c.id_usuario = u.id_usuario
                        WHERE c.id_publicacion = $id_pub
                        ORDER BY c.fecha_comentario ASC";
    $comentarios = $conn->query($comentarios_sql);

    echo '<div class="lista-comentarios">';
    while ($com = $comentarios->fetch_assoc()) {
        echo '<div class="comentario">';
        echo '<strong>' . htmlspecialchars($com['usuario']) . '</strong>: ';
        echo '<p>' . htmlspecialchars($com['contenido']) . '</p>';
        echo '</div>';
    }
    echo '</div>';

    // Formulario para comentar
    echo '<form action="comentar.php" method="POST">';
    echo '  <input type="hidden" name="id_publicacion" value="' . $id_pub . '">';
    echo '  <textarea name="contenido" class="campo-comentario" placeholder="Escribe un comentario..."></textarea>';
    echo '  <button type="submit" class="btn-enviar-comentario">Comentar</button>';
    echo '</form>';

    echo '</div>'; // fin .seccion-comentarios
    // Obtener número de likes
    $id_pub = $row['id_publicacion'];
    $likes_sql = "SELECT COUNT(*) AS total FROM Likes WHERE id_publicacion = $id_pub";
    $likes_result = $conn->query($likes_sql);
    $likes_data = $likes_result->fetch_assoc();
    $total_likes = $likes_data['total'];

    // Mostrar botón de like
    echo '<form action="like.php" method="POST" style="display:inline;">';
    echo '  <input type="hidden" name="id_publicacion" value="' . $id_pub . '">';
    echo '  <button type="submit" class="btn-like">❤️ ' . $total_likes . '</button>';
    echo '</form>';
}

$conn->close();
?>