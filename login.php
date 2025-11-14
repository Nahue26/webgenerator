<?php
session_start();
include("conexion.php");

// Si ya está logueado, mandarlo al panel
if (isset($_SESSION['idUsuario'])) {
    header("Location: panel.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Buscar usuario por email
    $query = $conn->prepare("SELECT * FROM act12__usuarios WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $resultado = $query->get_result();

    if ($resultado->num_rows > 0) {

        $usuario = $resultado->fetch_assoc();

        // Comparar contraseña (sin hash porque así lo pide la actividad)
        if ($usuario['password'] == $pass) {

            // Guardar datos en la sesión
            $_SESSION['idUsuario'] = $usuario['idUsuarios'];
            $_SESSION['email'] = $usuario['email'];

            header("Location: panel.php");
            exit;

        } else {
            $mensaje = "Contraseña incorrecta.";
        }

    } else {
        $mensaje = "Usuario no encontrado.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>webgenerator Nahuel Martinez</title>
</head>
<body>

    <h2>webgenerator Nahuel Martinez</h2>

    <form method="POST">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Ingresar">
    </form>

    <p><a href="register.php">Registrarse</a></p>

    <p style="color:red;"><?php echo $mensaje; ?></p>

</body>
</html>
