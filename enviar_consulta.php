<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $consulta = mysqli_real_escape_string($conexion, $_POST['consulta']);

    $sql = "INSERT INTO consultas (nombre, email, mensaje) VALUES ('$nombre', '$email', '$consulta')";

    if (mysqli_query($conexion, $sql)) {
        header("Location: index.php?status=ok");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}

mysqli_close($conexion);
?>