<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: inicio.html");
    exit();
}

include 'conexion.php';

$id_usuario = $_SESSION['id_usuario'];
$sql = "SELECT correo FROM Usuarios WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$stmt->bind_result($correo_actual);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="perfil.css">
    <style>
        .formulario-editar {
            background-color: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 400px;
            margin: 100px auto 30px;
            text-align: center;
        }

        .formulario-editar input[type="email"],
        .formulario-editar input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .botones-editar {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .botones-editar button {
            flex: 1;
            padding: 10px;
            font-size: 16px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            color: white;
            transition: background-color 0.3s ease;
        }

        .btn-guardar {
            background-color: #1E90FF;
        }

        .btn-guardar:hover {
            background-color: #0077B6;
        }

        .btn-cancelar {
            background-color: #888;
        }

        .btn-cancelar:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <!-- Barra superior -->
    <header class="barra-superior">
        <a href="pixelo.php" class="logo-pixelo">
            <img src="pixelo.png" alt="Logo de Pixelo">
        </a>
        <div class="opciones-barra">
            <a href="perfil.php" class="opcion-perfil">← Volver</a>
        </div>
    </header>

    <!-- Formulario de edición -->
    <div class="formulario-editar">
        <h2>Editar Perfil</h2>
        <form action="procesar_edicion.php" method="POST">
            <input type="email" name="correo" placeholder="Nuevo correo" value="<?php echo htmlspecialchars($correo_actual); ?>" required>
            <input type="password" name="contrasena" placeholder="Nueva contraseña" required>
            <div class="botones-editar">
                <button type="submit" class="btn-guardar">Guardar</button>
                <button type="button" class="btn-cancelar" onclick="window.location.href='perfil.php'">Cancelar</button>
            </div>
        </form>
    </div>
</body>
</html>
