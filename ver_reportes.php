session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    echo "Acceso denegado.";
    exit();
}

$correo = $_SESSION['correo'];

$stmt = $conn->prepare("SELECT is_admin FROM Usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$stmt->close();

if ($is_admin != 1) {
    echo "Acceso restringido.";
    exit();
}

// Aquí iría el código para mostrar reportes...
