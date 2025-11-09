<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
session_start();

include "conexion.php";

$email = $_POST['email'];
$pass = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($pass, $user['password'])) {
        $_SESSION['usuario'] = $user['nombre'];
        echo json_encode(["status"=>"ok", "mensaje"=>"Login correcto"]);
    } else {
        echo json_encode(["status"=>"error", "mensaje"=>"Contraseña incorrecta"]);
    }
} else {
    echo json_encode(["status"=>"error", "mensaje"=>"Usuario no encontrado"]);
}
?>
