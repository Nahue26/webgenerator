<?php
$HOST="localhost"
$USERNAME="adm_webgenerator"
$PASSWORD="webgenerator2024"
$NOMBREDB="webgenerator"

$conn = new mysqli($HOST, $USERNAME, $PASSWORD, $NOMBREDB);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
