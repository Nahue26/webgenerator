<?php
session_start();
include("conexion.php");

// Si no está logueado → al login
if (!isset($_SESSION['idUsuario'])) {
    header("Location: login.php");
    exit;
}

$idUsuario = $_SESSION['idUsuario'];
$email = $_SESSION['email'];
$mensaje = "";


// ==========================
// CREAR WEB
// ==========================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombreweb'])) {

    $nombre = $_POST['nombreweb'];
    $dominio = $nombre . $idUsuario;

    // Verificar si el dominio ya existe
    $check = $conn->prepare("SELECT * FROM act12__webs WHERE dominio = ?");
    $check->bind_param("s", $dominio);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $mensaje = "Ese dominio ya existe.";
    } else {

        // Insertar nuevo registro
        $insert = $conn->prepare(
            "INSERT INTO act12__webs (idUsuario, dominio, fechaCreacion) 
             VALUES (?, ?, NOW())"
        );
        $insert->bind_param("is", $idUsuario, $dominio);
        $insert->execute();

        // Ejecutar script y crear la carpeta dentro de /webgenerator/webs/
        shell_exec("bash ../wix.sh webs/$dominio");

        $mensaje = "Web creada con éxito.";
    }
}


// ==========================
// ELIMINAR WEB
// ==========================
if (isset($_GET['eliminar'])) {
    $dom = $_GET['eliminar'];

    // Borrar carpeta física
    shell_exec("rm -rf webs/$dom");

    // Borrar registro en BD
    $del = $conn->prepare("DELETE FROM act12__webs WHERE dominio = ?");
    $del->bind_param("s", $dom);
    $del->execute();

    header("Location: panel.php");
    exit;
}


// ==========================
// DESCARGAR WEB ZIP
// ==========================
if (isset($_GET['descargar'])) {
    $dom = $_GET['descargar'];
    $zipfile = "$dom.zip";

    // Crear zip
    shell_exec("zip -r $zipfile webs/$dom");

    // Descargar
    header("Content-Type: application/zip");
    header("Content-Disposition: attachment; filename=$zipfile");
    readfile($zipfile);

    unlink($zipfile);
    exit;
}


// ==========================
// LISTADO WEBS
// ==========================
if ($email === "admin@server.com") {
    $list = $conn->query("SELECT * FROM act12__webs");
} else {
    $list = $conn->query("SELECT * FROM act12__webs WHERE idUsuario = $idUsuario");
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bienvenido a tu panel</title>
</head>
<body>

<h2>Bienvenido a tu panel</h2>

<p>
    <a href="logout.php">Cerrar sesión de <?php echo $idUsuario; ?></a>
</p>

<h3>Generar Web de:</h3>

<form method="POST">
    <input type="text" name="nombreweb" required>
    <button type="submit">Crear web</button>
</form>

<p style="color:green;"><?php echo $mensaje; ?></p>

<h3>Mis webs</h3>

<?php
while ($w = $list->fetch_assoc()) {
    $dom = $w['dominio'];

    echo "<p>
        <a href='webs/$dom/index.php' target='_blank'>$dom</a> 
        | <a href='panel.php?descargar=$dom'>Descargar web</a> 
        | <a href='panel.php?eliminar=$dom' style='color:red;'>Eliminar</a>
    </p>";
}
?>

</body>
</html>
