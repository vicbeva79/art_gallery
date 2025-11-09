<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
include "conexion.php";

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$pass = $_POST['password'];

if (empty($nombre) || empty($email) || empty($pass)) {
    echo json_encode(["status"=>"error", "mensaje"=>"Todos los campos son obligatorios"]);
    exit;
}

// Encriptar contraseña
$hash = password_hash($pass, PASSWORD_DEFAULT);

// Insertar usuario
$sql = "INSERT INTO usuarios (nombre, email, password) VALUES ('$nombre', '$email', '$hash')";
if ($conn->query($sql)) {
    echo json_encode(["status"=>"ok", "mensaje"=>"Usuario registrado con éxito"]);
} else {
    if ($conn->errno == 1062) {
        echo json_encode(["status"=>"error", "mensaje"=>"El email ya está registrado"]);
    } else {
        echo json_encode(["status"=>"error", "mensaje"=>"Error al registrar usuario"]);
    }
}
?>
