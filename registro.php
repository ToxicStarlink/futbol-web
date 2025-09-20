<?php
// Incluir la conexión a la base de datos
include 'conexion.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $fotografia = $_FILES['fotografia']['name'];
    $cumpleanos = $_POST['cumpleanos'];

    // Determinar si es administrador
    $rol = 'usuario'; // por defecto
    if ($correo === 'myadmin@gmail.com' && $contrasena === 'Administrador85') {
        $rol = 'admin';
    }

    // Validación de contraseña segura en servidor
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $contrasena)) {
        echo "<script>
                alert('La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.');
                window.history.back();
              </script>";
        exit();
    }

    // Mover la fotografía a la carpeta de uploads
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($fotografia);
    if (!move_uploaded_file($_FILES['fotografia']['tmp_name'], $target_file)) {
        echo "Hubo un error al subir la foto.";
        exit();
    }

  // Preparar y ejecutar la consulta
    $stmt = $conn->prepare("CALL registrar_usuario(?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $usuario, $nombre, $apellido, $telefono, $correo, $contrasena, $fotografia, $cumpleanos, $rol);

   if ($stmt->execute()) {
        echo "<script>
                alert('Usuario registrado con éxito');
                window.location.href = 'inicio.html';
              </script>";
    } else {
        echo "Error al registrar el usuario: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>