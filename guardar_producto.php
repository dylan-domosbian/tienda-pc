<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $precio = $_POST['precio'];
    $categoria = mysqli_real_escape_string($conexion, $_POST['categoria']);
    $nombre_img = $_FILES['imagen']['name'];
    $temporal = $_FILES['imagen']['tmp_name'];
    
    $carpeta_destino = "assets/img/uploads/";
    
    if (!file_exists($carpeta_destino)) {
        mkdir($carpeta_destino, 0777, true);
    }

    $ruta_final = $carpeta_destino . time() . "_" . $nombre_img;

    if (move_uploaded_file($temporal, $ruta_final)) {
        // Guardamos la ruta en la base de datos
        $query = "INSERT INTO productos (nombre, precio, categoria, imagen) VALUES ('$nombre', '$precio', '$categoria', '$ruta_final')";
        
        if (mysqli_query($conexion, $query)) {
            header("Location: index.php?status=producto_ok");
        } else {
            echo "Error en base de datos: " . mysqli_error($conexion);
        }
    } else {
        echo "Error al subir la imagen al servidor.";
    }
}
?>