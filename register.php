<?php
session_start();
include("conexion.php");

// Si ya está logueado → lo mandamos al panel
if (isset($_SESSION['idUsuario'])) {
    header("Location: panel.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $pass = $_POST['password'];
    $pass2 = $_POST['password2'];

    // Validar contraseñas iguales
    if ($pass !== $pass2) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {

        // Ver si el email ya existe
        $query = $conn->prepare("SELECT * FROM act12__usuarios WHERE email = ?");
        $query->bind_param("s", $email);
        $query->execute();
        $resultado = $query->get_result();

        if ($resultado->num_rows > 0) {
            $mensaje = "El email ya está registrado.";
        } else {

            // Registrar usuario
            $insert = $conn->prepare(
                "INSERT INTO act12__usuarios (email, password, fechaRegistro) 
                 VALUES (?, ?, NOW())"
            );
            $insert->bind_param("ss", $email, $pass);

            if ($insert->execute()) {
                $mensaje = "Registro exitoso. Redirigiendo al login...";
                header("refresh:2; url=login.php");
            } else {
                $mensaje = "Error al registrar usuario.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registrarte es simple.</title>
</head>
<body>

<h2>Registrarte es simple.</h2>

<form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Repetir contraseña:</label><br>
    <input type="password" name="password2" required><br><br>

    <input type="submit" value="Registrarse">
</form>

<p style="color:red;"><?php echo $mensaje; ?></p>

</body>
</html>
