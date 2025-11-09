<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "conexion.php";

$nombre = $_POST['nombre'];
$autor = $_POST['autor'];
$precio = $_POST['precio'];

// Carpeta donde se guardarán las imágenes
$carpetaDestino = "../uploads/";

if (!is_dir($carpetaDestino)) {
    mkdir($carpetaDestino, 0777, true);
}

// Procesar imagen
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
    $nombreImagen = time() . "_" . basename($_FILES['imagen']['name']);
    $rutaDestino = $carpetaDestino . $nombreImagen;

    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
        // Guardar en BBDD
        $sql = "INSERT INTO cuadros (nombre, autor, precio, imagen) 
                VALUES ('$nombre', '$autor', '$precio', '$nombreImagen')";
        if ($conn->query($sql) === TRUE) {
            echo json_encode(["status" => "ok", "mensaje" => "Cuadro guardado correctamente"]);
        } else {
            echo json_encode(["status" => "error", "mensaje" => "Error al guardar en la base de datos"]);
        }
    } else {
        echo json_encode(["status" => "error", "mensaje" => "Error al subir la imagen"]);
    }
} else {
    echo json_encode(["status" => "error", "mensaje" => "No se ha recibido imagen"]);
}
?>
